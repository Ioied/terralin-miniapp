// City page functionality
document.addEventListener('DOMContentLoaded', async () => {
    await loadCityNews();
});

async function loadCityNews() {
    const newsList = document.getElementById('newsList');
    if (!newsList) return;

    try {
        // Get user profile to know their city
        const user = await api.get('/user/profile');
        const cityId = user.city_id;

        if (!cityId) {
            newsList.innerHTML = '<p>No city selected</p>';
            return;
        }

        const response = await apiHelpers.getNews({ city_id: cityId });
        const news = response.data || [];

        if (news.length === 0) {
            newsList.innerHTML = '<p>No news available for your city</p>';
            return;
        }

        newsList.innerHTML = news.map(item => `
            <div class="news-item">
                <h3>${item.title}</h3>
                <p>${item.content.substring(0, 200)}...</p>
                <a href="discussion.html?news_id=${item.id}">Read more & Discuss</a>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading city news:', error);
        newsList.innerHTML = '<p>Error loading news</p>';
    }
}


