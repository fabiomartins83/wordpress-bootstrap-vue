jQuery(document).ready(
    function () {
        // show fade animation upon scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                } else {
                    entry.target.classList.remove('visible'); // Optional
                }
            });
        }, {
            threshold: 0.05
        });

        document.querySelectorAll('.fade-in').forEach(el => {
            observer.observe(el);
        });
        document.querySelectorAll('.fade-up').forEach(el => {
            observer.observe(el);
        });
        document.querySelectorAll('.fade-left').forEach(el => {
            observer.observe(el);
        });


    }
);