<footer>
    <div class="container">
        <p>
            &copy; <?php echo date('Y'); ?>
            TEAM PURA. All Rights Reserved.
        </p>
    </div>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const menuToggle = document.getElementById("menuToggle");
    const navigation = document.getElementById("navigation");
    const centeredSectionIds = ['home', 'about', 'members', 'skills', 'projects', 'contact'];

    const imageViewer = document.createElement('dialog');
    imageViewer.className = 'image-lightbox';
    imageViewer.setAttribute('aria-label', 'Zoomed image');
    imageViewer.innerHTML =
        '<button type="button" class="image-lightbox-close" aria-label="Close zoomed image">×</button>' +
        '<img class="image-lightbox-photo" src="" alt="">' +
        '<p class="image-lightbox-caption"></p>';
    document.body.appendChild(imageViewer);

    const imageViewerPhoto = imageViewer.querySelector('.image-lightbox-photo');
    const imageViewerCaption = imageViewer.querySelector('.image-lightbox-caption');
    const imageViewerClose = imageViewer.querySelector('.image-lightbox-close');

    const closeImageViewer = function () {
        if (imageViewer.open) {
            imageViewer.close();
        }
    };

    imageViewerClose.addEventListener('click', closeImageViewer);
    imageViewer.addEventListener('click', function (event) {
        if (event.target === imageViewer) {
            closeImageViewer();
        }
    });
    imageViewer.addEventListener('cancel', function (event) {
        event.preventDefault();
        closeImageViewer();
    });

    document.querySelectorAll('.profile-photo-toggle').forEach(function (photo) {
        const frame = photo.closest('.individual-photo-frame');
        const toggle = document.querySelector('[data-dance-gif-toggle]');
        const toggleLabel = toggle ? toggle.querySelector('.dance-gif-toggle-label') : null;
        const normalSrc = photo.dataset.normalSrc;
        const danceSrc = photo.dataset.danceSrc;

        const setProfilePhoto = function (showDanceGif) {
            photo.src = showDanceGif ? danceSrc : normalSrc;
            photo.setAttribute('aria-pressed', showDanceGif ? 'true' : 'false');

            if (toggle) {
                toggle.setAttribute('aria-expanded', showDanceGif ? 'true' : 'false');
            }
            if (toggleLabel) {
                toggleLabel.textContent = showDanceGif ? 'Back to Normal Photo' : 'Show Dancing GIF';
            }
            if (frame) {
                frame.classList.toggle('is-dancing', showDanceGif);
            }
        };

        photo.addEventListener('click', function () {
            setProfilePhoto(photo.getAttribute('aria-pressed') !== 'true');
        });
        photo.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                setProfilePhoto(photo.getAttribute('aria-pressed') !== 'true');
            }
        });

        if (toggle) {
            toggle.addEventListener('click', function () {
                setProfilePhoto(photo.getAttribute('aria-pressed') !== 'true');
            });
        }
    });

    document.querySelectorAll('img').forEach(function (image) {
        if (image.closest('.image-lightbox') ||
            image.getAttribute('aria-hidden') === 'true' ||
            image.classList.contains('profile-photo-toggle')) {
            return;
        }

        image.classList.add('zoomable-image');
        image.setAttribute('tabindex', '0');
        image.setAttribute('role', 'button');

        const openImageViewer = function (event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            imageViewerPhoto.src = image.currentSrc || image.src;
            imageViewerPhoto.alt = image.alt || 'Zoomed image';
            imageViewerCaption.textContent = image.alt || '';
            imageViewerCaption.hidden = !image.alt;

            if (typeof imageViewer.showModal === 'function') {
                imageViewer.showModal();
            }
        };

        image.addEventListener('click', openImageViewer);
        image.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                openImageViewer(event);
            }
        });
    });

    document.querySelectorAll('[data-open-project-gallery]').forEach(function (button) {
        button.addEventListener('click', function () {
            const projectId = button.getAttribute('data-open-project-gallery');
            const gallery = document.getElementById('project-gallery-' + projectId);
            if (gallery && typeof gallery.showModal === 'function') {
                gallery.showModal();
            }
        });
    });

    document.querySelectorAll('dialog[data-project-gallery]').forEach(function (gallery) {
        const closeButton = gallery.querySelector('[data-close-project-gallery]');
        if (closeButton) {
            closeButton.addEventListener('click', function () {
                gallery.close();
            });
        }

        gallery.addEventListener('click', function (event) {
            if (event.target === gallery) {
                gallery.close();
            }
        });
    });

    if (menuToggle && navigation) {
        menuToggle.addEventListener("click", function () {
            navigation.classList.toggle("active");
        });

        const navLinks = navigation.querySelectorAll("a");
        navLinks.forEach(function (link) {
            link.addEventListener("click", function () {
                navigation.classList.remove("active");

                if (link.hash && window.location.hash === link.hash &&
                    centeredSectionIds.indexOf(link.hash.slice(1)) !== -1) {
                    const targetSection = document.getElementById(link.hash.slice(1));
                    if (targetSection) {
                        targetSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            });
        });
    }

    // Hash scroll & landing animation (when returning to #members)
    function handleHashLanding() {
        if (window.location.hash) {
            const target = document.querySelector(window.location.hash);
            if (target) {
                setTimeout(function () {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: centeredSectionIds.indexOf(window.location.hash.slice(1)) !== -1
                            ? 'center'
                            : 'start'
                    });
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
        }, { threshold: 0.1, rootMargin: '0px 0px -6% 0px' });

        document.querySelectorAll('.section-title, .member-card, .skill-card, .project-card, .about-card, .contact-panel, .individual-photo-frame').forEach(function (el) {
            el.classList.add('reveal-on-scroll');
            observer.observe(el);
        });
    }

    const resumeTriggers = document.querySelectorAll('.resume-trigger');
    resumeTriggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const dialog = document.getElementById(trigger.dataset.dialog);
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('.resume-dialog').forEach(function (dialog) {
        const closeButton = dialog.querySelector('.resume-dialog-close');
        const closeDialog = function () {
            if (!dialog.open || dialog.classList.contains('is-closing')) {
                return;
            }

            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion) {
                dialog.close();
                return;
            }

            dialog.classList.add('is-closing');
            window.setTimeout(function () {
                dialog.close();
                dialog.classList.remove('is-closing');
            }, 240);
        };

        if (closeButton) {
            closeButton.addEventListener('click', function () {
                closeDialog();
            });
        }
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                closeDialog();
            }
        });
        dialog.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeDialog();
        });
    });
});
</script>

<?php wp_footer(); ?>
</body>
</html>
