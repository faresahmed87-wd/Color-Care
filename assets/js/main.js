// Main JavaScript file

document.addEventListener('DOMContentLoaded', function() {
    console.log('Color Care application loaded');
    
    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navbarRight = document.querySelector('.navbar-right');
    const navbarMenu = document.getElementById('navbarMenu');
    
    if (mobileMenuToggle && navbarRight) {
        mobileMenuToggle.addEventListener('click', function() {
            navbarRight.classList.toggle('active');
        });
    }
    
    // Dropdown Menu Toggle for Mobile
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth <= 968) {
                e.preventDefault();
                const dropdown = this.parentElement;
                dropdown.classList.toggle('active');
            }
        });
    });
    
    
    // Close mobile menu when clicking on a link
    const navLinks = document.querySelectorAll('.nav-link');
    const signInBtn = document.querySelector('.signin-btn');
    
    navLinks.forEach(function(link) {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 968 && navbarRight) {
                navbarRight.classList.remove('active');
            }
        });
    });

    // Close mobile menu when clicking Sign In button
    if (signInBtn && navbarRight) {
        signInBtn.addEventListener('click', function() {
            if (window.innerWidth <= 968) {
                navbarRight.classList.remove('active');
            }
        });
    }
    
    // Close mobile menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 968 && navbarRight) {
            navbarRight.classList.remove('active');
            // Reset dropdowns
            document.querySelectorAll('.dropdown').forEach(function(dropdown) {
                dropdown.classList.remove('active');
            });
        }
    });

    // Language toggle: preserve scroll position and form fields across reload
    const langToggle = document.querySelector('.lang-toggle');
    if (langToggle) {
        langToggle.addEventListener('click', function (e) {
            e.preventDefault();
            try {
                sessionStorage.setItem('lang_scroll', String(window.scrollY || window.pageYOffset || 0));
                var path = window.location.pathname || '/';
                var form = document.querySelector('form');
                if (form) {
                    var data = {};
                    form.querySelectorAll('input, textarea, select').forEach(function (el) {
                        if (el.name && el.type !== 'submit' && el.type !== 'hidden') {
                            data[el.name] = el.value;
                        }
                    });
                    if (Object.keys(data).length) {
                        sessionStorage.setItem('form_restore_' + path, JSON.stringify(data));
                    }
                }
                if (path.indexOf('reviews') !== -1 && typeof window.reviewsExtraIndex === 'number') {
                    sessionStorage.setItem('reviews_extra_index', String(window.reviewsExtraIndex));
                }
            } catch (err) {
                // ignore storage errors
            }
            window.location.href = this.href;
        });
    }

    // Restore scroll position after language change
    try {
        const storedScroll = sessionStorage.getItem('lang_scroll');
        if (storedScroll !== null) {
            sessionStorage.removeItem('lang_scroll');
            const y = parseInt(storedScroll, 10);
            if (!isNaN(y)) {
                window.scrollTo(0, y);
            }
        }
    } catch (err) {
        // ignore storage errors
    }

    // Restore form fields after language change (so inputs are not cleared)
    try {
        var path = window.location.pathname || '/';
        var saved = sessionStorage.getItem('form_restore_' + path);
        if (saved) {
            sessionStorage.removeItem('form_restore_' + path);
            var data = JSON.parse(saved);
            var form = document.querySelector('form');
            if (form && data) {
                Object.keys(data).forEach(function (name) {
                    var el = form.querySelector('[name="' + name.replace(/"/g, '\\"') + '"]');
                    if (el && (el.tagName === 'SELECT' || el.type !== 'hidden')) {
                        el.value = data[name];
                    }
                });
            }
        }
    } catch (err) {
        // ignore
    }

    // Products Sliders (supports multiple instances)
    document.querySelectorAll('.products-slider-wrapper').forEach(function(wrapper, sliderIdx) {
        const slider = wrapper.querySelector('.products-slider');
        const prevBtn = wrapper.querySelector('.slider-btn-prev');
        const nextBtn = wrapper.querySelector('.slider-btn-next');
        const dotsContainer = wrapper.parentElement.querySelector('.slider-dots');

        if (!slider || !prevBtn || !nextBtn) return;

        // Detect RTL mode (page level, not slider level since slider is forced to LTR)
        const isRTL = document.documentElement.dir === 'rtl';

        let currentIndex = 0;
        const pathKey = window.location.pathname || '/';
        const storageKey = 'products_slider_index_' + pathKey + '_' + sliderIdx;

        // Restore slider index (position) after language change / reload
        try {
            const storedIndex = sessionStorage.getItem(storageKey);
            if (storedIndex !== null) {
                const n = parseInt(storedIndex, 10);
                if (!isNaN(n) && n >= 0) {
                    currentIndex = n;
                }
            }
        } catch (err) {
            // ignore storage errors
        }

        let cardsPerView = 3;
        const productCards = slider.querySelectorAll('.product-card');
        const totalCards = productCards.length;

        function updateCardsPerView(animate) {
            if (window.innerWidth <= 576) {
                cardsPerView = 1;
            } else if (window.innerWidth <= 968) {
                cardsPerView = 2;
            } else {
                cardsPerView = 3;
            }
            updateSlider(animate);
        }

        function getCurrentIndexFromScroll() {
            if (productCards.length === 0) return 0;
            const cardWidth = productCards[0].offsetWidth + 24;
            // Slider is forced to LTR, so scrollLeft works normally
            const scrollPos = slider.scrollLeft;
            return Math.round(scrollPos / cardWidth);
        }

        function updateSlider(animate) {
            if (productCards.length === 0) return;

            const cardWidth = productCards[0].offsetWidth + 24; // card width + gap
            const maxIndex = Math.max(0, totalCards - cardsPerView);
            currentIndex = Math.min(currentIndex, maxIndex);
            currentIndex = Math.max(0, currentIndex);

            // Slider is forced to LTR, so scrollLeft works normally
            const scrollPosition = currentIndex * cardWidth;

            if (animate === false) {
                slider.scrollLeft = scrollPosition;
            } else {
                slider.scrollTo({
                    left: scrollPosition,
                    behavior: 'smooth'
                });
            }

            // Persist position so it survives language changes / reloads
            try {
                sessionStorage.setItem(storageKey, String(currentIndex));
            } catch (err) {
                // ignore
            }

            // In RTL, swap the button logic (buttons are visually swapped but scroll logic is same)
            if (isRTL) {
                prevBtn.disabled = currentIndex >= maxIndex;
                nextBtn.disabled = currentIndex === 0;
            } else {
                prevBtn.disabled = currentIndex === 0;
                nextBtn.disabled = currentIndex >= maxIndex;
            }
            updateDots();
        }

        function createDots() {
            if (!dotsContainer) return;

            dotsContainer.innerHTML = '';
            const totalDots = Math.ceil(totalCards / cardsPerView);
            const activeDotIndex = Math.floor(currentIndex / cardsPerView);

            for (let i = 0; i < totalDots; i++) {
                const dot = document.createElement('div');
                dot.classList.add('slider-dot');
                if (i === activeDotIndex) dot.classList.add('active');
                dot.addEventListener('click', function() {
                    currentIndex = i * cardsPerView;
                    updateSlider();
                });
                dotsContainer.appendChild(dot);
            }
        }

        function updateDots() {
            if (!dotsContainer) return;
            const dots = dotsContainer.querySelectorAll('.slider-dot');
            const activeDotIndex = Math.floor(currentIndex / cardsPerView);

            dots.forEach(function(dot, index) {
                if (index === activeDotIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        }

        prevBtn.addEventListener('click', function() {
            const maxIndex = Math.max(0, totalCards - cardsPerView);
            if (isRTL) {
                // In RTL, prev button should move forward (right)
                if (currentIndex < maxIndex) {
                    currentIndex += cardsPerView;
                    if (currentIndex > maxIndex) currentIndex = maxIndex;
                    updateSlider(true);
                }
            } else {
                // In LTR, prev button moves backward (left)
                if (currentIndex > 0) {
                    currentIndex -= cardsPerView;
                    if (currentIndex < 0) currentIndex = 0;
                    updateSlider(true);
                }
            }
        });

        nextBtn.addEventListener('click', function() {
            const maxIndex = Math.max(0, totalCards - cardsPerView);
            if (isRTL) {
                // In RTL, next button should move backward (left)
                if (currentIndex > 0) {
                    currentIndex -= cardsPerView;
                    if (currentIndex < 0) currentIndex = 0;
                    updateSlider(true);
                }
            } else {
                // In LTR, next button moves forward (right)
                if (currentIndex < maxIndex) {
                    currentIndex += cardsPerView;
                    if (currentIndex > maxIndex) currentIndex = maxIndex;
                    updateSlider(true);
                }
            }
        });

        // Sync currentIndex when user manually scrolls
        let scrollTimeout;
        slider.addEventListener('scroll', function() {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function() {
                const newIndex = getCurrentIndexFromScroll();
                if (Math.abs(newIndex - currentIndex) >= cardsPerView) {
                    currentIndex = newIndex;
                    const maxIndex = Math.max(0, totalCards - cardsPerView);
                    currentIndex = Math.min(currentIndex, maxIndex);
                    currentIndex = Math.max(0, currentIndex);
                    
                    if (isRTL) {
                        prevBtn.disabled = currentIndex >= maxIndex;
                        nextBtn.disabled = currentIndex === 0;
                    } else {
                        prevBtn.disabled = currentIndex === 0;
                        nextBtn.disabled = currentIndex >= maxIndex;
                    }
                    updateDots();
                }
            }, 100);
        });

        // Initial render: restore position without animation
        updateCardsPerView(false);
        createDots();

        window.addEventListener('resize', function() {
            // On resize, jump to the correct position without animating
            updateCardsPerView(false);
            createDots();
        });

        let startX = 0;
        let scrollLeft = 0;
        let isDown = false;

        slider.addEventListener('mousedown', function(e) {
            isDown = true;
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
            slider.style.cursor = 'grabbing';
        });

        slider.addEventListener('mouseleave', function() {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mouseup', function() {
            isDown = false;
            slider.style.cursor = 'grab';
        });

        slider.addEventListener('mousemove', function(e) {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            // Slider is LTR, so scroll behavior is consistent
            slider.scrollLeft = scrollLeft - walk;
        });

        let touchStartX = 0;
        let touchEndX = 0;

        slider.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
        });

        slider.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].clientX;
            handleSwipe();
        });

        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > swipeThreshold) {
                // Slider is LTR, so swipe behavior is consistent
                // Swipe left (negative diff) = next, swipe right (positive diff) = prev
                if (diff > 0) {
                    // Swiped right = go to previous
                    prevBtn.click();
                } else {
                    // Swiped left = go to next
                    nextBtn.click();
                }
            }
        }
    });
});

