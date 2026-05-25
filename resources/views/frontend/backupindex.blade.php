@extends('frontend.layouts.master')
@section('main-content')
<main>
             <section class="main-banner">          
                    <div class="container">
                        <div class="row g-0">
                            <div class="col-lg-7 col-12">
                                <div class="banner__content">
                                    <h1>{{ __('common.banner_title_top') }}</h1>
                                    <h2>{{ __('common.banner_title_bottom') }}</h2>
                                    <p>{{ __('common.banner_text') }}</p>
                                    <a href="{{ route('register.form') }}" class="default-button"> {{ __('common.join_us_today') }} <i class="icofont-play-alt-1"></i> </a>
                            </div>
                        </div>                       
                    </div>
                    <div class="banner-thumb">
                            <img src="{{ asset('assets/images/headerh-banner.png') }}" alt="banner-img">
                       </div>
                    <div class="ushape">
                         <img src="{{ asset('assets/images/shape.png') }}" alt="shape-img">
                    </div> 
                    <div class="rocket">
                         <img src="{{ asset('assets/images/rocket-xs.png')}}" alt="rocket-img">     
                      </div>
    </div>                       
                
</section>
   
<section class="categ-section pt-5 pb-5 position-relative">       
<div class="container">
<div class="section-header">
<!--<p>{{ __('common.collection_subheader') }}</p>-->
<h2>{{ __('common.collection_title') }}</h2>
</div>
<div class="section-wrapper">

<div class="row justify-content-center mb-4">
@php
                        $category_lists = Helper::productCategoryList('all')->sortBy('id')->take(10);
                    @endphp
                    @foreach($category_lists as $category)
<div class="col-lg-4 col-sm-4 col-12">
 <div class="effect effect-two">
  <a href="<?=url('product-cat'.'/'.$category->slug)?>" class="categ-wlnk"> 
    <div class="categ-img position-relative overflow-hidden"> 
        <img src="{{ env('WEBSITE_URL') . $category->photo }}" class="img-fluid" alt="{{ __('common.game_category_alt') }}"> 
     </div>   
   <div class="tab-qtext">   
     <h4>{{ $category->title }}</h4>
    <!--<p class="description"> {{ $category->summary }} </p>-->
    <!-- <a href="<?=url('product-cat'.'/'.$category->slug)?>" class="default-button"> 
         {{__('common.view_more')}} 
    </a>-->
   </div>
 </a>    
</div>
</div>
@endforeach
</div>
</div>
</div>
</section>
      <section class="popin-up"><div class="container">  <p style="color:#97F312;">{{ __('common.disclaimer') }} </p>
          </div>
          </section>
    <section class="popin-up pt-5 pb-5">
        
        
        <div class="container">
              <div class="section-header">
                  
                <h2>{{ __('common.points_topup_title') }} </h2>
               </div>           
                <div class="poph-cntnt">      
                  <h4 class="mb-4 mt-4">{{ __('common.points_topup_tagline') }}</h4>
                  <p>{{ __('common.points_topup_intro_1') }}</p>
                  <p>{{ __('common.points_topup_intro_2') }}</p>
            <h4 class="mb-4"> {{ __('common.bonus_tier_title') }} </h4>
              <div class="bonus-wtier">
                <table class="w-100">
                    <tr>
                        <th>{{ __('common.bonus_table_range') }} ({{ Helper::getCurrencySymbol(session('currency'))}}) </th>
                        <th>{{ __('common.bonus_table_multiplier') }} </th>
                        <th>{{ __('common.bonus_table_benefit') }} </th>                        

                  </tr>
                  <tr>
        <td>{{session('currency')=='JPY' ? '¥1 – ¥100,000' : '$1 - $600'}}</td>
                   
                    <td> 1× {{ __('common.label_points') }} </td>
                    <td> {{ __('common.bonus_standard') }} </td>
</tr>  
 <tr>
      <td>{{session('currency')=='JPY' ? '¥100,001 – ¥300,000' : '$601 - $2000'}}</td>              
     
                    <td> 1.5× {{ __('common.label_points') }}  </td>
                    <td> {{ __('common.bonus_50_extra') }}  </td>
</tr>
<tr>
                     <td>{{session('currency')=='JPY' ? '¥300,001 – ¥500,000' : '$2001 - $3200'}}</td>   
    
                    <td> 2× {{ __('common.label_points') }}  </td>
                        <td> {{ __('common.bonus_100_extra') }}  </td>
    </tr> 
<tr>
                    <td>{{session('currency')=='JPY' ? __('common.500,001_and_above') : __('common.3201_and_above')}}   </td>
                    <td> 5× {{ __('common.label_points') }}  </td>
                    <td> {{ __('common.bonus_400_extra') }}  </td>
</tr> 
</table>
   <strong class="d-block pt-4">{{ __('common.bonus_note') }}</strong> 
