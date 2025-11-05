@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="car-loan" class="car-loan py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">薪水預支方案</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Salary Advance</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <img src="{{ asset('assets/images/02/02pic5.png') }}" class="img-fluid mx-auto" alt="">
                    </div>

                    <div class="col-lg-7">
                        <h3 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                            手續簡單，審核容易，快速到位 <span class="text-fd742c">適合上班族短期資金需求</span>
                        </h3>
                        <p class="mb-3">
                            為上班族量身打造的現金應急方案，免保人、審核快，提前支領薪資、靈活運用不求人。
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">申辦簡便：</span>只需提供薪資轉帳紀錄或薪資單，即可申請
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">快速放款：</span>審核通過後，最快15分鐘卽可撥款
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">額度彈性：</span>依照薪資狀況評估，提供最合適的借款額度
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">合法低利：</span>依政府規範計息，透明淸楚無隱藏費用
                        </p>
                        <p class="mb-2" style="border-left: 5px solid #fd742c; padding-left: 10px;">
                            <span class="text-fd742c fw-bold">安全保密：</span>個人資料與借款內容全程保密，無須擔心外洩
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
                                    年滿18歲、有穩定收入來源者皆可借。
                                </p>
                            </div>
                        </div>

                        <div class="services-intro d-flex" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/02/02icon2.png') }}" class="img-fluid" alt="">
                            <div class="d-flex flex-column">
                                <h5 class="mb-2">借款額度</h5>
                                <p class="mb-0">
                                    依薪資水準與工作穩定度核定，一般最高可達1-2 個月薪資額度。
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
                                            3.最近三個月薪資單或薪資轉帳存摺封面與內頁紀錄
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
