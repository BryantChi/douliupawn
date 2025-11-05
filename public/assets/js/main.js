/**
 * Minimalist Website Template JavaScript
 * 簡約風格網站模板 JavaScript
 * jQuery + Bootstrap 5 + Fancybox + AOS (Simplified)
 * Author: 紀孟勳 (Bryantchi.work@gmail.com)
 */

(function($) {
    'use strict';

    // ====== DOCUMENT READY / 文件就緒 ======
    $(document).ready(function() {

        // Initialize minimal components / 初始化簡約組件
        initializeNavigation();
        initializeScrollEffects();
        initializeAnimations();
        initializeFancybox();
        initializeBackToTop();
        initializeGentleInteractions();

        console.log('✨ 簡約模板初始化完成 / Minimalist template initialized');
    });

    // ====== WINDOW LOAD / 窗口載入 ======
    $(window).on('load', function() {
        // Hide loading screen if exists / 隱藏載入畫面
        $('.loading-screen').fadeOut();

        // Refresh AOS / 刷新 AOS
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }

        // Initialize lazy loading / 初始化延遲載入
        initializeLazyLoading();
    });

    // ====== NAVIGATION FUNCTIONALITY / 導航功能 ======
    function initializeNavigation() {
        const navbar = $('.navbar');
        const desktopNavLinks = $('.navbar-collapse .nav-link'); // Only desktop nav links
        // Mobile nav links don't need event handlers - Bootstrap handles them via data-bs-dismiss

        // Navbar scroll effect / 導航列滾動效果
        $(window).scroll(function() {
            if ($(this).scrollTop() > 50) {
                navbar.addClass('scrolled');
            } else {
                navbar.removeClass('scrolled');
            }
        });

        // Enhanced navigation for desktop only / 僅桌面版導航增強
        desktopNavLinks.on('click', function(e) {
            const href = $(this).attr('href');

            // Check if link is for current page anchor or external page
            // 檢查連結是否為當前頁面錨點或外部頁面
            if (href && href.indexOf('#') === 0 && href.length > 1) {
                // Same page anchor link - smooth scroll / 同頁面錨點 - 平滑滾動
                e.preventDefault();
                const targetElement = $(href);

                if (targetElement.length) {
                    const offsetTop = targetElement.offset().top - 80; // Account for fixed navbar

                    $('html, body').animate({
                        scrollTop: offsetTop
                    }, 800, 'swing');

                    // Update active nav link / 更新活動導航連結
                    updateActiveNavLink(href);
                }
            } else if (href && href.indexOf('.html#') > -1) {
                // Cross-page anchor link (e.g., about.html#section)
                // 跨頁面錨點連結
                e.preventDefault();

                // Store target anchor in sessionStorage for the next page
                // 將目標錨點儲存到 sessionStorage 供下一頁使用
                const parts = href.split('#');
                sessionStorage.setItem('scrollToSection', '#' + parts[1]);

                // Navigate to the page
                // 導航到目標頁面
                window.location.href = href;
            }
            // For regular page links, let default behavior happen
        });

        // Mobile menu links - use event delegation with capture phase for higher priority
        // 手機選單連結 - 使用事件委派和捕獲階段以獲得更高優先級
        const offcanvasBody = document.querySelector('.offcanvas-body');
        if (offcanvasBody) {
            offcanvasBody.addEventListener('click', function(e) {
                const link = e.target.closest('.nav-link');
                if (!link) return;

                const href = link.getAttribute('href');
                console.log('Mobile menu link clicked:', href);

                // Only handle anchor links on the same page
                // 僅處理同頁面的錨點連結
                if (href && href.indexOf('#') === 0 && href.length > 1) {
                    e.preventDefault();
                    e.stopPropagation();

                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        // Close the offcanvas menu first
                        // 先關閉側邊選單
                        const offcanvasElement = document.getElementById('offcanvasNavbar');
                        const bsOffcanvas = bootstrap.Offcanvas.getInstance(offcanvasElement);
                        if (bsOffcanvas) {
                            bsOffcanvas.hide();
                        }

                        // Then scroll to the target
                        // 然後滾動到目標位置
                        setTimeout(function() {
                            const offsetTop = targetElement.offsetTop - 80;
                            window.scrollTo({
                                top: offsetTop,
                                behavior: 'smooth'
                            });
                        }, 300); // Wait for menu to close
                    }
                } else {
                    // For regular page links, just log and let it navigate
                    // 對於普通頁面連結，僅記錄並讓其導航
                    console.log('Navigating to:', href);
                    window.location.href = href;
                    // Let the default behavior happen - link will navigate
                    // Bootstrap's data-bs-dismiss will close the menu
                }
            }, true); // Use capture phase for higher priority
        }

        // Handle scroll to section after page load (for cross-page navigation)
        // 頁面載入後處理滾動到指定區塊(用於跨頁面導航)
        const scrollToSection = sessionStorage.getItem('scrollToSection');
        if (scrollToSection) {
            sessionStorage.removeItem('scrollToSection');

            // Wait for page to fully load before scrolling
            // 等待頁面完全載入後再滾動
            $(window).on('load', function() {
                setTimeout(function() {
                    const targetElement = $(scrollToSection);
                    if (targetElement.length) {
                        const offsetTop = targetElement.offset().top - 80;
                        $('html, body').animate({
                            scrollTop: offsetTop
                        }, 800, 'swing');
                        updateActiveNavLink(scrollToSection);
                    }
                }, 100);
            });
        }

        // Set active nav link based on current page / 根據當前頁面設置活動導航連結
        setActiveNavByPage();

        // Update active navigation on scroll (for same-page sections)
        // 滾動時更新活動導航(用於同頁面區塊)
        $(window).scroll(function() {
            updateActiveNavOnScroll();
        });
    }

    // Set active nav link based on current page URL / 根據當前頁面URL設置活動導航
    function setActiveNavByPage() {
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        const currentHash = window.location.hash;

        $('.nav-link').removeClass('active');

        // First try to match page + hash / 首先嘗試匹配頁面+錨點
        if (currentHash) {
            const fullPath = currentPage + currentHash;
            let matched = false;

            $('.nav-link').each(function() {
                const href = $(this).attr('href');
                if (href === fullPath || href === currentHash) {
                    // $(this).addClass('active');
                    matched = true;
                    return false; // break loop
                }
            });

            if (matched) return;
        }

        // Then try to match just the page / 然後嘗試僅匹配頁面
        $('.nav-link').each(function() {
            const href = $(this).attr('href');
            const hrefPage = href.split('#')[0];

            // Match current page
            if (hrefPage === currentPage ||
                (hrefPage === 'index.html' && (currentPage === '' || currentPage === '/' || currentPage === 'index.html')) ||
                (hrefPage === '' && currentPage === 'index.html')) {
                // $(this).addClass('active');
                return false; // break loop
            }
        });
    }

    // Update active navigation link / 更新活動導航連結
    function updateActiveNavLink(targetId) {
        $('.nav-link').removeClass('active');
        // $(`.nav-link[href="${targetId}"]`).addClass('active');
    }

    // Update active navigation based on scroll position / 基於滾動位置更新活動導航
    function updateActiveNavOnScroll() {
        // Only update on scroll if we're on a page with sections
        // 僅在具有區塊的頁面上滾動時更新
        const sections = $('section[id]');

        if (sections.length === 0) {
            return; // No sections on this page
        }

        const scrollPos = $(window).scrollTop() + 100;
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';

        sections.each(function() {
            const sectionTop = $(this).offset().top;
            const sectionBottom = sectionTop + $(this).outerHeight();
            const sectionId = $(this).attr('id');

            if (scrollPos >= sectionTop && scrollPos < sectionBottom) {
                $('.nav-link').removeClass('active');

                // Try to match with full page path first (e.g., about.html#section)
                // 首先嘗試匹配完整頁面路徑
                let matched = false;
                $(`.nav-link[href="${currentPage}#${sectionId}"]`).each(function() {
                    $(this).addClass('active');
                    matched = true;
                });

                // If no match, try anchor-only links (e.g., #section)
                // 如果沒有匹配,嘗試僅錨點連結
                if (!matched) {
                    $(`.nav-link[href="#${sectionId}"]`).addClass('active');
                }
            }
        });
    }

    // ====== SCROLL EFFECTS / 滾動效果 ======
    function initializeScrollEffects() {

        // Fade in elements on scroll / 滾動時淡入元素
        $(window).scroll(function() {
            $('.fade-in-scroll').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('visible');
                }
            });
        });
    }

    // ====== ANIMATIONS / 動畫 ======
    function initializeAnimations() {
        // Initialize AOS (Animate On Scroll) / 初始化 AOS 滾動動畫
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 1000,
                easing: 'ease-in-out',
                once: true,
                mirror: false,
                offset: 100,
                delay: 0,
                anchorPlacement: 'top-bottom'
            });
        }

    }

    // Typing animation function / 打字機動畫功能
    function initializeTypingAnimation() {
        const typingElements = $('.typing-animation');

        typingElements.each(function() {
            const $element = $(this);
            const text = $element.data('text') || $element.text();
            const speed = $element.data('speed') || 100;

            $element.text('');

            let i = 0;
            const typeWriter = function() {
                if (i < text.length) {
                    $element.text($element.text() + text.charAt(i));
                    i++;
                    setTimeout(typeWriter, speed);
                }
            };

            // Start typing animation when element is in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        typeWriter();
                        observer.unobserve(entry.target);
                    }
                });
            });

            observer.observe($element[0]);
        });
    }

    // ====== GENTLE INTERACTIONS / 溫和互動 ======
    function initializeGentleInteractions() {
        // Add breathing effect to icons / 為圖標添加呼吸效果
        $('.feature-icon, .service-icon, .contact-icon').addClass('breathing');

        // Smooth hover effects for cards / 卡片平滑懸停效果
        $('.feature-card, .service-card').on('mouseenter', function() {
            $(this).addClass('fade-in');
        }).on('mouseleave', function() {
            $(this).removeClass('fade-in');
        });

        // Gentle scroll indicator / 溫和的滾動指示器
        if ($('.hero-section').length) {
            setTimeout(function() {
                const scrollHint = $('<div class="scroll-hint text-center" style="position: absolute; bottom: 2rem; left: 50%; transform: translateX(-50%); color: var(--text-secondary); font-size: 0.9rem;">向下滾動探索更多 <i class="bi bi-arrow-down ms-1"></i></div>');
                $('.hero-section').append(scrollHint);

                // Auto hide scroll hint after user scrolls
                $(window).scroll(function() {
                    if ($(this).scrollTop() > 100) {
                        scrollHint.fadeOut();
                    }
                });
            }, 2000);
        }

        // Parallax effect for decorative elements / 裝飾元素視差效果
        $(window).scroll(function() {
            const scrolled = $(this).scrollTop();
            const parallax = $('.hero-decoration');
            const speed = scrolled * 0.3;

            if (parallax.length) {
                parallax.css('transform', `translateY(${speed}px) rotate(${scrolled * 0.1}deg)`);
            }
        });
    }

    // ====== FANCYBOX INITIALIZATION / Fancybox 初始化 ======
    function initializeFancybox() {
        if (typeof Fancybox !== 'undefined') {
            // Portfolio gallery / 作品集畫廊
            Fancybox.bind("[data-fancybox='portfolio']", {
                infinite: true,
                keyboard: true,
                wheel: false,
                hideScrollbar: false,
                Thumbs: {
                    autoStart: true,
                },
                Toolbar: {
                    display: {
                        left: ["infobar"],
                        middle: [
                            "zoomIn",
                            "zoomOut",
                            "toggle1to1",
                            "rotateCCW",
                            "rotateCW",
                            "flipX",
                            "flipY",
                        ],
                        right: ["slideshow", "thumbs", "close"],
                    },
                },
                Images: {
                    zoom: true,
                },
                // Custom captions / 自訂說明文字
                caption: function(fancybox, carousel, slide) {
                    const caption = slide.triggerEl?.getAttribute('data-caption');
                    return caption ? `<div class="fancybox-caption">${caption}</div>` : '';
                }
            });

            // Video gallery (if exists) / 影片畫廊
            Fancybox.bind("[data-fancybox='video']", {
                infinite: true,
                keyboard: true,
                VideoAutoplay: true,
            });
        }
    }

    // ====== BACK TO TOP BUTTON / 返回頂部按鈕 ======
    function initializeBackToTop() {
        const backToTop = $('#backToTop');

        // Show/hide back to top button / 顯示/隱藏返回頂部按鈕
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                backToTop.addClass('show');
            } else {
                backToTop.removeClass('show');
            }
        });

        // Click event for back to top / 返回頂部點擊事件
        backToTop.on('click', function(e) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: 0
            }, 800, 'swing');
        });
    }

    // ====== FORM VALIDATION / 表單驗證 ======
    function initializeFormValidation() {
        // Bootstrap form validation / Bootstrap 表單驗證
        const forms = $('.needs-validation');

        forms.each(function() {
            const form = $(this)[0];

            $(form).on('submit', function(e) {
                if (form.checkValidity() === false) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                form.classList.add('was-validated');
            });
        });

        // Custom contact form handling / 自訂聯絡表單處理
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = $(this).find('[type="submit"]');
            const originalText = submitBtn.text();

            // Show loading state / 顯示載入狀態
            submitBtn.prop('disabled', true).text('傳送中... / Sending...');

            // Simulate form submission / 模擬表單提交
            setTimeout(function() {
                // Show success message / 顯示成功訊息
                showNotification('訊息已成功傳送！/ Message sent successfully!', 'success');

                // Reset form / 重置表單
                $('#contactForm')[0].reset();
                $('#contactForm').removeClass('was-validated');

                // Reset button / 重置按鈕
                submitBtn.prop('disabled', false).text(originalText);
            }, 2000);
        });
    }

    // Show notification / 顯示通知
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="notification notification-${type} position-fixed" style="top: 20px; right: 20px; z-index: 9999;">
                <div class="alert alert-${type === 'success' ? 'success' : 'info'} alert-dismissible fade show shadow-lg">
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        `);

        $('body').append(notification);

        // Auto hide after 5 seconds / 5秒後自動隱藏
        setTimeout(function() {
            notification.fadeOut(function() {
                notification.remove();
            });
        }, 5000);
    }

    // ====== PERFORMANCE OPTIMIZATIONS / 效能優化 ======
    function initializePerformanceOptimizations() {
        // Debounce scroll events / 節流滾動事件
        let scrollTimeout;
        $(window).on('scroll', function() {
            if (scrollTimeout) {
                clearTimeout(scrollTimeout);
            }
            scrollTimeout = setTimeout(function() {
                // Trigger custom scroll event / 觸發自訂滾動事件
                $(window).trigger('scroll.debounced');
            }, 16); // ~60fps
        });

        // Lazy load images / 延遲載入圖片
        if ('IntersectionObserver' in window) {
            initializeLazyLoading();
        } else {
            // Fallback for older browsers / 舊瀏覽器備案
            $('.lazy-load').each(function() {
                const $img = $(this);
                const src = $img.data('src');
                if (src) {
                    $img.attr('src', src).removeClass('lazy-load');
                }
            });
        }

        // Preload critical resources / 預載入關鍵資源
        preloadCriticalResources();
    }

    // Initialize lazy loading / 初始化延遲載入
    function initializeLazyLoading() {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    const src = img.getAttribute('data-src');

                    if (src) {
                        img.setAttribute('src', src);
                        img.classList.remove('lazy-load');
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('.lazy-load').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Preload critical resources / 預載入關鍵資源
    function preloadCriticalResources() {
        const criticalImages = [
            './assets/images/hero-image.jpg',
            './assets/images/logo.png'
        ];

        criticalImages.forEach(src => {
            const link = document.createElement('link');
            link.rel = 'preload';
            link.as = 'image';
            link.href = src;
            document.head.appendChild(link);
        });
    }

    // ====== ACCESSIBILITY ENHANCEMENTS / 無障礙功能增強 ======

    // Skip to main content / 跳到主要內容
    // $('<a>', {
    //     href: '#main-content',
    //     class: 'skip-link sr-only sr-only-focusable',
    //     text: 'Skip to main content / 跳到主要內容'
    // }).prependTo('body');

    // Enhanced keyboard navigation / 增強鍵盤導航
    $(document).keydown(function(e) {
        // ESC key to close modals/offcanvas / ESC 鍵關閉模態框/側邊欄
        if (e.key === 'Escape') {
            $('.modal.show').modal('hide');
            $('.offcanvas.show').offcanvas('hide');
        }
    });

    // Focus management for modals / 模態框焦點管理
    $('.modal').on('shown.bs.modal', function() {
        $(this).find('[autofocus], .btn-primary').first().focus();
    });

    // ====== UTILITY FUNCTIONS / 工具函數 ======

    // Throttle function / 節流函數
    function throttle(func, limit) {
        let lastFunc;
        let lastRan;
        return function() {
            const context = this;
            const args = arguments;
            if (!lastRan) {
                func.apply(context, args);
                lastRan = Date.now();
            } else {
                clearTimeout(lastFunc);
                lastFunc = setTimeout(function() {
                    if ((Date.now() - lastRan) >= limit) {
                        func.apply(context, args);
                        lastRan = Date.now();
                    }
                }, limit - (Date.now() - lastRan));
            }
        };
    }

    // Debounce function / 防抖函數
    function debounce(func, wait, immediate) {
        let timeout;
        return function() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    }

    // Check if element is in viewport / 檢查元素是否在視窗內
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }

    // ====== ERROR HANDLING / 錯誤處理 ======
    window.addEventListener('error', function(e) {
        console.error('JavaScript Error:', e.error);
        // You can add error tracking here / 您可以在此添加錯誤追蹤
    });

    // ====== BROWSER COMPATIBILITY / 瀏覽器相容性 ======

    // Check for modern browser features / 檢查現代瀏覽器功能
    const isModernBrowser = 'IntersectionObserver' in window &&
                           'requestAnimationFrame' in window &&
                           'Promise' in window;

    if (!isModernBrowser) {
        console.warn('Some features may not work in older browsers / 某些功能在舊版瀏覽器中可能無法正常運作');

        // Load polyfills if needed / 如需要則載入 polyfill
        loadPolyfills();
    }

    function loadPolyfills() {
        // Add polyfills for older browsers / 為舊版瀏覽器添加 polyfill
        if (!window.IntersectionObserver) {
            // Fallback to immediate loading / 備案：立即載入
            $('.lazy-load').each(function() {
                const src = $(this).data('src');
                if (src) {
                    $(this).attr('src', src);
                }
            });
        }
    }

    // ====== DEVELOPMENT HELPERS / 開發輔助 ======

    // Development mode detection / 開發模式檢測
    const isDevelopment = location.hostname === 'localhost' ||
                         location.hostname === '127.0.0.1' ||
                         location.protocol === 'file:';

    if (isDevelopment) {
        console.log('🚀 Development mode detected / 檢測到開發模式');

        // Add development helpers / 添加開發輔助工具
        window.templateHelpers = {
            showAllSections: function() {
                $('section').css('border', '2px solid red');
            },
            hideAllAnimations: function() {
                $('*').css('animation', 'none !important');
            },
            testNotification: function() {
                showNotification('Test notification / 測試通知', 'success');
            }
        };
    }

    // ====== EXPORT FUNCTIONS / 導出函數 ======

    // Make some functions available globally / 使某些函數全局可用
    window.templateFunctions = {
        showNotification: showNotification,
        updateActiveNavLink: updateActiveNavLink,
        isInViewport: isInViewport
    };

})(jQuery);

// ====== VANILLA JAVASCRIPT (No jQuery) / 純 JavaScript ======

// Service Worker registration for PWA / PWA 的 Service Worker 註冊
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('./sw.js')
            .then(function(registration) {
                console.log('SW registered: ', registration);
            })
            .catch(function(registrationError) {
                console.log('SW registration failed: ', registrationError);
            });
    });
}

// Web Share API / Web 分享 API
if (navigator.share) {
    const shareBtn = document.querySelector('.share-btn');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            try {
                await navigator.share({
                    title: document.title,
                    text: document.querySelector('meta[name="description"]')?.content,
                    url: window.location.href
                });
            } catch (err) {
                console.log('Error sharing:', err);
            }
        });
    }
}

// Performance monitoring / 性能監控
window.addEventListener('load', () => {
    if (window.performance) {
        const perfData = window.performance.timing;
        const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
        console.log(`⚡ Page load time: ${pageLoadTime}ms / 頁面載入時間: ${pageLoadTime}毫秒`);
    }
});

// Console welcome message / 控制台歡迎訊息
console.log(`
%c ☕ 簡約設計模板 / Minimalist Template
%c 日系歐系風格 · 奶茶色系設計 · Bootstrap 5 + Fancybox
%c Author: 紀孟勳 (Bryantchi.work@gmail.com)
%c ═══════════════════════════════════════
`,
'color: #a67c52; font-size: 16px; font-weight: 300;',
'color: #c4a484; font-size: 12px; font-weight: 300;',
'color: #d4c4b0; font-size: 10px;',
'color: #8b7355; font-size: 10px;'
);
