/* 
 * AURA THEME - Modern Real Estate CMS
 * JS Initialization (Lenis & GSAP)
 */

document.addEventListener("DOMContentLoaded", (event) => {
    // 1. Initialize Lenis (Smooth Scroll)
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // 2. Register GSAP ScrollTrigger
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Update ScrollTrigger on Lenis scroll
        lenis.on('scroll', ScrollTrigger.update);

        gsap.ticker.add((time)=>{
          lenis.raf(time * 1000);
        });
        
        gsap.ticker.lagSmoothing(0);

        // 3. Simple GSAP Reveal Animations
        const revealElements = document.querySelectorAll('.gsap-reveal');
        revealElements.forEach((el) => {
            gsap.to(el, {
                scrollTrigger: {
                    trigger: el,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                y: 0,
                opacity: 1,
                duration: 1,
                ease: "power3.out"
            });
        });

        const maskElements = document.querySelectorAll('.gsap-mask > *');
        maskElements.forEach((el) => {
            gsap.to(el, {
                scrollTrigger: {
                    trigger: el.parentElement,
                    start: "top 85%",
                    toggleActions: "play none none none"
                },
                y: 0,
                duration: 1,
                ease: "power4.out",
                stagger: 0.1
            });
        });
    }

    // 4. Header Scroll State
    const header = document.querySelector('.aura-header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // 5. Mobile Menu Toggle
    const hamburger = document.querySelector('.aura-hamburger');
    const mobileMenu = document.querySelector('.aura-mobile-menu');
    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            mobileMenu.classList.toggle('active');
        });
    }
});
