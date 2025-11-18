// Auth functionality
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const logoutBtn = document.getElementById('logoutBtn');

    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
        loadCountries();
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', handleLogout);
    }

    // Check if user is already logged in
    checkAuth();
});

async function handleLogin(e) {
    e.preventDefault();
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.style.display = 'none';

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    try {
        const response = await api.post('/login', { email, password });
        api.setToken(response.token);
        window.location.href = 'home.html';
    } catch (error) {
        errorDiv.textContent = error.message || 'Login failed';
        errorDiv.style.display = 'block';
    }
}

async function handleRegister(e) {
    e.preventDefault();
    const errorDiv = document.getElementById('errorMessage');
    errorDiv.style.display = 'none';

    const formData = {
        name: document.getElementById('name').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        password_confirmation: document.getElementById('password_confirmation').value,
        country_id: document.getElementById('country_id').value,
        city_id: document.getElementById('city_id').value || null,
    };

    if (formData.password !== formData.password_confirmation) {
        errorDiv.textContent = 'Passwords do not match';
        errorDiv.style.display = 'block';
        return;
    }

    try {
        const response = await api.post('/register', formData);
        api.setToken(response.token);
        window.location.href = 'home.html';
    } catch (error) {
        errorDiv.textContent = error.message || 'Registration failed';
        errorDiv.style.display = 'block';
    }
}

async function handleLogout() {
    try {
        await api.post('/logout');
        api.setToken(null);
        window.location.href = 'index.html';
    } catch (error) {
        console.error('Logout error:', error);
        api.setToken(null);
        window.location.href = 'index.html';
    }
}

function checkAuth() {
    const token = localStorage.getItem('auth_token');
    const currentPage = window.location.pathname.split('/').pop();

    // Pages that require auth
    const protectedPages = ['home.html', 'city.html', 'profile.html', 'discussion.html'];

    if (protectedPages.includes(currentPage) && !token) {
        window.location.href = 'login.html';
    }

    // Pages that should redirect if already logged in
    const authPages = ['login.html', 'register.html'];
    if (authPages.includes(currentPage) && token) {
        window.location.href = 'home.html';
    }
}

async function loadCountries() {
    const countrySelect = document.getElementById('country_id');
    const citySelect = document.getElementById('city_id');
    if (!countrySelect) return;

    try {
        const countries = await apiHelpers.getCountries();
        countries.forEach(country => {
            const option = document.createElement('option');
            option.value = country.id;
            option.textContent = country.name;
            countrySelect.appendChild(option);
        });

        // Load cities when country changes
        if (countrySelect && citySelect) {
            countrySelect.addEventListener('change', async (e) => {
                const countryId = e.target.value;
                citySelect.innerHTML = '<option value="">Select City</option>';
                
                if (countryId) {
                    try {
                        const cities = await apiHelpers.getCities(countryId);
                        cities.forEach(city => {
                            const option = document.createElement('option');
                            option.value = city.id;
                            option.textContent = city.name;
                            citySelect.appendChild(option);
                        });
                    } catch (error) {
                        console.error('Error loading cities:', error);
                    }
                }
            });
        }
    } catch (error) {
        console.error('Error loading countries:', error);
    }
}

