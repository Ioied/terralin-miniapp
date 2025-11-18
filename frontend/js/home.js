// Home page functionality
document.addEventListener('DOMContentLoaded', async () => {
    await loadEvents();
});

async function loadEvents() {
    const eventsList = document.getElementById('eventsList');
    if (!eventsList) return;

    try {
        const response = await apiHelpers.getEvents({ world: true });
        const events = response.data || [];

        if (events.length === 0) {
            eventsList.innerHTML = '<p>No events available</p>';
            return;
        }

        eventsList.innerHTML = events.map(event => `
            <div class="event-item">
                <h3>${event.title}</h3>
                <p>${event.description}</p>
                <small>${new Date(event.event_date || event.created_at).toLocaleDateString()}</small>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading events:', error);
        eventsList.innerHTML = '<p>Error loading events</p>';
    }
}


