document.addEventListener('DOMContentLoaded', () => {

    const gallery = document.querySelector('#zs-showroom-gallery');

    if (!gallery) return;

    if (typeof gsap === 'undefined') {
        console.error('Showroom Gallery: GSAP is not loaded.');
        return;
    }

    const slides = [...gallery.querySelectorAll('.zs-gallery-slide')];
    const dotsContainer = gallery.querySelector('#zs-gallery-dots');

    const prevButton = gallery.querySelector('#zs-gallery-prev');
    const nextButton = gallery.querySelector('#zs-gallery-next');
    const zoomButton = gallery.querySelector('#zs-gallery-zoom');
    const currentCounter = gallery.querySelector('#zs-gallery-current');

    const lightbox = document.querySelector('#zs-gallery-lightbox');
    const lightboxImage = document.querySelector('#zs-lightbox-image');
    const lightboxCaption = document.querySelector('#zs-lightbox-caption');

    const lightboxClose = document.querySelector('#zs-lightbox-close');
    const lightboxPrev = document.querySelector('#zs-lightbox-prev');
    const lightboxNext = document.querySelector('#zs-lightbox-next');

    if (!slides.length || !dotsContainer) return;

    const total = slides.length;

    let current = 0;
    let autoplayTimer = null;
    let isLightboxOpen = false;
    let touchStartX = 0;

    const dots = [];
    

    // Build pagination.
    slides.forEach((slide, index) => {

        const dot = document.createElement('button');

        dot.type = 'button';
        dot.setAttribute('aria-label', `نمایش تصویر ${index + 1}`);

        dot.className =
            'h-2.5 w-2.5 rounded-full bg-gray-300 transition-all duration-300';

        dot.addEventListener('click', () => {
            showSlide(index);
        });

        dotsContainer.appendChild(dot);
        dots.push(dot);
    });

    // Reset animation properties.
    function resetSlide(slide) {

        const image = slide.querySelector('.zs-gallery-image');
        const caption = slide.querySelector('.zs-gallery-caption');
        const title = slide.querySelector('.zs-gallery-title');
        const description = slide.querySelector('.zs-gallery-description');

        if (image) gsap.set(image, { scale: 1.08 });

        [caption, title, description].forEach(element => {
            if (element) {
                gsap.set(element, {
                    autoAlpha: 0,
                    y: 18
                });
            }
        });
    }

    // Animate the active slide.
    function animateSlide(slide) {

        const image = slide.querySelector('.zs-gallery-image');
        const caption = slide.querySelector('.zs-gallery-caption');
        const title = slide.querySelector('.zs-gallery-title');
        const description = slide.querySelector('.zs-gallery-description');

        const timeline = gsap.timeline();

        if (image) {
            timeline.to(image, {
                scale: 1,
                duration: 5.5,
                ease: 'none'
            }, 0);
        }

        [caption, title, description].forEach((element, index) => {
            if (element) {
                timeline.to(element, {
                    autoAlpha: 1,
                    y: 0,
                    duration: 0.65,
                    ease: 'power2.out'
                }, 0.15 + index * 0.12);
            }
        });
    }

    function showSlide(index) {

        const nextIndex = (index + total) % total;

        if (nextIndex === current && slides[current].classList.contains('is-active')) {
            return;
        }

        const oldSlide = slides[current];
        const newSlide = slides[nextIndex];

        current = nextIndex;

        // Hide old slide.
        oldSlide.classList.remove('is-active');
        oldSlide.setAttribute('aria-hidden', 'true');

        gsap.set(oldSlide, {
            autoAlpha: 0,
            zIndex: 0
        });

        // Prepare new slide.
        slides.forEach(slide => {
            if (slide !== newSlide) {
                slide.classList.remove('is-active');
            }
        });

        resetSlide(newSlide);

        newSlide.classList.add('is-active');
        newSlide.setAttribute('aria-hidden', 'false');

        gsap.set(newSlide, {
            autoAlpha: 1,
            zIndex: 10
        });

        animateSlide(newSlide);

        // Update dots.
        dots.forEach((dot, dotIndex) => {

            const active = dotIndex === current;

            dot.style.width = active ? '28px' : '10px';
            dot.style.backgroundColor = active ? '#468432' : '#d1d5db';

            dot.setAttribute(
                'aria-current',
                active ? 'true' : 'false'
            );
        });

        // Update counter.
        if (currentCounter) {
            currentCounter.textContent = String(current + 1).padStart(2, '0');
        }

        if (isLightboxOpen) {
            updateLightbox();
        }

        restartAutoplay();
    }

    function nextSlide() {
        showSlide(current + 1);
    }

    function prevSlide() {
        showSlide(current - 1);
    }

    // Lightbox.
    function updateLightbox() {

        const activeImage = slides[current].querySelector('img');
        const activeTitle = slides[current].querySelector('.zs-gallery-title');

        if (!activeImage || !lightboxImage) return;

        lightboxImage.src = activeImage.src;
        lightboxImage.alt = activeImage.alt;

        if (lightboxCaption) {
            lightboxCaption.textContent = activeTitle
                ? activeTitle.textContent
                : '';
        }

        gsap.fromTo(
            lightboxImage,
            { autoAlpha: 0, scale: 0.97 },
            {
                autoAlpha: 1,
                scale: 1,
                duration: 0.35,
                ease: 'power2.out'
            }
        );
    }

    function openLightbox() {

        if (!lightbox) return;

        isLightboxOpen = true;
        stopAutoplay();

        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');

        updateLightbox();

        gsap.fromTo(
            lightbox,
            { autoAlpha: 0 },
            { autoAlpha: 1, duration: 0.25 }
        );

        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {

        if (!lightbox || !isLightboxOpen) return;

        isLightboxOpen = false;

        gsap.to(lightbox, {
            autoAlpha: 0,
            duration: 0.2,
            onComplete: () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                gsap.set(lightbox, { clearProps: 'opacity,visibility' });
            }
        });

        document.body.style.overflow = '';
        startAutoplay();
    }

    // Controls.
    prevButton?.addEventListener('click', prevSlide);
    nextButton?.addEventListener('click', nextSlide);

    zoomButton?.addEventListener('click', openLightbox);
    lightboxClose?.addEventListener('click', closeLightbox);

    lightboxPrev?.addEventListener('click', prevSlide);
    lightboxNext?.addEventListener('click', nextSlide);

    // Click image to open.
    slides.forEach(slide => {
        slide.querySelector('img')?.addEventListener('click', openLightbox);
    });

    lightbox?.addEventListener('click', event => {
        if (event.target === lightbox) closeLightbox();
    });

    // Keyboard.
    document.addEventListener('keydown', event => {

        if (!isLightboxOpen) return;

        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowRight') prevSlide();
        if (event.key === 'ArrowLeft') nextSlide();
    });

    // Touch.
    const viewport = gallery.querySelector('.zs-gallery-slide')?.parentElement;

    viewport?.addEventListener('touchstart', event => {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });

    viewport?.addEventListener('touchend', event => {

        const difference =
            event.changedTouches[0].screenX - touchStartX;

        if (Math.abs(difference) < 45) return;

        if (difference < 0) nextSlide();
        else prevSlide();

    }, { passive: true });

    // Autoplay.
    function startAutoplay() {

        stopAutoplay();

        if (total < 2 || isLightboxOpen) return;

        autoplayTimer = setInterval(nextSlide, 6500);
    }

    function stopAutoplay() {

        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    function restartAutoplay() {
        startAutoplay();
    }

    gallery.addEventListener('mouseenter', stopAutoplay);

    gallery.addEventListener('mouseleave', () => {
        if (!isLightboxOpen) startAutoplay();
    });

    // Initialize.
    slides.forEach((slide, index) => {

        if (index === 0) {
            slide.classList.add('is-active');
            slide.setAttribute('aria-hidden', 'false');
            gsap.set(slide, { autoAlpha: 1, zIndex: 10 });
            resetSlide(slide);
            animateSlide(slide);
        } else {
            slide.classList.remove('is-active');
            slide.setAttribute('aria-hidden', 'true');
            gsap.set(slide, { autoAlpha: 0, zIndex: 0 });
        }
    });

    showInitialDots();
    startAutoplay();

    function showInitialDots() {
        dots.forEach((dot, index) => {
            const active = index === 0;

            dot.style.width = active ? '28px' : '10px';
            dot.style.backgroundColor = active ? '#468432' : '#d1d5db';
            dot.setAttribute('aria-current', active ? 'true' : 'false');
        });
    }

});
