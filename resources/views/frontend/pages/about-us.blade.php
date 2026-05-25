@extends('frontend.layouts.master')

@section('title','About Us')

@section('main-content')
<section class="pageheader-section" style="background-image: url('{{ asset('assets/images/pageheader/bg.jpg') }}');">
		<div class="container">
            <div class="section-wrapper text-center text-uppercase">
                <h2 class="pageheader-title">{{ __('common.about') }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0">
                      <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('common.home') }} <span class="ficon"> /  </span> </a></li>
                      <li class="breadcrumb-item active" aria-current="page">{{ __('common.about') }}</li>
                    </ol>
                </nav>
            </div>
		</div>
	</section>
<section class="tf-about-ss"> 
                <div class="icon">
                    <svg width="254" height="426" viewBox="0 0 254 426" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g filter="url(#filter0_f_2258_552)">
                        <path d="M162.226 50.3816L109.596 154.133L220.194 117.978L241.73 183.858L131.132 220.012L234.883 272.642L203.529 334.452L99.7779 281.822L135.932 392.42L70.0528 413.956L33.8982 303.358L-18.7318 407.109L-80.541 375.755L-27.911 272.004L-138.509 308.158L-160.045 242.279L-49.4471 206.124L-153.198 153.494L-121.844 91.6849L-18.0931 144.315L-54.2477 33.7168L11.632 12.1807L47.7866 122.779L100.417 19.0276L162.226 50.3816Z" fill="url(#paint0_linear_2258_552)"></path>
                        </g>
                        <defs>
                        <filter id="filter0_f_2258_552" x="-172.045" y="0.180664" width="425.775" height="425.775" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"></feBlend>
                        <feGaussianBlur stdDeviation="6" result="effect1_foregroundBlur_2258_552"></feGaussianBlur>
                        </filter>
                        <linearGradient id="paint0_linear_2258_552" x1="-137.521" y1="122.589" x2="219.206" y2="303.547" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="var(--primary-color35)"></stop>
                        <stop offset="1" stop-color="var(--primary-color35)" stop-opacity="0"></stop>
                        </linearGradient>
                        </defs>
                    </svg>
                </div>             
                    
                <div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="title-ss text-center mb-5 wow fadeInUp">
                <h2>{{ __('common.about_us_title') }}</h2>
            </div>
        </div>

        <div class="col-md-6 col-sm-6">
            <div class="tf-step style2 box wow fadeInUp">
                <div class="step-title">
                    <div class="sub-number">01</div>
                    <h3>{{ __('common.about_step_01_title') }}</h3>
                </div>
                <p>{{ __('common.about_step_01_description') }}</p>
            </div>
        </div>

        <div class="col-md-6 col-sm-6">
            <div class="tf-step style2 box wow fadeInUp">
                <div class="step-title">
                    <div class="sub-number">02</div>
                    <h3>{{ __('common.about_step_02_title') }}</h3>
                </div>
                <p>{{ __('common.about_step_02_description') }}</p>
            </div>
        </div>

        <div class="col-md-6 col-sm-6">
            <div class="tf-step style2 box wow fadeInUp">
                <div class="step-title">
                    <div class="sub-number">03</div>
                    <h3>{{ __('common.about_step_03_title') }}</h3>
                </div>
                <p>{{ __('common.about_step_03_description') }}</p>
            </div>
        </div>

        <div class="col-md-6 col-sm-6">
            <div class="tf-step style2 box wow fadeInUp">
                <div class="step-title">
                    <div class="sub-number">04</div>
                    <h3>{{ __('common.about_step_04_title') }}</h3>
                </div>
                <p>{{ __('common.about_step_04_description') }}</p>
            </div>
        </div>
    </div>
</div>
   
            </section>


     
@endsection
