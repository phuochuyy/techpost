{{-- Runs before the page is painted, so that dark mode does not flash white first. --}}
<script>
    (() => {
        const root = document.documentElement;
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');

        if (root.dataset.appearance === 'system') {
            const apply = () => root.classList.toggle('dark', prefersDark.matches);

            apply();
            prefersDark.addEventListener('change', apply);
        }
    })();
</script>
