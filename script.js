let tg = window.Telegram.WebApp;
tg.expand(); // Расширяет окно

document.getElementById("username").innerText = tg.initDataUnsafe.user?.first_name || "Гость";