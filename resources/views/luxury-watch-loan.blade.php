@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="car-loan" class="car-loan py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">名錶借款</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Luxury Watch Loan</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('assets/images/02/02pic6.png') }}" class="img-fluid mx-auto" alt="">
                    </div>

                    <div class="col-lg-7">
                        <h3 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                            高價收當，專業估價，透明可靠 <span class="text-fd742c">當日快速放款</span>
                        </h3>
                        <p class="mb-3">
                            勞力士、Omega 等高級名錶快速質借，保證隱私、安全保管，當日放款、價格公道有保障。
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">專業鑑定：</span>由專業鑑定師依品牌、型號、年份、錶況進行公正評估
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">高價收當：</span>依市場行情提供合理且高額度借款
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">快速撥款：</span>資料齊全，最快 15 分鐘內卽可放款
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">合法低利：</span>遵循政府法規，利息透明合理，安全有保障
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">隱私保護：</span>全程保密處理，保障客戶隱私，安心無憂
                        </p>
                    </div>

                </div>

                <div class="row g-4">
                    <div class="col-lg-6 d-flex flex-column">
                        <div class="services-intro d-flex mb-3" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon1.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">借款條件</h5>
                                <p class="mb-0">
                                    年滿18歲、擁有可供典當之名錶者皆可借。
                                </p>
                            </div>
                        </div>

                        <div class="services-intro d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon2.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">借款額度</h5>
                                <p class="mb-0">
                                    依品牌、型號、年份、錶況、市場行情評估，一般可達市價7～8成的借款額度。
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="services-intro d-flex h-100" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon3.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">應備文件</h5>
                                <div class="row px-0 mx-0 g-0">
                                    <div class="col-12">
                                        <p>
                                            1.身份證正本<br>
                                            2.第二證件（健保卡、駕照）<br>
                                            3.名錶本體<br>
                                            4.相關附件（原廠保卡、保證書、盒單等，如有更佳）
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </div>

    <x-onillu></x-onillu>

    <x-services></x-services>

@endsection
