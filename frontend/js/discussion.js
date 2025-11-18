// Discussion page functionality
document.addEventListener('DOMContentLoaded', async () => {
    const urlParams = new URLSearchParams(window.location.search);
    const newsId = urlParams.get('news_id');

    if (newsId) {
        await loadNewsArticle(newsId);
        await loadDiscussions(newsId);
        setupCreateDiscussion(newsId);
    }
});

async function loadNewsArticle(newsId) {
    const newsArticle = document.getElementById('newsArticle');
    if (!newsArticle) return;

    try {
        const news = await api.get(`/news/${newsId}`);
        newsArticle.innerHTML = `
            <div class="news-item">
                <h2>${news.title}</h2>
                <p>${news.content}</p>
            </div>
        `;
    } catch (error) {
        console.error('Error loading news:', error);
    }
}

async function loadDiscussions(newsId) {
    const discussionsList = document.getElementById('discussionsList');
    if (!discussionsList) return;

    try {
        const discussions = await apiHelpers.getDiscussions(newsId);
        const discussionData = discussions.data || [];

        if (discussionData.length === 0) {
            discussionsList.innerHTML = '<p>No discussions yet. Be the first to start one!</p>';
            return;
        }

        discussionsList.innerHTML = discussionData.map(discussion => `
            <div class="discussion-item">
                <h3>${discussion.title || 'Discussion'}</h3>
                <p>By: ${discussion.user?.name || 'Unknown'}</p>
                <p>Posts: ${discussion.posts?.length || 0}</p>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading discussions:', error);
    }
}

function setupCreateDiscussion(newsId) {
    const form = document.getElementById('createDiscussionForm');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const title = document.getElementById('discussionTitle').value;

        try {
            await api.post('/discussions', {
                news_id: newsId,
                title: title || null,
            });
            await loadDiscussions(newsId);
            form.reset();
        } catch (error) {
            console.error('Error creating discussion:', error);
        }
    });
}


