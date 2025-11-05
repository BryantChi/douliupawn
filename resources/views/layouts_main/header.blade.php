<!-- Minimalist Navigation -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">
            <img src="{{ asset('assets/images/00-hp/logo.svg') }}" class="img-fluid logo" alt="">
        </a>

        <!-- Mobile menu button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Desktop menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <!-- <li class="nav-item">
                        <a class="nav-link active" href="#home">首頁</a>
                    </li> -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}">
                        <div class="d-flex align-items-start">
                            <img src="{{ asset('assets/images/00-hp/menu_icon1.png') }}" class="img-fluid" width="24"
                                height="24" alt="">
                            <div class="d-flex flex-column">
                                <span class="mb-0 fw-bolder"> 公司簡介</span>
                                <span class="mb-0 text-uppercase fw-bolder text-fd742c text-small">About</span>
                            </div>

                        </div>
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#services">
                        <div class="d-flex align-items-start">
                            <img src="{{ asset('assets/images/00-hp/menu_icon2.png') }}" class="img-fluid" width="24"
                                height="24" alt="">
                            <div class="d-flex flex-column">
                                <span class="mb-0 fw-bolder"> 借款專案</span>
                                <span class="mb-0 text-uppercase fw-bolder text-fd742c text-small">Services</span>
                            </div>
                        </div>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('motorcycle-loan') }}">機車借款</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('car-loan') }}">汽車借款</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('gold-loan') }}">黃金借款</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('diamond-loan') }}">鑽石借款</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('salary-advance') }}">薪水預支方案</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="{{ route('luxury-watch-loan') }}">名錶借款</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('process') }}">
                        <div class="d-flex align-items-start">
                            <img src="{{ asset('assets/images/00-hp/menu_icon3.png') }}" class="img-fluid" width="24"
                                height="24" alt="">
                            <div class="d-flex flex-column">
                                <span class="mb-0 fw-bolder"> 借款流程</span>
                                <span class="mb-0 text-uppercase fw-bolder text-fd742c text-small">Process</span>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cases') }}">
                        <div class="d-flex align-items-start">
                            <img src="{{ asset('assets/images/00-hp/menu_icon4.png') }}" class="img-fluid" width="24"
                                height="24" alt="">
                            <div class="d-flex flex-column">
                                <span class="mb-0 fw-bolder"> 成功案例</span>
                                <span class="mb-0 text-uppercase fw-bolder text-fd742c text-small">Cases</span>
                            </div>
                        </div>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contact') }}">
                        <div class="d-flex align-items-start">
                            <img src="{{ asset('assets/images/00-hp/menu_icon5.png') }}" class="img-fluid" width="24"
                                height="24" alt="">
                            <div class="d-flex flex-column">
                                <span class="mb-0 fw-bolder"> 聯繫我們</span>
                                <span class="mb-0 text-uppercase fw-bolder text-fd742c text-small">Contact</span>
                            </div>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <!-- <h5 class="offcanvas-title" id="offcanvasNavbarLabel">
                Simple • 簡約
            </h5> -->
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('about') }}" data-bs-dismiss="offcanvas">公司簡介</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('motorcycle-loan') }}" data-bs-dismiss="offcanvas">機車借款</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('car-loan') }}" data-bs-dismiss="offcanvas">汽車借款</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('gold-loan') }}" data-bs-dismiss="offcanvas">黃金借款</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('diamond-loan') }}" data-bs-dismiss="offcanvas">鑽石借款</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('salary-advance') }}" data-bs-dismiss="offcanvas">薪水預支方案</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('luxury-watch-loan') }}" data-bs-dismiss="offcanvas">名錶借款</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('process') }}" data-bs-dismiss="offcanvas">借款流程</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('cases') }}" data-bs-dismiss="offcanvas">成功案例</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('contact') }}" data-bs-dismiss="offcanvas">聯繫我們</a>
            </li>
        </ul>
    </div>
</div>
