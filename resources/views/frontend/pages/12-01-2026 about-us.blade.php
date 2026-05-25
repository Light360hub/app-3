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


<section class="about-section pt-5 pb-5">
		<div class="container">
            <!--<div class="section-header text-center mb-4">
<p class="sub-ttle">{{ __('common.about_subheader') }}</p>
<h2>{{ __('common.about_title') }}</h2>
</div>-->
			<div class="section-wrapper padding-top">
				<div class="row">					
					<div class="col-lg-10 offset-lg-1 col-md-12">
<div class="about-wrapper">
<div class="about-content">
<p class="text-center"> {{ __('common.about_text') }} </p>
<ul class="about-list">
<li class="about-item d-flex">
<div class="about-item-thumb">
 <i class="icofont-support"></i>
</div>
<div class="about-item-content">
<h5>{{ __('common.feature_1_title') }}</h5>
<p>{{ __('common.feature_1_text') }}</p>
</div>
</li>
<li class="about-item d-flex">
<div class="about-item-thumb">
   <i class="icofont-thumbs-up"></i>
</div>
<div class="about-item-content">
<h5>{{ __('common.feature_2_title') }}</h5>
<p>{{ __('common.feature_2_text') }}</p>
</div>
</li>
<li class="about-item d-flex">
<div class="about-item-thumb">
   <i class="icofont-contacts"></i>   
</div>
<div class="about-item-content">
<h5>{{ __('common.feature_3_title') }}</h5>
<p>{{ __('common.feature_3_text') }}</p>
</div>
</li>
</ul>
</div>
</div>
</div>
				</div>
			</div>
		</div>
	</section>
	<!-- ===========About Section Ends Here========== -->

      <!-- Features In start -->
    <section id="features-section" class="pt-5 pb-5">        
            <div class="container wow fadeInUp">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="section-header text-center">
                            <!--<h2 class="title">{{ __('common.features_title') }}</h2>-->
                            <h2 class="title"> {{ __('common.features_title') }} </h2>
                            <p class="">{{ __('common.features_subtitle') }}</p>
                        </div>
                    </div>
                </div>
                <div class="row pm-none">
                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                            
                               <i class="icofont-flash"></i>                           
                            <h5> {{ __('common.feature_instant_bonus_title') }} </h5>
                            <p> {{ __('common.feature_instant_bonus_text') }} </p>
                        </div>            

                    </div>
                  
                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                           
                               <i class="icofont-bolt"></i>                          
                           <h5>{{ __('common.feature_higher_topup_title') }}</h5>
                           <p>{{ __('common.feature_higher_topup_text') }}</p>
                        </div>                      
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                           
                              <i class="icofont-ui-check"></i>                          
                           <h5>{{ __('common.feature_transparent_title') }}</h5>
                            <p> {{ __('common.feature_transparent_text') }} </p>
                        </div>
                          
                    </div>
                     <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                           
                               <i class="icofont-sale-discount"></i>                           
                            <h5>{{ __('common.feature_better_value_title') }}</h5>
                            <p>{{ __('common.feature_better_value_text') }}</p>
                        </div>                    
                    </div>                   
                </div>
            </div>      
    </section>
    <!-- Features In end -->
@endsection
