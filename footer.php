<footer>
    <div class="container">
        <p>
            &copy; <?php echo date('Y'); ?>
            TEAM UNCHAKA. All Rights Reserved.
        </p>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menuToggle");
    const navigation = document.getElementById("navigation");

    if (menuToggle && navigation) {
        menuToggle.addEventListener("click", function () {
            navigation.classList.toggle("active");
        });

        const navLinks = navigation.querySelectorAll("a");
        navLinks.forEach(function (link) {
            link.addEventListener("click", function () {
                navigation.classList.remove("active");
            });
        });
    }

    // Hash scroll & landing animation (when returning to #members)
    function handleHashLanding() {
        if (window.location.hash) {
            const target = document.querySelector(window.location.hash);
            if (target) {
                setTimeout(function () {
                    target.scrollIntoView({ behavior: 'smooth' });
                    if (window.location.hash === '#members') {
                        target.classList.add('members-highlight-pulse');
                        setTimeout(function () {
                            target.classList.remove('members-highlight-pulse');
                        }, 2200);
                    }
                }, 100);
            }
        }
    }

    handleHashLanding();
    window.addEventListener('hashchange', handleHashLanding);

    // Scroll reveal animation for cards
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in-view');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.member-card, .skill-card, .project-card, .about-card').forEach(function (el) {
            el.classList.add('reveal-on-scroll');
            observer.observe(el);
        });
    }
});
</script>

<?php wp_footer(); ?>
</body>
</html>
