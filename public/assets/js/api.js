const API_BASE_URL = 'http://localhost:8000/api/v1';

// Token Management
function saveToken(token) {
    localStorage.setItem('influncer_token', token);
}

function getToken() {
    return localStorage.getItem('influncer_token');
}

function removeToken() {
    localStorage.removeItem('influncer_token');
}

function isAuthenticated() {
    return !!getToken();
}

// Global Fetch Wrapper
async function apiCall(endpoint, options = {}) {
    const url = `${API_BASE_URL}${endpoint}`;
    
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...options.headers,
    };

    const token = getToken();
    if (token) {
        headers['Authorization'] = `Bearer ${token}`;
    }

    const config = {
        ...options,
        headers,
    };

    try {
        const response = await fetch(url, config);
        const data = await response.json();

        // Handle unauthenticated (401) globally
        if (response.status === 401) {
            removeToken();
            if (window.location.pathname !== '/login' && window.location.pathname !== '/') {
                window.location.href = '/login';
            }
        }

        if (!response.ok) {
            throw new Error(data.message || 'Something went wrong');
        }

        return { success: true, data };
    } catch (error) {
        console.error('API Error:', error);
        return { success: false, error: error.message };
    }
}
