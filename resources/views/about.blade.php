@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section2">

        @include('layouts_main.hero')

        <section id="about" class="about py-lg-5 pb-5">

            <div class="container">
                <div class="row align-items-center mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">斗六經營理念</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">About</p>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <picture class="py-0 my-0">
                            <source media="(max-width: 767px)" srcset="{{ asset('assets/images/01/01pic_512.png') }}">
                            <img src="{{ asset('assets/images/01/01pic_984.png') }}" class="img-fluid mx-auto" alt="">
                        </picture>
                    </div>

                    <div class="col-lg-7">
                        <p>
                            斗六當鋪為政府合法立案的當鋪業者，秉持「誠信為本、服務至上」的理念，為雲林斗六在地鄉親提供快速、安全、合理的資金周轉服務；不論你有黃金珠寶、汽機車、名錶、精品，或是薪水臨時借支，我們皆提供公正估價與即時放款的專業服務。
                        </p>

                        <h4 class="h5 text-185a56">雲林在地經營，資金周轉零距離</h4>
                        <p class="mb-0">
                            無需遠赴他縣，斗六當鋪就在您身邊。<br>
                            多年來，我們了解雲林斗六產業需求與鄉親習性，從借款諮詢到還款服務，皆提供親切、有效率的處理機制，讓資金運用不再煩惱。
                        </p>
                    </div>

                </div>

                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="about-intro d-flex justify-content-center align-items-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <img src="{{ asset('assets/images/01/01icon1.png') }}" class="img-fluid" alt="">
                            <div class="">
                                <h5 class="text-fd742c fw-bold">合法經營，安心保障</h5>
                                <p class="fw-normal mb-0">
                                    政府立案，嚴格遵循法規，借貸流程公開透明，保障客戶權益。
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-intro d-flex justify-content-center align-items-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                            <img src="{{ asset('assets/images/01/01icon2.png') }}" class="img-fluid" alt="">
                            <div class="">
                                <h5 class="text-fd742c fw-bold">快速放款，彈性便利</h5>
                                <p class="fw-normal mb-0">
                                    審核簡單、即時撥款，無論是急需醫療費用或短期周轉，都能快速解決。
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="about-intro d-flex justify-content-center align-items-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
                            <img src="{{ asset('assets/images/01/01icon3.png') }}" class="img-fluid" alt="">
                            <div class="">
                                <h5 class="text-fd742c fw-bold">專業估價，高價收當</h5>
                                <p class="fw-normal mb-0">
                                    黃金、鑽石、名錶、汽機車皆由專業團隊公正評估，確保物品價值合理。
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>



    </div>

    <!-- illu Section -->
    <section id="illu" class="illu py-md-5 py-2">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-6 py-4 align-self-center illu_content" data-aos="fade-up" data-aos-duration="800">
                    <h2 class="text-185a56 fw-bolder line-height-high h4 mb-4" data-aos="fade-up" data-aos-duration="800">
                        斗六借錢周轉首選│人生每一步，斗六當鋪與您同行
                    </h2>
                    <p class="">
                        斗六當鋪重視每一位客戶的處境與需求，無論您是臨時週轉、資金整合、還是創業初期的資金調度，我們都提供最貼近實際的借款方案，即使手邊資源有限，也能獲得穩健支援；即使有過往信用疑慮，也能爭取公平機會。
                    </p>
                    <p class="mb-0 fw-bold">
                        我們相信，借貸是為了讓生活前進，而不是成為負擔。<br>
                        斗六當鋪，願成為您在人生每個重要時刻的資金後盾，陪您穩健走每一步。
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/01/01illu.png') }}" class="illu_img" alt="">
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section id="ab-cta" class="ab-cta py-5">
        <div class="container my-3">
            <div class="row justify-content-end">
                <div class="col-lg-6">
                    <div class="d-flex">
                        <div class="ab-cta-icon me-2">
                            <img src="{{ asset('assets/images/01/01phone.png') }}" class="img-fluid" width="70" alt="">
                        </div>
                        <div class="ab-cta-content align-self-center">
                            <h3 class="h6 fw-bold text-fd742c mb-0">歡迎來電洽詢，斗六專員很樂意為您服務</h3>
                            <p class="mb-0 text-185a56 h4">05-5361100</p>
                        </div>
                    </div>
                    <div class="ab-cta-content">
                        <p class="h6 fw-bold px-2">穩健支援，安心周轉最佳夥伴―斗六當鋪</p>
                        <div class="row px-0 mx-0 g-1">
                            <div class="col-lg-6 d-flex align-items-center mb-0">
                                <img src="{{ asset('assets/images/01/01tick.png') }}" class="img-fluid me-1" width="20" alt="">
                                <p class="mb-0 fw-bold text-small-normal">公平估價、即時審核、快速撥款</p>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center mb-0">
                                <img src="{{ asset('assets/images/01/01tick.png') }}" class="img-fluid me-1" width="20" alt="">
                                <p class="mb-0 fw-bold text-small-normal">單利計息、透明條件、無隱藏費用</p>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center mb-0">
                                <img src="{{ asset('assets/images/01/01tick.png') }}" class="img-fluid me-1" width="20" alt="">
                                <p class="mb-0 fw-bold text-small-normal">個別客製化還款方案，靈活應對財務壓力</p>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center mb-0">
                                <img src="{{ asset('assets/images/01/01tick.png') }}" class="img-fluid me-1" width="20" alt="">
                                <p class="mb-0 fw-bold text-small-normal">嚴格保密機制，維護客戶隱私與財產安全</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 cta-empty-area d-lg-none d-block"></div>

            </div>
        </div>

    </section>


@endsection
