document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.querySelector('.para-menu-toggle');
    const menu = document.querySelector('.para-menu');
    const header = document.querySelector('.para-site-header');
    const scrollIndicator = document.querySelector('.para-scroll-indicator');

    // Mobile Toggle
    toggle.addEventListener('click', function() {
        menu.classList.toggle('is-active');
    });

    // Scroll Indicator Click to Scroll Down
    if (scrollIndicator) {
        scrollIndicator.addEventListener('click', function() {
            window.scrollBy({
                top: window.innerHeight,
                behavior: 'smooth'
            });
        });
    }

    // Sticky Header Effect on Scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.style.background = '#1b1412';
            header.style.padding = '15px 0';
            header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        } else {
            header.style.background = 'transparent';
            header.style.padding = '25px 0';
            header.style.boxShadow = 'none';
        }
    });

    // Testimonials Carousel
    const carousel = document.querySelector('.testimonials-carousel');
    const cards = document.querySelectorAll('.testimonial-card');
    const dots = document.querySelectorAll('.carousel-dots .dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    
    let currentSlide = 0;

    function showSlide(n) {
        if (carousel && cards.length > 0) {
            const cardWidth = cards[0].offsetWidth + 30;
            carousel.scrollLeft = n * cardWidth;
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === n);
            });
            currentSlide = n;
        }
    }

    if (prevBtn && nextBtn && cards.length > 0) {
        prevBtn.addEventListener('click', function() {
            currentSlide = (currentSlide - 1 + cards.length) % cards.length;
            showSlide(currentSlide);
        });

        nextBtn.addEventListener('click', function() {
            currentSlide = (currentSlide + 1) % cards.length;
            showSlide(currentSlide);
        });

        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });
    }
    // --- NEW: FAQ ACCORDION LOGIC ---
    const faqHeaders = document.querySelectorAll('.accordion-header');
    
    faqHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const item = this.parentElement;
            
            // Toggle active class on the clicked item
            item.classList.toggle('active');
            
            // Close other FAQ items to keep it clean
            faqHeaders.forEach(otherHeader => {
                if (otherHeader !== header) {
                    otherHeader.parentElement.classList.remove('active');
                }
            });
        });
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper('.team-swiper', {
        slidesPerView: 1, // Mobile
        spaceBetween: 20,
        loop: true,
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        
        breakpoints: {
            // Tablet
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            // Laptop
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
            // Desktop
            1440: {
                slidesPerView: 4,
                spaceBetween: 30,
            },
        },
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const header = document.querySelector('.site-header');

    window.addEventListener('scroll', () => {
        // If user scrolls more than 50px, add the class
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    });
});
document.addEventListener('DOMContentLoaded', function() {
    const trigger = document.getElementById('video-trigger');
    const playCursor = document.getElementById('play-cursor');

    if (trigger && playCursor) {
        window.addEventListener('mousemove', (e) => {
            // Update position of the custom cursor
            playCursor.style.left = e.clientX + 'px';
            playCursor.style.top = e.clientY + 'px';
        });

        trigger.addEventListener('click', () => {
            console.log("Open Video Modal Here");
            // You can trigger a lightbox or YouTube embed here
        });
    }
});

jQuery(document).ready(function($) {
    $('.filter-btn').on('click', function() {
        // Change active class
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');

        var filterValue = $(this).attr('data-filter');

        if (filterValue === 'all') {
            $('.csr-card').removeClass('hidden').fadeIn(400);
        } else {
            $('.csr-card').each(function() {
                if ($(this).hasClass(filterValue)) {
                    $(this).removeClass('hidden').fadeIn(400);
                } else {
                    $(this).addClass('hidden').fadeOut(200);
                }
            });
        }
    });
});
document.addEventListener("DOMContentLoaded", function() {
    // 1. Scroll Reveal Animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add("is-visible");
                }, (index % 4) * 120);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll(".animate-card").forEach(card => observer.observe(card));

    // 2. Category Filter Logic
    const filterBtns = document.querySelectorAll(".filter-btn");
    const cards = document.querySelectorAll(".csr-card");

    filterBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            filterBtns.forEach(b => b.classList.remove("active"));
            btn.classList.add("active");

            const filter = btn.getAttribute("data-filter");

            cards.forEach(card => {
                if (filter === "all" || card.classList.contains(filter)) {
                    card.style.display = "block";
                    setTimeout(() => card.style.opacity = "1", 10);
                } else {
                    card.style.opacity = "0";
                    setTimeout(() => card.style.display = "none", 400);
                }
            });
        });
    });
});
document.addEventListener("DOMContentLoaded", function() {
    // 1. Counter Logic
    const counters = document.querySelectorAll('.counter');
    const observerOptions = { threshold: 0.7 };

    const startCounter = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                const speed = 200; // lower is faster

                const updateCount = () => {
                    const count = +counter.innerText;
                    const inc = target / speed;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + inc);
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
                observer.unobserve(counter);
            }
        });
    };

    const counterObserver = new IntersectionObserver(startCounter, observerOptions);
    counters.forEach(c => counterObserver.observe(c));

    // 2. Simple Testimonial Carousel Logic
    // If you are using Slick: $('.testimonial-slider').slick({ ... });
});
document.addEventListener("DOMContentLoaded", function() {
    const testimonialSwiper = new Swiper('.testimonial-swiper', {
        loop: true,
        speed: 800,
        spaceBetween: 50,
        slidesPerView: 1, // Focus on one impact story at a time
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const accordionItems = document.querySelectorAll('.faq-item');

    accordionItems.forEach(item => {
        const trigger = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');

        trigger.addEventListener('click', () => {
            const isOpen = item.classList.contains('active');

            // 1. Close all other open items (Accordion Mode)
            accordionItems.forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.classList.remove('active');
                    otherItem.querySelector('.faq-answer').style.maxHeight = '0px';
                }
            });

            // 2. Toggle the current item
            if (!isOpen) {
                item.classList.add('active');
                // Calculate scrollHeight to allow for dynamic content height
                answer.style.maxHeight = answer.scrollHeight + "px";
            } else {
                item.classList.remove('active');
                answer.style.maxHeight = '0px';
            }
        });
    });
});
document.addEventListener("DOMContentLoaded", function() {
    
    // Create the Observer
    const observerOptions = {
        threshold: 0.15 // Trigger when 15% of the element is visible
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add the 'active' or 'in-view' class
                entry.target.classList.add('active');
                entry.target.classList.add('in-view');
                
                // Stop observing once animated (optional)
                // observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Apply to all reveal items, cards, and the vertical flow
    document.querySelectorAll('.reveal-item, .animate-card, .vertical-step-flow').forEach(el => {
        observer.observe(el);
    });
});

jQuery(document).ready(function($) {
    // FAQ Accordion Toggle
    $('.accordion-header').on('click', function() {
        const $item = $(this).parent('.accordion-item');
        
        // 1. Close other open items (Optional)
        $('.accordion-item').not($item).removeClass('active');

        // 2. Toggle the clicked item
        $item.toggleClass('active');
    });
});