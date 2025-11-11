# Recommended Port Pairs for Testing Sea Routes

## 🌊 Best Port Pairs to Test Sea Route Visualization

These port combinations will show clear sea routes that demonstrate land avoidance:

### 1. **Asia → Europe (via Suez)**
**POL**: Singapore  
**POD**: Rotterdam, Netherlands
- **Why**: Long route that goes through Strait of Malacca → Indian Ocean → Red Sea → Mediterranean
- **Expected**: Route should curve around India and avoid land masses
- **Distance**: ~11,000 NM
- **Transit Time**: ~23 days (at 20 knots)

### 2. **Asia → Middle East**
**POL**: Singapore  
**POD**: Jebel Ali (Dubai), UAE
- **Why**: Route must avoid India and Pakistan landmass
- **Expected**: Route should go south of India through Indian Ocean
- **Distance**: ~3,200 NM
- **Transit Time**: ~6-7 days (at 20 knots)

### 3. **Pacific Crossing**
**POL**: Los Angeles, USA  
**POD**: Tokyo, Japan
- **Why**: Long Pacific Ocean crossing
- **Expected**: Straight route across Pacific (no land in between)
- **Distance**: ~4,800 NM
- **Transit Time**: ~10 days (at 20 knots)

### 4. **Atlantic Crossing**
**POL**: New York / New Jersey, USA  
**POD**: Hamburg, Germany
- **Why**: North Atlantic crossing
- **Expected**: Route across Atlantic Ocean
- **Distance**: ~3,400 NM
- **Transit Time**: ~7 days (at 20 knots)

### 5. **South Asia → East Asia**
**POL**: Colombo, Sri Lanka  
**POD**: Hong Kong
- **Why**: Route must avoid India, Bangladesh, Myanmar, Thailand, Vietnam landmasses
- **Expected**: Route should go south around these countries
- **Distance**: ~2,100 NM
- **Transit Time**: ~4-5 days (at 20 knots)

### 6. **Middle East → Europe**
**POL**: Jebel Ali (Dubai), UAE  
**POD**: Rotterdam, Netherlands
- **Why**: Route through Arabian Sea → Red Sea → Mediterranean
- **Expected**: Route should follow Suez Canal approach
- **Distance**: ~6,500 NM
- **Transit Time**: ~13-14 days (at 20 knots)

### 7. **India → UAE**
**POL**: Mumbai (Nhava Sheva), India  
**POD**: Jebel Ali (Dubai), UAE
- **Why**: Short route across Arabian Sea
- **Expected**: Direct route (no land in between)
- **Distance**: ~1,200 NM
- **Transit Time**: ~2-3 days (at 20 knots)

## 🎯 Recommended Test Sequence

### Test 1: **Singapore → Dubai** (Best for land avoidance)
- **POL**: Singapore
- **POD**: Jebel Ali (Dubai), UAE
- **Why**: Shows clear land avoidance around India
- **Visual**: Route should curve south around India

### Test 2: **Colombo → Hong Kong** (Good for demonstration)
- **POL**: Colombo, Sri Lanka
- **POD**: Hong Kong
- **Why**: Route avoids multiple landmasses
- **Visual**: Route should go south of India, Bangladesh, etc.

### Test 3: **Rotterdam → Shanghai** (Long route)
- **POL**: Rotterdam, Netherlands
- **POD**: Shanghai, China
- **Why**: Very long route showing multiple waypoints
- **Visual**: Route through Suez, Indian Ocean, South China Sea

## 📍 Quick Test Ports

**Port Names to Use in Dropdown:**

1. **Singapore** → **Jebel Ali (Dubai), UAE**
2. **Colombo, Sri Lanka** → **Hong Kong**
3. **Shanghai, China** → **Singapore**
4. **Mumbai (Nhava Sheva), India** → **Jebel Ali (Dubai), UAE**
5. **Los Angeles, USA** → **Tokyo, Japan**

## ✅ What to Look For

When you select these ports, you should see:

1. **Green Route Line**: Solid green line = sea-only route (from API)
2. **No Land Crossing**: Route should curve around landmasses
3. **Smooth Curves**: Route should follow natural shipping lanes
4. **Distance Display**: Accurate nautical miles shown
5. **Transit Time**: Calculated automatically

## ⚠️ If Route Crosses Land

If you see a route crossing land, it means:
- API endpoint not working
- Land polygons not loaded
- Using fallback route (blue dashed line)

**To Fix:**
- Ensure `/sea-route` API is working
- Check that land polygons are downloaded
- Verify packages are installed

## 🗺️ Visual Indicators

- **Green Solid Line** = Sea-only route (API working) ✅
- **Blue Dashed Line** = Fallback route (may cross land) ⚠️
- **Green Marker** = POL (Port of Loading)
- **Red Marker** = POD (Port of Discharge)
- **Red Circle Markers** = All available ports

## 🚀 Quick Start

1. Open: `http://localhost/voyage_caclculator/views/freight-rate-form.php`
2. Select **POL**: Singapore
3. Select **POD**: Jebel Ali (Dubai), UAE
4. Watch the map show the sea route! 🌊

The route should curve south around India, showing clear land avoidance.

