<script>
    (() => {
        try {
            const stored = localStorage.getItem('portal-theme');
            const gelap = stored === 'dark'
                || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches);

            document.documentElement.classList.toggle('dark', gelap);
            document.documentElement.style.colorScheme = gelap ? 'dark' : 'light';
        } catch (error) {
            // LocalStorage bisa diblokir; biarkan tema default tetap dipakai.
        }
    })();
</script>