</div>
<div class="lst-xinfo mt-5 mb-4">
    <h4>{{ __('common.how_it_works_title') }}</h4>
 <ul>   
    <li> <span> 1 </span> {{ __('common.how_step_1') }} </li>
    <li>  <i class="icofont-swoosh-right"></i> </li>
     <li>  <span> 2 </span> {{ __('common.how_step_2') }}</li>
      <li> <i class="icofont-swoosh-right"></i> </li>
       <li> <span> 3 </span> {{ __('common.how_step_3') }}</li>
       <li> <i class="icofont-swoosh-right"></i> </li>
       <li> <span> 4  </span>{{ __('common.how_step_4') }}</li>
</ul>

<div class="point-winfo mt-5 mb-4">
    <div class="text-center mb-4">   
<h4>{{ __('common.start_recharge_title') }}</h4>
<p>{{ __('common.start_recharge_text') }}</p>
<div class="clearfix"></div>
<a href="javascript:void(0)" class="clck-winfo"><strong> {{ __('common.start_recharge_button') }} </strong></a>
    </div>

<form action="{{route('points-add-to-cart')}}" method="POST">
					                  @csrf    
<div class="row justify-content-center m-0">

       <div class="col-xl-1 col-lg-1 col-md-2 col-sm-12 pe-0">
           <p class="curency_xicn mb-0"> {{ Helper::getCurrencySymbol(session('currency'))}} </p>
           </div>

        <div class="col-xl-4 col-lg-4 col-md-5 col-sm-12">
            <label class="form-label">{{ __('common.label_amount') }}</label>
            <input type="hidden" name="quant[1]" value="1" id="quantity">
                               <input type="hidden" name="slug" value="points">
              <input type="number" class="form-control" placeholder="{{ __('common.placeholder_amount', ['currency' => Helper::getCurrencySymbol(session('currency'))]) }}" min="1" name="price" id="price" required>
       </div>
       
<div class="col-xl-4 col-lg-4 col-md-5 col-sm-12 p-0">
      <label class="form-label">{{ __('common.label_points') }}</label>
       
     <input type="number" class="form-control pnter-text" placeholder="{{ __('common.placeholder_points') }}" min="1" name="points" id="points" required readonly>
</div>  
</div>
<!-- end row section -->
 <div class="text-center mt-4">
     <button class="default-button mt-0" type="submit"> {{ __('common.add_cart') }} </button>
</div>

     </form>    
</div>
</div>
</section> 
   <!-- Features In start -->
    <section id="features-section" class="pt-5 pb-5">        
            <div class="container wow fadeInUp">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="section-header text-center">
                            <!--<h2 class="title">{{ __('common.features_title') }}</h2>-->
                            <h2 class="title">{{ __('common.features_title') }} </h2>
                            <p class="">{{ __('common.features_subtitle') }}</p>
                        </div>
                    </div>
                </div>
                <div class="row pm-none">
                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                            
                               <i class="icofont-flash"></i>                           
                            <h5>{{ __('common.feature_instant_bonus_title') }}</h5>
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
                           <h5> {{ __('common.feature_transparent_title') }} </h5>
                            <p> {{ __('common.feature_transparent_text') }} </p>
                        </div>
                          
                    </div>
                     <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="single-item text-center">                           
                               <i class="icofont-sale-discount"></i>                           
                            <h5> {{ __('common.feature_better_value_title') }} </h5>
                            <p> {{ __('common.feature_better_value_text') }} </p>
                        </div>                    
                    </div>                   
                </div>
            </div>      
    </section>
    <!-- Features In end -->
 
</main>
@endsection
        @push('scripts')
        <script>
        $(document).ready(function () {
           var currency = "{{ session('currency') }}";
            //alert('ddd');
            function calpoints(truepoints){
                truepoints = parseFloat(truepoints);
                if (currency === "HKD") {
               truepoints = truepoints/ 8;
              } else if (currency === "JPY") {
    //truepoints = truepoints / 160;
                    switch (true) {
    case (truepoints >1 && truepoints < 100001):        
        truepoints=truepoints;
        break;

    case (truepoints > 100000 && truepoints < 300001):
        truepoints = Math.floor(truepoints * 1.5);console.log(truepoints);
        break;

    case (truepoints > 300000 && truepoints < 500001):       
        truepoints = Math.floor(truepoints * 2);
        break;
    case (truepoints > 500000):  
        truepoints = Math.floor(truepoints * 5);
        break;
               
        default:      
        truepoints=truepoints;
        break;
}
                  truepoints = truepoints / 160
                 }
           else if (currency === "USD") {
              switch (true) {
    case (truepoints >1 && truepoints < 601):        
        truepoints=truepoints;
        break;

    case (truepoints > 600 && truepoints < 2001):
        truepoints = Math.floor(truepoints * 1.5);
        break;

    case (truepoints > 2000 && truepoints < 3201):       
        truepoints = Math.floor(truepoints * 2);
        break;
    case (truepoints > 3200):  
        truepoints = Math.floor(truepoints * 5);
        break;
               
        default:      
        truepoints=truepoints;
        break;
} 
           }     
              
                return Math.floor(truepoints);
            }
        $('#price').on('keyup', function () {
    let value = $(this).val();         
    $('#points').val(calpoints(value));
});
            
});
            </script>
        @endpush('scripts')
