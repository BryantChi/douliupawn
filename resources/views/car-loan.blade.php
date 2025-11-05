@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="car-loan" class="car-loan py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">汽車借款</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Car Loan</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('assets/images/02/02pic2.png') }}" class="img-fluid mx-auto" alt="">
                    </div>

                    <div class="col-lg-7">
                        <h3 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                            車齡不限，公正估價，還款彈性 <span class="text-fd742c">適合需要較大筆資金客戶</span>
                        </h3>
                        <p class="mb-3">
                            汽車可貸可用，保留使用權，免留車、審核迅速，適合需大額週轉者，一車在手、資金不愁！
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">不限車種：</span>自用車、公司車、分期車、租賃車皆可申辦
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">額度高：</span>依車輛殘值與需求，提供彈性額度
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">免留車：</span>可保留日常使用權，生活不受影響
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">合法低利：</span>依政府規範辦理，保障客戶權盛
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">安全保密：</span>全程隱私保護，不影響個人信用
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
                                    年滿18歲、名下有機車之國民。<br>
                                    免收入證明，沒工作、學生、八大行業皆可辦理。
                                </p>
                            </div>
                        </div>

                        <div class="services-intro d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon2.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">借款額度</h5>
                                <p class="mb-0">
                                    依據機車殘值、車主條件及所需金額，評估最合適的貸款額度，並可搭配其他有價資產或擔保人協助增貸，滿足更多資金需求。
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
                                    <div class="col-lg-6">
                                        <p>
                                            <span class="text-fd742c">分期車</span><br>
                                            1.身份證正本<br>
                                            2.汽車行照正本<br>
                                            3.最近一期的繳款證明
                                        </p>
                                        <p class="mb-0">
                                            <span class="text-fd742c">個人車</span><br>
                                            1.身份證正本<br>
                                            2.行照正本
                                        </p>
                                    </div>
                                    <div class="col-lg-6">
                                        <p class="mb-0">
                                            <span class="text-fd742c">公司車</span><br>
                                            1.營利事業登記證影本<br>
                                            2.負責人身份證正本<br>
                                            3.公司大小章<br>
                                            4.汽車行照正本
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
