document.addEventListener("DOMContentLoaded", () => {

    // بررسی بارگذاری GSAP
    if (!window.gsap || !window.ScrollTrigger) {
        console.warn("GSAP or ScrollTrigger is not loaded.");
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    // HERO
    const hero = document.querySelector(
        "#telemarketing-iraq [data-animate='hero']"
    );

    if (hero) {
        gsap.from(hero.children, {
            y: 45,
            opacity: 0,
            duration: 1,
            stagger: 0.18,
            ease: "power3.out"
        });
    }

    // SERVICE CARDS
    gsap.fromTo(
        "#telemarketing-iraq [data-animate='service-card']",
        {
            y: 55,
            opacity: 0
        },
        {
            y: 0,
            opacity: 1,
            duration: 0.8,
            stagger: 0.15,
            ease: "power3.out",
            scrollTrigger: {
                trigger: "#services",
                start: "top 80%",
                once: true
            }
        }
    );

    // COUNTRY CARDS
    gsap.fromTo(
        "#telemarketing-iraq [data-animate='country-card']",
        {
            y: 50,
            opacity: 0
        },
        {
            y: 0,
            opacity: 1,
            duration: 0.9,
            stagger: 0.25,
            ease: "power2.out",
            scrollTrigger: {
                trigger: "#telemarketing-iraq [data-section='countries']",
                start: "top 80%",
                once: true
            }
        }
    );

    // PROCESS STEPS
    gsap.fromTo(
        "#telemarketing-iraq [data-animate='process-step']",
        {
            y: 40,
            opacity: 0
        },
        {
            y: 0,
            opacity: 1,
            duration: 0.7,
            stagger: 0.2,
            ease: "power2.out",
            scrollTrigger: {
                trigger: "#telemarketing-iraq [data-section='process']",
                start: "top 80%",
                once: true
            }
        }
    );

    // CRM SECTION
    gsap.fromTo(
        "#telemarketing-iraq [data-animate='crm']",
        {
            x: 50,
            opacity: 0
        },
        {
            x: 0,
            opacity: 1,
            duration: 1,
            ease: "power3.out",
            scrollTrigger: {
                trigger: "#telemarketing-iraq [data-section='crm']",
                start: "top 80%",
                once: true
            }
        }
    );

    // FAQ
    gsap.fromTo(
        "#telemarketing-iraq details",
        {
            y: 20,
            opacity: 0
        },
        {
            y: 0,
            opacity: 1,
            duration: 0.5,
            stagger: 0.12,
            scrollTrigger: {
                trigger: "#telemarketing-iraq details:first-of-type",
                start: "top 85%",
                once: true
            }
        }
    );

});
