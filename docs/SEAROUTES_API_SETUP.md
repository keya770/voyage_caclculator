# SeaRoutes API Integration Guide

## ✅ Integration Complete

The SeaRoutes API has been integrated into the freight rate form. The system will automatically use SeaRoutes API when LOCODEs are available for selected ports.

## 🔑 Setup Instructions

### Step 1: Get Your SeaRoutes API Key

1. Visit: https://developer.searoutes.com/
2. Sign up for a free trial account (7 days, 100 API calls)
3. Copy your API key from the dashboard

### Step 2: Add API Key to Code

Open `views/freight-rate-form.php` and find line ~732:

```javascript
const SEAROUTES_API_KEY = 'YOUR_API_KEY'; // TODO: Replace with your API key
```

Replace `'YOUR_API_KEY'` with your actual API key:

```javascript
const SEAROUTES_API_KEY = 'your-actual-api-key-here';
```

## 📋 How It Works

### Priority Order:

1. **SeaRoutes API** (if LOCODEs available and API key configured)
   - Uses LOCODE to fetch professional maritime routes
   - Returns accurate sea-only routes avoiding land
   - Best quality routes

2. **Backend API** (`/sea-route`) - Fallback
   - Uses land polygon detection
   - Generates sea-only routes client-side
   - Good quality routes

3. **Great Circle Waypoints** - Final Fallback
   - Client-side calculation
   - May cross land (not recommended for production)

### Ports with LOCODE:

Currently configured LOCODEs:
- ✅ Shanghai, China → `CNSHA`
- ✅ Singapore → `SGSIN`
- ✅ Jebel Ali (Dubai), UAE → `AEJEA`
- ✅ Rotterdam, Netherlands → `NLRTM`
- ✅ Hamburg, Germany → `DEHAM`
- ✅ Los Angeles, USA → `USLAX`
- ✅ New York / New Jersey, USA → `USNYC`
- ✅ Port Said, Egypt → `EGPSD`
- ✅ Tanjung Pelepas, Malaysia → `MYTPP`
- ✅ Port Klang, Malaysia → `MYPKG`

### Adding More LOCODEs:

Edit `public/data/ports.json` and add `locode` field:

```json
{
    "id": "port_name",
    "name": "Port Name, Country",
    "country": "Country",
    "lat": 12.3456,
    "lon": 78.9012,
    "locode": "COPRT"
}
```

Find LOCODEs at: https://locode.info/ or https://www.unece.org/cefact/locode/

## 🧪 Testing

### Test SeaRoutes API:

1. Select ports with LOCODEs (e.g., Jebel Ali → Port Klang)
2. Ensure API key is configured
3. Select POL and POD
4. Route should display using SeaRoutes data

### Check Console:

Open browser console (F12) to see:
- ✅ `SeaRoutes API: Route fetched successfully` (if successful)
- ⚠️ `SeaRoutes API key not configured` (if API key missing)
- ⚠️ `SeaRoutes API error: ...` (if API call fails)

## 🔧 API Parameters

The SeaRoutes API call uses these parameters:

```javascript
fromLocode: "AEJEA"      // Origin port LOCODE
toLocode: "MYPKG"        // Destination port LOCODE
carrierScac: "CMDU"      // Carrier code (default: CMDU)
nContainers: 1           // Number of containers
weight: 1000             // Weight in kg
```

## 📊 Response Handling

The system automatically handles different SeaRoutes API response formats:

- `response.route.geometry.coordinates`
- `response.geometry.coordinates`
- `response.path[]`
- `response.waypoints[]`
- `response.coordinates[]`

Coordinates are automatically converted to Leaflet format `[lat, lng]` for map display.

## ⚠️ Important Notes

1. **API Key Security**: 
   - ⚠️ Currently stored in frontend code (not secure for production)
   - ✅ For production: Move API key to backend and proxy requests

2. **CORS**: 
   - SeaRoutes API supports CORS
   - Direct browser requests work

3. **Rate Limits**:
   - Free trial: 100 calls per 7 days
   - Monitor usage to avoid exceeding limits

4. **Fallback**:
   - System automatically falls back to backend API if SeaRoutes fails
   - No functionality loss if SeaRoutes unavailable

## 🚀 Production Recommendations

For production deployment:

1. **Move API Key to Backend**:
   - Store API key in `.env` file
   - Create Laravel route to proxy SeaRoutes API calls
   - Keep API key secure on server

2. **Add Error Handling**:
   - Log API failures
   - Monitor rate limits
   - Cache successful routes

3. **Add More LOCODEs**:
   - Add LOCODEs for all major ports
   - Maintain LOCODE database

## 📝 Example API Call

```bash
curl --request GET \
  --url 'https://api.searoutes.com/itinerary/v2/execution?fromLocode=AEJEA&toLocode=MYPKG&carrierScac=CMDU&nContainers=1&weight=1000' \
  --header 'accept: application/json' \
  --header 'x-api-key: YOUR_API_KEY'
```

## 🎯 Current Status

✅ SeaRoutes API integration complete
✅ Automatic fallback to backend API
✅ LOCODE mapping for major ports
✅ Route visualization matching image style
✅ Loading indicators
✅ Error handling

**Next Step**: Add your API key and test!

