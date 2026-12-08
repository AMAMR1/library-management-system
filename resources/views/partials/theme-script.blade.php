<script>
    (function () {
        try {
            var theme = localStorage.getItem('library-theme');
            if (theme !== 'light' && theme !== 'dark') {
                theme = 'light';
            }
            document.documentElement.setAttribute('data-theme', theme);
        } catch (e) {}
    })();
</script>
