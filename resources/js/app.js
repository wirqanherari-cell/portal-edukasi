const menuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

if (menuButton && mobileMenu) {
    menuButton.addEventListener('click', () => {
        const isOpen = !mobileMenu.classList.contains('hidden');
        mobileMenu.classList.toggle('hidden', isOpen);
        menuButton.setAttribute('aria-expanded', String(!isOpen));
    });
}

const themeToggle = document.getElementById('theme-toggle');

function sinkronkanTombolTema() {
    if (!themeToggle) return;

    const gelap = document.documentElement.classList.contains('dark');
    const label = gelap ? 'Aktifkan mode terang' : 'Aktifkan mode gelap';

    themeToggle.dataset.theme = gelap ? 'dark' : 'light';
    themeToggle.setAttribute('aria-label', label);
    themeToggle.setAttribute('title', label);
}

sinkronkanTombolTema();

themeToggle?.addEventListener('click', () => {
    const berikutnya = document.documentElement.classList.contains('dark') ? 'light' : 'dark';

    document.documentElement.classList.toggle('dark', berikutnya === 'dark');
    document.documentElement.style.colorScheme = berikutnya;

    try {
        localStorage.setItem('portal-theme', berikutnya);
    } catch (error) {
        // Tema tetap aktif untuk sesi ini walau penyimpanan tidak tersedia.
    }

    sinkronkanTombolTema();
});
