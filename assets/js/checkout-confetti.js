jQuery(function ($) {

    // Respect reduced motion preferences.
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Make sure the confetti library is available.
    if (typeof confetti !== 'function') {
        return;
    }

    // Prevent the animation from replaying on refresh.
    const storageKey = 'fr-confetti-' + window.location.pathname;

    try {
        if (sessionStorage.getItem(storageKey)) {
            return;
        }

        sessionStorage.setItem(storageKey, 'true');
    } catch (e) {
        // Continue if session storage is unavailable.
    }

    const options = {
        particleCount: 80,
        spread: 70,
        startVelocity: 45,
        colors: [
            '#fb0505',
            '#007cb8',
            '#181818',
            '#b5b5b5'
        ],
        ticks: 120,
        zIndex: 9999
    };

    // Allow the confirmation page to settle.
    setTimeout(function () {

        // Left side.
        confetti($.extend({}, options, {
            angle: 60,
            origin: { x: 0, y: 0.65 }
        }));

        // Right side.
        confetti($.extend({}, options, {
            angle: 120,
            origin: { x: 1, y: 0.65 }
        }));

    }, 400);

});