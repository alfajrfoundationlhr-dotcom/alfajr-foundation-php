/*==================================================
AL FAJR FOUNDATION
PREMIUM MAIN JS
PART 1
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*=========================================
      SCROLL TO TOP BUTTON
    =========================================*/

    const scrollBtn = document.getElementById("scrollTopBtn");

    if (scrollBtn) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 400) {

                scrollBtn.classList.add("show");

            } else {

                scrollBtn.classList.remove("show");

            }

        });

        scrollBtn.addEventListener("click", function () {

            window.scrollTo({

                top: 0,

                behavior: "smooth"

            });

        });

    }

    /*=========================================
      SMOOTH SCROLL
    =========================================*/

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {

        anchor.addEventListener("click", function (e) {

            const target = document.querySelector(this.getAttribute("href"));

            if (!target) return;

            e.preventDefault();

            target.scrollIntoView({

                behavior: "smooth",

                block: "start"

            });

        });

    });

});
/*==================================================
PART 2
MOBILE MENU • STICKY HEADER • ACTIVE NAVIGATION
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*=========================================
      MOBILE MENU
    =========================================*/

    const menuBtn = document.querySelector(".menu-toggle");

    const navMenu = document.querySelector(".site-nav");

    if (menuBtn && navMenu) {

        menuBtn.addEventListener("click", function () {

            menuBtn.classList.toggle("active");

            navMenu.classList.toggle("is-open");

        });

        document.querySelectorAll(".site-nav a").forEach(link => {

            link.addEventListener("click", function () {

                menuBtn.classList.remove("active");

                navMenu.classList.remove("is-open");

            });

        });

    }


    /*=========================================
      STICKY HEADER
    =========================================*/

    const header = document.querySelector("header");

    if (header) {

        window.addEventListener("scroll", function () {

            if (window.scrollY > 80) {

                header.classList.add("sticky");

            } else {

                header.classList.remove("sticky");

            }

        });

    }


    /*=========================================
      ACTIVE MENU
    =========================================*/

    const sections = document.querySelectorAll("section[id]");

    const navLinks = document.querySelectorAll(".nav-links a");

    function activateMenu() {

        let current = "";

        sections.forEach(section => {

            const top = section.offsetTop - 120;

            const height = section.offsetHeight;

            if (window.scrollY >= top &&
                window.scrollY < top + height) {

                current = section.getAttribute("id");

            }

        });

        navLinks.forEach(link => {

            link.classList.remove("active");

            if (link.getAttribute("href") === "#" + current) {

                link.classList.add("active");

            }

        });

    }

    window.addEventListener("scroll", activateMenu);

    activateMenu();

});
/*==================================================
PART 3
SCROLL REVEAL • COUNTER • PERFORMANCE
==================================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*=========================================
      SCROLL REVEAL
    =========================================*/

    const revealItems = document.querySelectorAll(

        ".hero-content,\
         .hero-visual,\
         .about-card,\
         .institution-card,\
         .project-card,\
         .media-card,\
         .contact-card,\
         .footer-column"

    );

    const revealObserver = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add("show");

            }

        });

    }, {

        threshold: 0.15

    });

    revealItems.forEach(function (item) {

        item.classList.add("reveal");

        revealObserver.observe(item);

    });


    /*=========================================
      HERO COUNTER
    =========================================*/

    const counters = document.querySelectorAll(".stat-number");

    let counterStarted = false;

    function startCounter() {

        if (counterStarted) return;

        counterStarted = true;

        counters.forEach(function (counter) {

            const original = counter.innerText;

            const number = parseInt(original.replace(/\D/g, ""));

            if (isNaN(number)) return;

            let current = 0;

            const increment = Math.max(1, Math.ceil(number / 80));

            const timer = setInterval(function () {

                current += increment;

                if (current >= number) {

                    current = number;

                    clearInterval(timer);

                }

                counter.innerText = original.replace(/\d[\d,]*/, current);

            }, 20);

        });

    }

    const heroStats = document.querySelector(".hero-stats");

    if (heroStats) {

        const counterObserver = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    startCounter();

                }

            });

        }, {

            threshold: 0.4

        });

        counterObserver.observe(heroStats);

    }


    /*=========================================
      IMAGE FADE-IN
    =========================================*/

    const images = document.querySelectorAll("img");

    images.forEach(function (img) {

        img.addEventListener("load", function () {

            img.classList.add("loaded");

        });

    });


    /*=========================================
      PERFORMANCE
    =========================================*/

    let ticking = false;

    window.addEventListener("scroll", function () {

        if (!ticking) {

            window.requestAnimationFrame(function () {

                ticking = false;

            });

            ticking = true;

        }

    });

});