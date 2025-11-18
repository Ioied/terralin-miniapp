// i18n functionality
let currentLocale = localStorage.getItem('locale') || 'en';

const translations = {
    en: {
        'welcome.title': 'Welcome to Virtual World',
        'welcome.description': 'A virtual world where every user is a resident of a country. Read news, participate in discussions, and be part of your region\'s life.',
        'welcome.register': 'Register',
        'welcome.login': 'Login',
        'features.title': 'Features',
        'features.news': 'News',
        'features.newsDesc': 'Stay updated with the latest news from your region and the world.',
        'features.discussions': 'Discussions',
        'features.discussionsDesc': 'Participate in discussions about news and events.',
        'features.events': 'Events',
        'features.eventsDesc': 'Discover world events and regional happenings.',
        'login.title': 'Login',
        'login.email': 'Email',
        'login.password': 'Password',
        'login.submit': 'Login',
        'login.registerLink': 'Don\'t have an account? Register',
        'register.title': 'Register',
        'register.name': 'Name',
        'register.email': 'Email',
        'register.password': 'Password',
        'register.passwordConfirm': 'Confirm Password',
        'register.country': 'Country',
        'register.city': 'City (Optional)',
        'register.submit': 'Register',
        'register.loginLink': 'Already have an account? Login',
        'home.title': 'World Map & Events',
        'home.worldMap': 'World Map',
        'home.mapPlaceholder': 'World map visualization coming soon...',
        'home.worldEvents': 'World Events',
        'city.title': 'City News',
        'city.news': 'News',
        'discussion.title': 'Discussions',
        'discussion.create': 'Create Discussion',
        'discussion.createBtn': 'Create',
        'profile.title': 'My Profile',
    },
    ru: {
        'welcome.title': 'Добро пожаловать в Виртуальный Мир',
        'welcome.description': 'Виртуальный мир, где каждый пользователь - житель той или иной страны. Читайте новости, участвуйте в обсуждениях и будьте частью жизни своего региона.',
        'welcome.register': 'Регистрация',
        'welcome.login': 'Вход',
        'features.title': 'Возможности',
        'features.news': 'Новости',
        'features.newsDesc': 'Будьте в курсе последних новостей из вашего региона и мира.',
        'features.discussions': 'Обсуждения',
        'features.discussionsDesc': 'Участвуйте в обсуждениях новостей и событий.',
        'features.events': 'События',
        'features.eventsDesc': 'Открывайте мировые события и региональные происшествия.',
        'login.title': 'Вход',
        'login.email': 'Email',
        'login.password': 'Пароль',
        'login.submit': 'Войти',
        'login.registerLink': 'Нет аккаунта? Зарегистрироваться',
        'register.title': 'Регистрация',
        'register.name': 'Имя',
        'register.email': 'Email',
        'register.password': 'Пароль',
        'register.passwordConfirm': 'Подтвердите пароль',
        'register.country': 'Страна',
        'register.city': 'Город (необязательно)',
        'register.submit': 'Зарегистрироваться',
        'register.loginLink': 'Уже есть аккаунт? Войти',
        'home.title': 'Карта мира и события',
        'home.worldMap': 'Карта мира',
        'home.mapPlaceholder': 'Визуализация карты мира скоро появится...',
        'home.worldEvents': 'Мировые события',
        'city.title': 'Новости города',
        'city.news': 'Новости',
        'discussion.title': 'Обсуждения',
        'discussion.create': 'Создать обсуждение',
        'discussion.createBtn': 'Создать',
        'profile.title': 'Мой профиль',
    }
};

function setLocale(locale) {
    currentLocale = locale;
    localStorage.setItem('locale', locale);
    updateTranslations();
}

function t(key) {
    return translations[currentLocale][key] || translations.en[key] || key;
}

function updateTranslations() {
    document.querySelectorAll('[data-i18n]').forEach(element => {
        const key = element.getAttribute('data-i18n');
        element.textContent = t(key);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const languageSelect = document.getElementById('languageSelect');
    if (languageSelect) {
        languageSelect.value = currentLocale;
        languageSelect.addEventListener('change', (e) => {
            setLocale(e.target.value);
        });
    }
    updateTranslations();
});


