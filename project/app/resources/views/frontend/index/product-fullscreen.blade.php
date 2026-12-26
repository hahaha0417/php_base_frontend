<style>
    html.product-view-fullscreen #product-categories,
    html.product-view-fullscreen #product-demo-content { min-height: 100vh; }
</style>
<script>
    (() => {
        const target = document.getElementById(@json($fullscreenTarget));
        let active = false;
        let previousPosition = null;

        const updateFullscreen = () => {
            // Browser F11 does not consistently fire the Fullscreen API event.
            const browserFullscreen = Math.abs(window.innerHeight - screen.height) <= 2 && Math.abs(window.innerWidth - screen.width) <= 2;
            const nextActive = Boolean(document.fullscreenElement) || browserFullscreen;
            if (nextActive === active) return;

            if (nextActive) {
                previousPosition = { x: window.scrollX, y: window.scrollY };
                active = true;
                document.documentElement.classList.add('product-view-fullscreen');
                requestAnimationFrame(() => {
                    if (active) target.scrollIntoView({ behavior: 'instant', block: 'start' });
                });
            } else {
                active = false;
                document.documentElement.classList.remove('product-view-fullscreen');
                if (previousPosition) {
                    const position = previousPosition;
                    previousPosition = null;
                    requestAnimationFrame(() => window.scrollTo({ left: position.x, top: position.y, behavior: 'instant' }));
                }
            }
        };

        window.addEventListener('resize', updateFullscreen);
        document.addEventListener('fullscreenchange', updateFullscreen);
        updateFullscreen();
    })();
</script>
