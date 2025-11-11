<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Port;
use App\Models\VesselClass;
use App\Models\WaterBody;
use App\Models\FreightRate;
use App\Models\MarketData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_ports' => Port::count(),
            'total_vessels' => VesselClass::count(),
            'total_rates' => FreightRate::count(),
            'total_water_bodies' => WaterBody::count(),
        ];

        $recentActivity = FreightRate::with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.index', compact('stats', 'recentActivity'));
    }

    /**
     * Show ports management.
     */
    public function ports()
    {
        $ports = Port::with('user')->latest()->paginate(20);
        return view('admin.ports', compact('ports'));
    }

    /**
     * Show vessels management.
     */
    public function vessels()
    {
        $vessels = VesselClass::with('user')->latest()->paginate(20);
        return view('admin.vessels', compact('vessels'));
    }

    /**
     * Show water bodies management.
     */
    public function waterBodies()
    {
        $waterBodies = WaterBody::with('user')->latest()->paginate(20);
        return view('admin.water-bodies', compact('waterBodies'));
    }

    /**
     * Show users management.
     */
    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    /**
     * Show platform statistics.
     */
    public function statistics()
    {
        $stats = [
            'users_by_month' => User::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
            'rates_by_month' => FreightRate::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month')
                ->get(),
            'top_routes' => FreightRate::selectRaw('pol, pod, COUNT(*) as frequency')
                ->groupBy('pol', 'pod')
                ->orderBy('frequency', 'desc')
                ->limit(10)
                ->get(),
            'vessel_distribution' => VesselClass::selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->get(),
        ];

        return view('admin.statistics', compact('stats'));
    }

    /**
     * Toggle user active status.
     */
    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        
        return redirect()->back()->with('success', 
            'User ' . ($user->is_active ? 'activated' : 'deactivated') . ' successfully!'
        );
    }

    /**
     * Delete user.
     */
    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }

        $user->delete();
        
        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    /**
     * Bulk import ports.
     */
    public function importPorts(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $file = $request->file('csv_file');
        $data = array_map('str_getcsv', file($file->getPathname()));
        $header = array_shift($data);

        $imported = 0;
        foreach ($data as $row) {
            if (count($row) >= 6) {
                Port::create([
                    'user_id' => Auth::id(),
                    'name' => $row[0],
                    'country' => $row[1],
                    'region' => $row[2],
                    'latitude' => (float) $row[3],
                    'longitude' => (float) $row[4],
                    'type' => $row[5] ?? 'Port',
                    'major_port' => isset($row[6]) ? (bool) $row[6] : false,
                ]);
                $imported++;
            }
        }

        return redirect()->back()->with('success', "Successfully imported {$imported} ports!");
    }

    /**
     * Export data.
     */
    public function exportData(Request $request)
    {
        $type = $request->get('type', 'freight_rates');
        
        switch ($type) {
            case 'freight_rates':
                $data = FreightRate::with(['polPort', 'podPort', 'vesselClass'])->get();
                break;
            case 'ports':
                $data = Port::all();
                break;
            case 'vessels':
                $data = VesselClass::all();
                break;
            case 'water_bodies':
                $data = WaterBody::all();
                break;
            default:
                $data = collect();
        }

        $filename = "{$type}_export_" . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            if ($data->isNotEmpty()) {
                fputcsv($file, array_keys($data->first()->toArray()));
                
                foreach ($data as $row) {
                    fputcsv($file, $row->toArray());
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
