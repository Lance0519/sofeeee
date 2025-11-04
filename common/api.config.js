/**
 * API Configuration
 * Supports environment-based configuration for different deployment environments
 */

// Detect environment
const getApiBaseUrl = () => {
    // Check for environment variable (set in build process)
    if (typeof process !== 'undefined' && process.env && process.env.API_BASE_URL) {
        return process.env.API_BASE_URL;
    }
    
    // Check for window environment variable (set via script tag)
    if (typeof window !== 'undefined' && window.API_BASE_URL) {
        return window.API_BASE_URL;
    }
    
    // Check current hostname for production
    if (typeof window !== 'undefined') {
        const hostname = window.location.hostname;
        
        // Production deployment
        if (hostname.includes('github.io') || hostname.includes('netlify.app') || hostname.includes('vercel.app')) {
            // Update this to your actual backend URL
            return 'https://your-backend-domain.com/api';
        }
        
        // Local development
        if (hostname === 'localhost' || hostname === '127.0.0.1') {
            return 'http://localhost:8000/api';
        }
    }
    
    // Default fallback
    return 'http://localhost:8000/api';
};

// Export API base URL
const API_BASE_URL = getApiBaseUrl();

// Make it available globally
if (typeof window !== 'undefined') {
    window.API_BASE_URL = API_BASE_URL;
}

// Export for use in api.js
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { API_BASE_URL };
}


