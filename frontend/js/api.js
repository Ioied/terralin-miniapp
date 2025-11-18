const API_BASE_URL = 'http://localhost:8000/api';

class ApiClient {
    constructor() {
        this.token = localStorage.getItem('auth_token');
    }

    async request(endpoint, options = {}) {
        const url = `${API_BASE_URL}${endpoint}`;
        const config = {
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            ...options,
        };

        if (this.token) {
            config.headers['Authorization'] = `Bearer ${this.token}`;
        }

        if (options.body && typeof options.body === 'object') {
            config.body = JSON.stringify(options.body);
        }

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Request failed');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    get(endpoint) {
        return this.request(endpoint, { method: 'GET' });
    }

    post(endpoint, data) {
        return this.request(endpoint, {
            method: 'POST',
            body: data,
        });
    }

    put(endpoint, data) {
        return this.request(endpoint, {
            method: 'PUT',
            body: data,
        });
    }

    delete(endpoint) {
        return this.request(endpoint, { method: 'DELETE' });
    }

    setToken(token) {
        this.token = token;
        if (token) {
            localStorage.setItem('auth_token', token);
        } else {
            localStorage.removeItem('auth_token');
        }
    }
}

const api = new ApiClient();

// Helper functions for common API calls
const apiHelpers = {
    async getCountries() {
        return api.get('/countries');
    },

    async getCities(countryId) {
        return api.get(`/countries/${countryId}/cities`);
    },

    async getNews(filters = {}) {
        const params = new URLSearchParams(filters).toString();
        return api.get(`/news?${params}`);
    },

    async getEvents(filters = {}) {
        const params = new URLSearchParams(filters).toString();
        return api.get(`/events?${params}`);
    },

    async getDiscussions(newsId) {
        return api.get(`/discussions?news_id=${newsId}`);
    },

    async getPosts(discussionId) {
        return api.get(`/posts?discussion_id=${discussionId}`);
    },
};

