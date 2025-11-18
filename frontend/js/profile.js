// Profile page functionality
document.addEventListener('DOMContentLoaded', async () => {
    await loadProfile();
});

async function loadProfile() {
    const profileInfo = document.getElementById('profileInfo');
    if (!profileInfo) return;

    try {
        const user = await api.get('/user/profile');
        profileInfo.innerHTML = `
            <h2>${user.name}</h2>
            <p><strong>Email:</strong> ${user.email}</p>
            <p><strong>Country:</strong> ${user.country?.name || 'N/A'}</p>
            <p><strong>City:</strong> ${user.city?.name || 'N/A'}</p>
            <p><strong>District:</strong> ${user.district?.name || 'N/A'}</p>
            <p><strong>Discussions:</strong> ${user.discussions?.length || 0}</p>
            <p><strong>Posts:</strong> ${user.posts?.length || 0}</p>
        `;
    } catch (error) {
        console.error('Error loading profile:', error);
        profileInfo.innerHTML = '<p>Error loading profile</p>';
    }
}


