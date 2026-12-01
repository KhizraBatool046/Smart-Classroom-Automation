(function () {
    const savedTheme = localStorage.getItem('smartClassTheme') || 'light';

    function applyTheme(theme) {
        document.body.classList.toggle('dark-mode', theme === 'dark');
    }

    applyTheme(savedTheme);

    document.addEventListener('DOMContentLoaded', function () {
        const themeToggle = document.getElementById('themeToggle');

        if (!themeToggle) return;

        function updateButton(theme) {
            themeToggle.textContent = theme === 'dark'
                ? '☀️ Light Mode'
                : '🌙 Dark Mode';
        }

        updateButton(savedTheme);

        themeToggle.addEventListener('click', function () {
            const newTheme = document.body.classList.contains('dark-mode')
                ? 'light'
                : 'dark';

            localStorage.setItem('smartClassTheme', newTheme);
            applyTheme(newTheme);
            updateButton(newTheme);
        });
    });
})();
