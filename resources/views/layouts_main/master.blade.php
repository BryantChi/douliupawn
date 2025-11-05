<!DOCTYPE html>
<html lang="zh-TW">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="{{ $seoInfo->description ?? '' }}" />
    <meta name="keywords" content="{{ $seoInfo->keywords ?? '' }}" />
    <meta property="og:locale" content="zh_TW" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $seoInfo->og_title ?? '' }}" />
    <meta property="og:description" content="{{ $seoInfo->og_discription ?? '' }}" />
    <meta property="og:image" content="{{ asset('assets/images/fimgs/fbimg.jpg') }}" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta property="og:site_name" content="{{ $seoInfo->og_site_name ?? '' }}" />
    <title>{{ $seoInfo->title ?? '' }}</title>
    <meta name="title" content="{{ $seoInfo->title ?? '' }}" />
    <link rel="canonical" href="{{ url()->full() }}" />

    <!-- Favicon -->
    <link href="{{ asset('assets/images/fimgs/favicon.ico') }}" rel="icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Noto+Sans+TC:wght@300;400;500&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <!-- Fancybox CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" rel="stylesheet">
    <!-- AOS Animation CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}?v={{ time() }}">
    <link rel="stylesheet" href="{{asset('assets/css/custom.css')}}?v={{ time() }}">

    <!-- Preload critical resources -->
    <link rel="preload" href="{{asset('assets/css/style.css')}}?v={{ time() }}" as="style">
    <link rel="preload" href="{{asset('assets/css/custom.css')}}?v={{ time() }}" as="style">

    @stack('third_party_stylesheets')
    @stack('page_css')

    {!! $seoInfo->ga_header ?? '' !!}
</head>

<body>
    {!! $seoInfo->ga_body ?? '' !!}

    @include('layouts_main.header')

    <div class="main_section"  id="{{ Request::routeIs('index') ? 'main-section' : 'main'}}">

        @yield('content')

    </div>

    @include('layouts_main.footer')

    <!-- Back to Top Button -->
    <a href="#" class="rounded-circle2 back-to-top" id="backToTop">
        <img src="assets/images/00-hp/top.png" class="img-fluid" style="width: 60px;" alt="">
    </a>

    <div class="d-none d-md-block social-links-btn wow slideInLeft" data-wow-delay="0.6s">
        <a href="https://line.me/R/ti/p/@961rrjuc" target="_blank" class="d-none d-md-block"><img
                src="assets/images/00-hp/left_line.svg" class="img-fluid left-line-img"
                alt=""></a>
        <!-- <a href="" class="d-none d-md-block"><img
                src="{{ asset('assets/images/00-hp/left_mes.png') }}" class="img-fluid left-msg-img"
                alt=""></a> -->
    </div>


    <div class="d-flex d-md-none w-100 position-fixed bottom-0 left-0 social-links-btn-mobile">
        <div class="row justify-content-center align-content-center text-center p-0 m-0 w-100">
            <div class="col-4 s-line-btn align-self-center">
                <a href="https://line.me/R/ti/p/@961rrjuc" target="_blank">
                    <span><i class="bi bi-line"></i></span> 免費諮詢
                </a>
            </div>
            <div class="col-4 s-phone-btn align-self-center">
                <a href="tel:05-5361100" target="_blank">
                    <span><i class="bi bi-telephone-fill"></i></span> 聯絡專人
                </a>
            </div>
            <div class="col-4 s-location-btn align-self-center">
                <a href="https://maps.app.goo.gl/rGt2NVvvwfJ1X4aa7" target="_blank">
                    <span><i class="bi bi-map-fill"></i></span> 地址導航
                </a>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <!-- Fancybox JS -->
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <!-- Custom JS -->
    <script src="{{asset('assets/js/main.js')}}?v={{time()}}"></script>

    <script src="{{asset('assets/js/custom.js')}}?v={{time()}}"></script>

    @stack('third_party_scripts')
    @stack('page_scripts')

    <!-- JSON-LD Structured Data for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Professional Website Template",
        "description": "響應式網站模板 - 專業的Bootstrap 5網站樣板，支援多語言與SEO優化",
        "url": "",
        "logo": "./assets/images/logo.png",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+886-2-1234-5678",
            "contactType": "Customer Service",
            "availableLanguage": ["zh-TW", "en"]
        },
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Taipei",
            "addressCountry": "TW"
        },
        "sameAs": [
            "https://www.facebook.com/",
            "https://www.twitter.com/",
            "https://www.instagram.com/",
            "https://www.linkedin.com/"
        ]
    }
    </script>
</body>

</html>
