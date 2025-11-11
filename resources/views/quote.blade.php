@extends('layouts.app')

@section('title', 'Freight Quote Calculator')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center py-8">
        <h1 class="text-4xl font-bold text-white mb-4">Freight Rate Calculator</h1>
        <p class="text-xl text-white/80">Get instant freight quotes based on current market data</p>
    </div>

    <!-- Quote Form -->
    <div class="glass-effect rounded-xl p-8 mb-8">
        <form id="quoteForm" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- POL -->
                <div>
                    <label for="pol" class="block text-sm font-medium text-white mb-2">Port of Loading (POL)</label>
                    <input type="text" id="pol" name="pol" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-red-400"
                           placeholder="e.g., Jebel Ali, Fujairah">
                </div>

                <!-- POD -->
                <div>
                    <label for="pod" class="block text-sm font-medium text-white mb-2">Port of Discharge (POD)</label>
                    <input type="text" id="pod" name="pod" required 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-red-400"
                           placeholder="e.g., Mumbai, Chennai">
                </div>

                <!-- Vessel Class -->
                <div>
                    <label for="vessel_class" class="block text-sm font-medium text-white mb-2">Vessel Class</label>
                    <select id="vessel_class" name="vessel_class" required 
                            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-red-400">
                        <option value="">Select vessel class</option>
                        <option value="Handysize 30k DWT">Handysize 30k DWT</option>
                        <option value="Handysize 37k DWT">Handysize 37k DWT</option>
                        <option value="Supramax 50k DWT">Supramax 50k DWT</option>
                        <option value="Supramax 58k DWT">Supramax 58k DWT</option>
                        <option value="Ultramax 64k DWT">Ultramax 64k DWT</option>
                        <option value="Panamax 75k DWT">Panamax 75k DWT</option>
                        <option value="Kamsarmax 82k DWT">Kamsarmax 82k DWT</option>
                        <option value="Capesize 180k DWT">Capesize 180k DWT</option>
                        <option value="MR 37k DWT">MR 37k DWT</option>
                        <option value="MR 47k DWT">MR 47k DWT</option>
                        <option value="LR1 60k DWT">LR1 60k DWT</option>
                        <option value="LR2 85k DWT">LR2 85k DWT</option>
                        <option value="Aframax 110k DWT">Aframax 110k DWT</option>
                        <option value="Suezmax 158k DWT">Suezmax 158k DWT</option>
                        <option value="VLCC 300k DWT">VLCC 300k DWT</option>
                    </select>
                </div>

                <!-- Cargo Quantity -->
                <div>
                    <label for="cargo_quantity" class="block text-sm font-medium text-white mb-2">Cargo Quantity (MT)</label>
                    <input type="number" id="cargo_quantity" name="cargo_quantity" 
                           class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-red-400"
                           placeholder="e.g., 50000">
                </div>
            </div>

            <div class="text-center">
                <button type="submit" id="submitBtn" 
                        class="btn-primary text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                    <i class="fas fa-calculator mr-2"></i>Get Quote
                </button>
            </div>
        </form>
    </div>

    <!-- Quote Results -->
    <div id="quoteResults" class="hidden glass-effect rounded-xl p-8">
        <h2 class="text-2xl font-bold text-white mb-6">Quote Results</h2>
        <div id="quoteContent"></div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="hidden text-center py-8">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>
        <p class="text-white/80 mt-2">Generating quote...</p>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('quoteForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = document.getElementById('submitBtn');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const quoteResults = document.getElementById('quoteResults');
    const quoteContent = document.getElementById('quoteContent');
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Getting Quote...';
    loadingSpinner.classList.remove('hidden');
    quoteResults.classList.add('hidden');
    
    try {
        const response = await fetch('/api/quote', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (response.ok) {
            // Display quote results
            quoteContent.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white/5 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Quote Details</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-white/80">Daily Rate:</span>
                                <span class="text-white font-semibold">$${data.rate.toLocaleString()}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-white/80">Market Condition:</span>
                                <span class="px-2 py-1 text-xs font-medium rounded-full ${
                                    data.condition === 'High' ? 'bg-green-100 text-green-800' :
                                    data.condition === 'Low' ? 'bg-red-100 text-red-800' :
                                    'bg-yellow-100 text-yellow-800'
                                }">${data.condition}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-white/80">Confidence:</span>
                                <span class="text-white font-semibold">${Math.round(data.confidence * 100)}%</span>
                            </div>
                            ${data.per_metric_ton ? `
                            <div class="flex justify-between">
                                <span class="text-white/80">Per Metric Ton:</span>
                                <span class="text-white font-semibold">$${data.per_metric_ton.toFixed(2)}</span>
                            </div>
                            ` : ''}
                        </div>
                    </div>
                    
                    <div class="bg-white/5 rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-white mb-4">Market Analysis</h3>
                        <p class="text-white/80 text-sm leading-relaxed">${data.notes}</p>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <button onclick="recordRate()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                        <i class="fas fa-save mr-2"></i>Record This Rate
                    </button>
                </div>
            `;
            
            quoteResults.classList.remove('hidden');
        } else {
            throw new Error(data.error || 'Failed to get quote');
        }
    } catch (error) {
        console.error('Error:', error);
        quoteContent.innerHTML = `
            <div class="bg-red-500/20 border border-red-400/30 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-red-300 mb-2">Error</h3>
                <p class="text-red-200">${error.message}</p>
            </div>
        `;
        quoteResults.classList.remove('hidden');
    } finally {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-calculator mr-2"></i>Get Quote';
        loadingSpinner.classList.add('hidden');
    }
});

function recordRate() {
    const form = document.getElementById('quoteForm');
    const formData = new FormData(form);
    
    // Redirect to freight rate creation with pre-filled data
    const params = new URLSearchParams();
    for (let [key, value] of formData.entries()) {
        params.append(key, value);
    }
    
    window.location.href = `/freight-rates/create?${params.toString()}`;
}
</script>
@endpush
@endsection