@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="motorcycle-loan" class="motorcycle-loan py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">機車借款</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Motorcycle Loan</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('assets/images/02/02pic1.png') }}" class="img-fluid mx-auto" alt="">
                    </div>

                    <div class="col-lg-7">
                        <h3 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                            審核快速，當日放款，車齡不限 <span class="text-fd742c">小額周轉最佳選擇</span>
                        </h3>
                        <p class="mb-3">
                            不限車齡與車款，持行照即可申辦，免留車快速撥款，助您靈活掌握資金，不耽誤日常生活。<br>
                            機車、重機、電動車、自用車或公司車，都能輕鬆申辦借款。
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">免留車服務：</span>6萬內免留車，日常使用不受影響
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">分期車也能借：</span>現金車、分期車、租賃車、長租車皆可申辦
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">合法低息：</span>依政府規範，利率透明、合理
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">快速放款：</span>文件齊全，最快15分鐘內撥款
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">安全保密：</span>全程隱私保護，安心無壓力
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
                                            2.行照正本<br>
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
                                            4.行照正本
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
