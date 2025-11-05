@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section">

        @include('layouts_main.hero')

        <!-- About Section -->
        <section id="about" class="py-md-5 pt-0 pb-5">
            <div class="container mb-3">
                <div class="row justify-content-center">
                    <div class="col-lg-6">
                        <h2 class="text-185a56 fw-bolder line-height-high line-height-high h4 mb-4" data-aos="fade-up" data-aos-duration="800">
                            雲林斗六當鋪 黃金汽機車皆可典當<br>
                            專業估價・合法安心・<span class="text-fd742c h2">10</span><span class="text-fd742c">分鐘立即放款</span>
                        </h2>

                        <p data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                            政府立案合法經營，保障借貸雙方權益；流程簡單快速，當日即可放款，幫助您解決燃眉之急；以專業團隊公正估價，讓您的典當物件價值獲得合理保障。<br>
                            在地深耕，用心服務，雲林斗六當鋪是您靈活調度資金的最佳選擇。
                        </p>
                    </div>
                    <div class="col-lg-6 d-flex flex-lg-row2 flex-column2 justify-content-center align-items-center">
                        <div class="ab-slogan d-flex justify-content-center align-items-center" data-aos="fade-up"
                            data-aos-duration="800">
                            <h3 class="h1 fw-bold">合法<br>立案</h3>
                        </div>
                        <div class="ab-slogan d-flex justify-content-center align-items-center" data-aos="fade-up"
                            data-aos-duration="800" data-aos-delay="200">
                            <h3 class="h1 fw-bold">快速<br>放款</h3>
                        </div>
                        <div class="ab-slogan d-flex justify-content-center align-items-center" data-aos="fade-up"
                            data-aos-duration="800" data-aos-delay="400">
                            <h3 class="h1 fw-bold">專業<br>估價</h3>
                        </div>
                    </div>

                    <div class="col-12 my-4" data-aos="fade-up" data-aos-duration="800">
                        <div class="w-fit mx-auto">
                            <a href="{{ route('process') }}">
                                <div class="d-flex justify-content-around align-items-center w-fit mx-auto bg-fd742c">
                                    <span class="text-white fw-normal py-2 px-3">
                                        快速借款流程
                                    </span>
                                    <span class="text-white py-2 px-3"><i class="bi bi-plus"></i></span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </section>

    </div>

    <x-onillu></x-onillu>

    <x-services></x-services>

    <section id="cases" class="cases py-5">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-5 mb-4">
                    <div class="d-flex align-items-center mb-3" data-aos="fade-up" data-aos-duration="800">
                        <img src="{{ asset('assets/images/00-hp/case_coin.png') }}" class="img-fluid me-1" width="50"
                            alt="">
                        <div class="section-title text-start">
                            <h2 class="h4 fw-bold text-fffae4 mb-0">借款成功案例</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal mb-0">Cases</p>
                        </div>
                    </div>

                    <p class="text-white">
                        斗六當鋪秉持公正、透明、貼心的服務精神，為不同情況的客戶量身打造解決方案。<br>
                        合法立案、利率合理、流程合規，從汽機車借款、薪水預支，到黃金名錶、鑽石精品質借，皆可量身訂製專案，協助您靈活調度資金，掌握商機。
                    </p>

                    <div class="w-fit">
                        <a href="{{ route('cases') }}">
                            <div class="d-flex justify-content-around align-items-center w-fit mx-auto bg-fd742c">
                                <span class="text-white fw-normal py-2 px-3">
                                    更多成功案例
                                </span>
                                <span class="text-white py-2 px-3"><i class="bi bi-plus"></i></span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-lg-7">

                    @if($casesInfo->isEmpty())
                    <div class="case-hp-box">
                        <div class="case-hp-header d-flex justify-content-center align-items-center">
                            <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1" width="28"
                                alt="">
                            <h4 class="text-white fw-bold mb-0">成功借款<span class="h3 fw-bold text-fff13d">20</span>萬</h4>
                        </div>
                        <div class="case-hp-content p-4">
                            <p class="fw-normal">
                                張先生居住在斗六，經營著一家小吃攤。前陣子家中長輩突然需要手術治療，醫療費用急需一筆20萬元的資金。由於時間緊迫，銀行貸款流程又繁瑣，張先生一度焦急萬分。<br>
                                透過朋友介紹，他找到斗六當鋪進行免費線上諮詢。專員在了解需求後，協助以他的汽車作為典當品，快速完成估價與手續。從洽詢到放款，不到一小時就順利撥款20萬，讓張先生能即時支付醫療費用，解決燃眉之急。
                            </p>
                            <h6 class="text-center text-185a56 mb-0">小吃攤 張先生</h6>
                        </div>
                    </div>
                    @endif

                    @foreach ($casesInfo ?? [] as $case)
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
                                <h4 class="text-white fw-bold mb-0">成功借款<span class="h3 fw-bold text-fff13d">{{ $case->case_money }}</span>萬</h4>
                            </div>
                            <div class="case-hp-content p-4">
                                {!! $case->case_content !!}
                                <h6 class="text-center text-185a56 mb-0 mt-2">{{ $case->name }}</h6>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>

    <section id="cta" class="cta py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <h2 class="text-185a56 fw-bolder line-height-high h4 mb-4" data-aos="fade-up" data-aos-duration="800">
                        斗六當鋪 ㅡ 您在雲林值得信賴的融資夥伴
                    </h2>
                    <p>
                        自創立以來，我們積極轉型升級，跳脫傳統當舖形象，打造以客戶為核心、流程透明、環境舒適的銀行式當鋪經營模式；斗六當鋪不斷提升服務品質，結合專業團隊與舒適環境，讓傳統當舖不再只是解決燃眉之急的地方，更是值得信賴的長期資金夥伴。
                    </p>

                    <div class="d-flex flex-lg-row flex-column gap-3 w-fit">
                        <a href="{{ route('about') }}">
                            <div class="d-flex justify-content-around align-items-center bg-185a56 py-2 px-3">
                                <span class="text-white fw-bold py-2 px-3">
                                    公司簡介
                                </span>
                                <span class="py-2 px-3" style="font-size: 25px;">
                                    <i class="bi bi-arrow-right-circle text-white"></i>
                                </span>
                            </div>
                        </a>

                        <a href="{{ route('contact') }}">
                            <div class="d-flex justify-content-around align-items-center bg-fd742c py-2 px-3">
                                <span class="text-white fw-bold py-2 px-3">
                                    聯繫我們
                                </span>
                                <span class="py-2 px-3" style="font-size: 25px;">
                                    <i class="bi bi-arrow-right-circle text-white"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-12 cta-empty-area d-lg-none d-block"></div>
            </div>
        </div>
    </section>
@endsection
