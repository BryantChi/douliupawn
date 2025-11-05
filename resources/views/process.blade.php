@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section3 progress-section-top">

        @include('layouts_main.hero')

        <section id="process" class="process">

            <div class="container">
                <div class="row align-items-center g-3 mb-4">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">快速借款流程</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal">Process</p>
                        </div>
                        <p class="text-center">資金周轉急用卻不知道從哪開始？在斗六當舖，只需簡單<span
                                class="text-danger text-large">4</span>步驟，透明、合法、快速，讓您從洽詢到放款都能安心無憂。</p>
                    </div>


                    <div class="col-12 process_steps">
                        <div class="process-steps-items1 w-100 d-flex flex-column justify-content-center p-5"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <h3 class="text-185a56"><span class="text-fd742c">Step 01 |</span> 諮詢•準備相關文件</h3>
                            <p class="mb-0">
                                根據您的需求與借款方式，準備相關資料（如身份證、抵押物證明等）。<br>
                                也歡迎透過 LINE 線上諮詢，先拍照傳送資料預估，節省親訪門市的時間！
                            </p>
                            <div class="d-lg-none" style="height: 10rem;"></div>
                        </div>

                    </div>

                    <div class="col-12 process_steps">
                        <div class="process-steps-items2 w-100 d-flex flex-column justify-content-center p-5"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <h3 class="text-185a56"><span class="text-fd742c">Step 02 |</span> 專人審核與估價、利率評估</h3>
                            <p class="mb-0">
                                根專員會針對您提供的抵押品進行評估，並依據市場行情與借款金額審慎核定利率。<br>
                                我們承諾給您合理估價與誠信報價，兼顧公平性與彈性！
                            </p>
                            <div class="d-lg-none" style="height: 10rem;"></div>
                        </div>

                    </div>

                    <div class="col-12 process_steps">
                        <div class="process-steps-items3 w-100 d-flex flex-column justify-content-center p-5"
                            data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            <h3 class="text-185a56"><span class="text-fd742c">Step 03 |</span> 清楚說明利息計算方式與契約內容</h3>
                            <p class="mb-0">
                                核價後將由專人逐條說明利息計算方式、借款規則與還款方式，讓您完全了解、安心簽約。<br>
                                若您不淸楚任何細節，歡迎隨時發問，絕不強迫推銷，給您最有保障的借貸體驗。
                            </p>
                            <div class="d-lg-none" style="height: 10rem;"></div>
                        </div>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <div class="process-steps-wrapper position-relative">
        <div class="process-step-container">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 process_steps">
                        <div class="process-steps-items4 w-100 d-flex flex-column justify-content-center p-5" data-aos="fade-up"
                            data-aos-duration="800" data-aos-delay="200">
                            <h3 class="text-185a56"><span class="text-fd742c">Step 04 |</span> 現場撥款，立卽取得資金</h3>
                            <p class="mb-0">
                                確認借款條件與合約無誤後，現場立卽撥款！<br>
                                整體流程快速有效，讓您在急需週轉時，不需等待，當天現金即刻入袋！
                            </p>
                            <div class="d-lg-none" style="height: 10rem;"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- illu_process Section -->
    <section id="illu_process" class="illu_process">
        <div class="container py-md-5 py-3">
            <div class="row justify-content-center">

                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/03/03illu.png') }}" class="illu_img_process" alt="">
                    </div>
                </div>

                <div class="col-lg-6 py-4 align-self-center illu_content_process" data-aos="fade-up"
                    data-aos-duration="800">
                    <h2 class="text-185a56 fw-bolder line-height-high h4 mb-4" data-aos="fade-up" data-aos-duration="800">
                        <span class="text-fd742c h3">99%高過件率</span>，輕鬆借款不用擔保
                    </h2>
                    <p class="">
                        在斗六當鋪，我們理解您的資金需求，也重視每一位客戶的安全感。<br>
                        提供簡單便捷、多元彈性的借款方案，協助您快速解決資金問題，無論臨時周轉還是生活需求，斗六當鋪都是您值得信賴的好夥伴。
                    </p>

                    <div class="w-fit">
                        <a href="{{ route('cases') }}">
                            <div class="d-flex justify-content-around align-items-center w-fit mx-auto bg-fd742c">
                                <span class="text-white fw-normal py-2 px-3">
                                    觀看成功案例
                                </span>
                                <span class="text-white py-2 px-3"><i class="bi bi-plus"></i></span>
                            </div>
                        </a>
                    </div>
                </div>



            </div>

        </div>
    </section>
@endsection
