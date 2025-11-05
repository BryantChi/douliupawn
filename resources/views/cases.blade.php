@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section3">

        @include('layouts_main.hero')

        <section id="cases" class="pg-cases py-lg-5 pb-5">

            <div class="container">
                <div class="row justify-content-center align-items-center g-3 mb-3">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">借款成功案例</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal mb-0">Cases</p>
                        </div>
                    </div>

                    <div class="col-auto">
                        <img src="{{ asset('assets/images/04/04illu.png') }}" class="img-fluid" width="200"
                            alt="">
                    </div>
                    <div class="col-lg-7">
                        <p class="mb-2">
                            在資金需求面前，每一位客戶的狀況都不盡相同，斗六當鋪用心傾聽，量身規劃最合適的借款方案，幫助無數人順利解決資金問題，重新迎向安穩與希望。
                        </p>
                        <p class="h5 text-185a56">合法立案斗六當鋪，您最值得信賴的融資夥伴。</p>
                    </div>

                </div>

                <div class="row g-4 mt-3">
                    <div class="col-12 d-flex justify-content-end">
                        <p class="text-185a56 fw-normal mb-0" style="font-size: 14px;">共有 {{ $casesInfo->total() ?? 0 }} 則成功案例</p>
                    </div>

                    @if ($casesInfo->isEmpty())
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    <div class="col-lg-6">
                        <div class="case-hp-box">
                            <div class="case-hp-header d-flex justify-content-center align-items-center">
                                <img src="{{ asset('assets/images/00-hp/case_tick.png') }}" class="img-fluid me-1"
                                    width="28" alt="">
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
                    </div>
                    @endif


                    @foreach ($casesInfo ?? [] as $case)
                    <div class="col-lg-6">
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
                    </div>
                    @endforeach

                </div>


            </div>

        </section>



    </div>
@endsection
