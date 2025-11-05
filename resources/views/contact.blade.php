@extends('layouts_main.master')

@section('content')
    <div class="section-top bg-top-section3 contact-section-top">

        @include('layouts_main.hero')

        <section id="contact" class="pg-contact py-lg-5 pb-5">

            <div class="container">
                <div class="row justify-content-center align-items-center g-3 mb-3">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up" data-aos-duration="800">
                            <h2 class="h4 fw-bold text-333e3d mb-0">聯繫我們</h2>
                            <p class="text-fd742c fw-normal text-uppercase text-small-normal mb-0">Contact</p>
                        </div>
                    </div>

                    <div class="col-12 position-relative" data-aos="fade-up" data-aos-duration="800">
                        <div class="map">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3653.2298170767817!2d120.52958487533449!3d23.703485778702362!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x346ec81f600f0da5%3A0xa9587f4061a4fca1!2zNjQw6Zuy5p6X57ij5paX5YWt5biC6Zuy5p6X6Lev5LqM5q61MjIx6Jmf!5e0!3m2!1szh-TW!2stw!4v1761937058144!5m2!1szh-TW!2stw"
                                style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>

                </div>

            </div>

        </section>

    </div>


    <div class="contact-info-wrapper position-relative">
        <section class="contact-info">
            <div class="container">
                <div class="row justify-content-center align-items-center g-4">
                    <div class="col-lg-4">
                        <div class="contact-info-item d-flex justify-content-center align-items-center">
                            <img src="{{ asset('assets/images/05/05icon_map.png') }}" class="img-fluid" width="45" alt="">
                            <p class="mb-0">地址：雲林縣斗六市雲林路二段221號</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-item d-flex justify-content-center align-items-center">
                            <img src="{{ asset('assets/images/05/05icon_phone.png') }}" class="img-fluid" width="45" alt="">
                            <p class="mb-0">電話：05-5361100</p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info-item d-flex justify-content-center align-items-center">
                            <img src="{{ asset('assets/images/05/05icon_line.png') }}" class="img-fluid" width="45" alt="">
                            <p class="mb-0">LINE ID:@dl5361100</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <section class="contact-intro pb-5">
        <div class="row justify-content-center align-items-center g-4 mt-3">
            <div class="col-lg-5">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="contact-intro-item">
                        <img src="{{ asset('assets/images/05/05icon01.png') }}" class="img-fluid" width="120"
                            alt="">
                        <p class="text-center text-045351 fw-bold h5 mt-2">誠信經營</p>
                    </div>
                    <div class="contact-intro-item">
                        <img src="{{ asset('assets/images/05/05icon02.png') }}" class="img-fluid" width="120"
                            alt="">
                        <p class="text-center text-045351 fw-bold h5 mt-2">即時審核</p>
                    </div>
                    <div class="contact-intro-item">
                        <img src="{{ asset('assets/images/05/05icon03.png') }}" class="img-fluid" width="120"
                            alt="">
                        <p class="text-center text-045351 fw-bold h5 mt-2">全程保密</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 px-5">
                <h2 class="text-185a56 fw-bolder line-height-high h5 mb-3" data-aos="fade-up" data-aos-duration="800">
                    想更快了解借款額度與條件？<br>
                    立即撥打電話或加入官方 LINE，<span class="text-fd742c">斗六當舖親切專員隨時在線，協助您即刻完成資金調度！</span>
                </h2>
                <p class="mb-0">
                    斗六當鋪隨時準備好成為您最堅實的後盾，無論您是需要短期週轉、創業資金、還是生活上的臨時調度，我們都能提供專屬的解決方案。<br>
                    別再猶豫，現在就行動，讓資金調度變得輕鬆又安心！
                </p>
            </div>

        </div>
    </section>
@endsection
