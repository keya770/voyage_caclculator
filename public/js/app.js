// Voyage Calculator JavaScript Functions

// Utility functions
const Utils = {
    // Format currency
    formatCurrency: (amount, currency = 'USD') => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: currency
        }).format(amount);
    },

    // Format number with commas
    formatNumber: (num) => {
        return new Intl.NumberFormat('en-US').format(num);
    },

    // Show loading state
    showLoading: (element) => {
        element.innerHTML = '<div class="spinner"></div>';
        element.disabled = true;
    },

    // Hide loading state
    hideLoading: (element, originalText) => {
        element.innerHTML = originalText;
        element.disabled = false;
    },

    // Show notification
    showNotification: (message, type = 'success') => {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 ${
            type === 'success' ? 'bg-green-500' : 
            type === 'error' ? 'bg-red-500' : 
            'bg-blue-500'
        }`;
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    },

    // Calculate distance between two points (Haversine formula)
    calculateDistance: (lat1, lng1, lat2, lng2) => {
        const R = 6371; // Earth's radius in kilometers
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLng/2) * Math.sin(dLng/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c * 0.539957; // Convert to nautical miles
    },

    // Format transit time
    formatTransitTime: (hours) => {
        if (!isFinite(hours) || hours < 0) return '-';
        
        const days = Math.floor(hours / 24);
        const remainingHours = Math.round(hours - days * 24);
        
        if (days === 0) {
            return `${remainingHours}h`;
        } else {
            return `${days}d ${remainingHours}h`;
        }
    },

    // Determine water bodies
    determineWaterBodies: (lat1, lng1, lat2, lng2) => {
        const waterBodies = [];
        
        // Gulf region detection
        if ((lng1 > 50 && lng2 > 50) || (lng1 < 50 && lng2 < 50)) {
            if (Math.abs(lat1 - lat2) < 10 && Math.abs(lng1 - lng2) < 20) {
                waterBodies.push('Arabian Gulf (Persian Gulf)');
            }
        }
        
        // Indian Ocean detection
        if ((lat1 > 0 && lat1 < 30 && lng1 > 60 && lng1 < 100) ||
            (lat2 > 0 && lat2 < 30 && lng2 > 60 && lng2 < 100)) {
            waterBodies.push('Arabian Sea');
        }
        
        // Bay of Bengal detection
        if ((lat1 > 5 && lat1 < 25 && lng1 > 80 && lng1 < 100) ||
            (lat2 > 5 && lat2 < 25 && lng2 > 80 && lng2 < 100)) {
            waterBodies.push('Bay of Bengal');
        }
        
        // Mediterranean detection
        if ((lat1 > 30 && lat1 < 47 && lng1 > -5 && lng1 < 37) ||
            (lat2 > 30 && lat2 < 47 && lng2 > -5 && lng2 < 37)) {
            waterBodies.push('Mediterranean Sea');
        }
        
        // Red Sea detection
        if ((lat1 > 12 && lat1 < 30 && lng1 > 32 && lng1 < 45) ||
            (lat2 > 12 && lat2 < 30 && lng2 > 32 && lng2 < 45)) {
            waterBodies.push('Red Sea');
        }
        
        // South China Sea detection
        if ((lat1 > 0 && lat1 < 25 && lng1 > 100 && lng1 < 120) ||
            (lat2 > 0 && lat2 < 25 && lng2 > 100 && lng2 < 120)) {
            waterBodies.push('South China Sea');
        }
        
        if (waterBodies.length === 0) {
            waterBodies.push('Open Ocean');
        }
        
        return waterBodies;
    }
};

// API functions
const API = {
    // Get CSRF token
    getCSRFToken: () => {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    },

    // Make API request
    request: async (url, options = {}) => {
        const defaultOptions = {
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': API.getCSRFToken(),
                'Accept': 'application/json'
            }
        };

        const mergedOptions = { ...defaultOptions, ...options };
        
        try {
            const response = await fetch(url, mergedOptions);
            const data = await response.json();
            
            if (!response.ok) {
                throw new Error(data.message || 'Request failed');
            }
            
            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    },

    // Get market data
    getMarketData: async () => {
        return await API.request('/api/market-data');
    },

    // Get quote
    getQuote: async (pol, pod, vesselClass, cargoQuantity = null) => {
        const formData = new FormData();
        formData.append('pol', pol);
        formData.append('pod', pod);
        formData.append('vessel_class', vesselClass);
        if (cargoQuantity) {
            formData.append('cargo_quantity', cargoQuantity);
        }

        return await API.request('/api/quote', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': API.getCSRFToken()
            },
            body: formData
        });
    }
};

// Map functions
const MapUtils = {
    // Initialize map
    initMap: (containerId, options = {}) => {
        const defaultOptions = {
            center: [20, 60],
            zoom: 3
        };
        
        const map = L.map(containerId, { ...defaultOptions, ...options });
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);
        
        return map;
    },

    // Add port marker
    addPortMarker: (map, port) => {
        return L.marker([port.latitude, port.longitude])
            .addTo(map)
            .bindPopup(`
                <div class="text-center">
                    <h3 class="font-bold">${port.name}</h3>
                    <p class="text-sm text-gray-600">${port.country}</p>
                    <p class="text-xs text-gray-500">${port.type}</p>
                </div>
            `);
    },

    // Draw route
    drawRoute: (map, polLat, polLng, podLat, podLng, options = {}) => {
        const defaultOptions = {
            color: '#3B82F6',
            weight: 3,
            opacity: 0.8
        };
        
        const routeLine = L.polyline([
            [polLat, polLng],
            [podLat, podLng]
        ], { ...defaultOptions, ...options }).addTo(map);
        
        // Fit map to show both ports
        const group = new L.featureGroup([routeLine]);
        map.fitBounds(group.getBounds().pad(0.1));
        
        return routeLine;
    }
};

// Form validation
const FormValidator = {
    // Validate email
    validateEmail: (email) => {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    },

    // Validate required fields
    validateRequired: (fields) => {
        const errors = {};
        
        fields.forEach(field => {
            if (!field.value.trim()) {
                errors[field.name] = `${field.label} is required`;
            }
        });
        
        return errors;
    },

    // Show form errors
    showErrors: (form, errors) => {
        // Clear previous errors
        form.querySelectorAll('.error-message').forEach(el => el.remove());
        
        Object.keys(errors).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message text-red-300 text-sm mt-1';
                errorDiv.textContent = errors[fieldName];
                field.parentNode.appendChild(errorDiv);
            }
        });
    }
};

// Initialize app
document.addEventListener('DOMContentLoaded', function() {
    // Add fade-in animation to main content
    const mainContent = document.querySelector('main');
    if (mainContent) {
        mainContent.classList.add('fade-in');
    }
    
    // Initialize tooltips if any
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', function() {
            // Add tooltip functionality here
        });
    });
});

// Export for use in other scripts
window.VoyageCalculator = {
    Utils,
    API,
    MapUtils,
    FormValidator
};
