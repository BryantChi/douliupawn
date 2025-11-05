@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="car-loan" class="car-loan py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">黃金借款</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Gold Loan</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('assets/images/02/02pic3.png') }}" class="img-fluid mx-auto" alt="">
                    </div>

                    <div class="col-lg-7">
                        <h3 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                            專業鑑定，高價收當，利率合理 <span class="text-fd742c">讓您的資產價值獲得最大保障</span>
                        </h3>
                        <p class="mb-3">
                            黃金飾品、金條皆可質借，現場專業鑑價，高額放款、低利率計息，快速孌現安心又保值。
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">公正估價：</span>專業鑑定師現場評估黃金重量與純度，價 透明無疑慮
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">高價收當：</span>依市場行情提供合理高額放款，資金運用更靈活
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">快速放款：</span>資料齊全即可當日撥款，緊急資金需求即刻解決
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">合法低利：</span>避循政府規範，利率合理透明，保障客戶權益
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">安全保密：</span>全程保密處理，安心典當，資金周轉無壓力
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
                                    年滿18歲、有可供典當的黃金飾品、金條之國民。<br>
                                    免聯徵、免收入證明，沒工作也可申辦。
                                </p>
                            </div>
                        </div>

                        <div class="services-intro d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon2.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">借款額度</h5>
                                <p class="mb-0">
                                    依黃金重量、純度及市價估價，提供合理貸款額度；可依需求調整額度，最高可達黃金市場價位的80%左右。
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="services-intro d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon3.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">應備文件</h5>
                                <div class="row px-0 mx-0 g-0">
                                    <div class="col-12">
                                        <p>
                                            1.身份證正本<br>
                                            2.第二證件（健保卡、駕照）<br>
                                            3.黃金相關證明文件（購買收據或鑑定證書，如有）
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
