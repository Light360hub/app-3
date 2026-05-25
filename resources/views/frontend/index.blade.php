@extends('frontend.layouts.master')
@section('main-content')
<main>
         
<section class="banner-cslde">
  <ul class='hslider'>
    <li class='fitem'  style="background-image:url('./assets/images/homebanner-1.webp');">
      <div class='content'>
        <h2 class='title'>{{ __('common.play_above_your_rank_title') }}</h2>
<p class='description'>
    {{ __('common.play_above_your_rank_description') }}
</p>
<button>{{ __('common.play_above_your_rank_cta') }}</button>
      </div>
    </li>
    <li class='fitem' style="background-image:url('./assets/images/homebanner-2.webp');" >
      <div class='content'>
        <h2 class='title'>{{ __('common.smart_progression_title') }}</h2>
<p class='description'>
    {{ __('common.smart_progression_description') }}
</p>
<a href="https://www.bolt-q.com/user/register"
   class="btn btn-outline-light create-account-btn">
    {{ __('common.smart_progression_cta') }}
</a>

      </div>
    </li>
    <li class='fitem' style="background-image:url('./assets/images/home-banner3.webp');" >
      <div class='content'>
        <h2 class='title'>{{ __('common.competitive_players_title') }}</h2>
<p class='description'>
    {{ __('common.competitive_players_description') }}
</p>
<a href="https://www.bolt-q.com/user/register">
<button>{{ __('common.competitive_players_cta') }}</button></a>
    </li> 
    <li class='fitem' style="background-image:url('./assets/images/home-banner4.webp');" >
      <div class='content'>
        <h2 class='title'>{{ __('common.less_grind_more_game_title') }}</h2>
<p class='description'>
    {{ __('common.less_grind_more_game_description') }}
</p>
<a href="https://www.bolt-q.com/user/register">
<button>{{ __('common.less_grind_more_game_cta') }}</button></a>
      </div>
    </li>
    <li class='fitem' style="background-image:url('./assets/images/home-banner5.webp');" >
      <div class='content'>
       <h2 class='title'>{{ __('common.level_up_with_confidence_title') }}</h2>
<p class='description'>
    {{ __('common.level_up_with_confidence_description') }}
</p>
<a href="https://www.bolt-q.com/user/register">
<button>{{ __('common.level_up_with_confidence_cta') }}</button></a>
      </div>
    </li>
    <li class='fitem' style="background-image:url('./assets/images/home-banner6.webp');">
      <div class='content'>
        <h2 class='title'>{{ __('common.your_game_your_goals_title') }}</h2>
<p class='description'>
    {{ __('common.your_game_your_goals_description') }}
</p>
<a href="https://www.bolt-q.com/user/register">
<button>{{ __('common.your_game_your_goals_cta') }}</button></a>
      </div>
    </li>
  </ul>
  <nav class='nav'>
    <ion-icon class='btn prev' name="arrow-back-outline"></ion-icon>
    <ion-icon class='btn next' name="arrow-forward-outline"></ion-icon>
  </nav>
</section>
 <section class="categ-section pt-5 pb-5 position-relative">       
<div class="container">
<h2 class="ehead-wttle">{{ __('common.collection_title') }}</h2>
<div class="categ-info position-relative">
  <!-- Dynamic Cyber Ninja Overlay Element -->
  <div id="cyber-ninja" class="cyber-ninja-container">
     <img src="{{ asset('assets/images/cyber_ninja_avatar.png') }}" class="ninja-image img-fluid" alt="Cyber Ninja">
     <div class="ninja-shockwave"></div>
  </div>
<div class="games-grid">
@php
                        $category_lists = Helper::productCategoryList('all')->sortBy('id')->take(10);
                    @endphp
                    @foreach($category_lists as $category)
  <div class="game-card categ-descrptn">
   <a href="<?=url('product-cat'.'/'.$category->slug)?>" class="game-card-link"> 
    <div class="game-card-image-wrapper categ-img"> 
        <img src="{{ env('WEBSITE_URL') . $category->photo }}" class="game-card-img" alt="{{ __('common.game_category_alt') }}"> 
        <div class="game-card-overlay"></div>
        <span class="game-card-status-tag">SYSTEM ONLINE</span>
     </div>   
    <div class="game-card-details tab-qtext">   
     <h3 class="game-card-title">{{ $category->title }}</h3>   
     <span class="game-card-action-btn">LAUNCH CONSOLE ➔</span>
    </div>
  </a>    
 </div>
@endforeach
</div>
</div>
</div>
</section>

 <section class="popin-up"><div class="container">  <p style="color:#97F312;">{{ __('common.points_disclaimer') }}</p>
          </div>
          </section>

 <section class="tf-section tf-about style-2 pt-5 pb-5">
                <div class="icon" style="">
                    <svg width="208" height="208" viewBox="0 0 208 208" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g filter="url(#filter0_f_2337_5328)">
                        <path d="M88.0594 196L88.0594 142.485L50.2119 180.333L27.6674 157.788L65.5149 119.941L12 119.941L12 88.0594L65.5149 88.0594L27.6674 50.2119L50.2119 27.6673L88.0594 65.5148L88.0594 12L119.941 12L119.941 65.5149L157.788 27.6673L180.333 50.2119L142.485 88.0594L196 88.0594L196 119.941L142.485 119.941L180.333 157.788L157.788 180.333L119.941 142.485L119.941 196L88.0594 196Z" fill="url(#paint0_linear_2337_5328)"></path>
                        </g>
                        <defs>
                        <filter id="filter0_f_2337_5328" x="0" y="0" width="208" height="208" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                        <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                        <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"></feBlend>
                        <feGaussianBlur stdDeviation="6" result="effect1_foregroundBlur_2337_5328"></feGaussianBlur>
                        </filter>
                        <linearGradient id="paint0_linear_2337_5328" x1="196" y1="104" x2="12" y2="104" gradientUnits="userSpaceOnUse">
                        <stop offset="0" stop-color="var(--primary-color35)"></stop>
                        <stop offset="1" stop-color="var(--primary-color35)" stop-opacity="0"></stop>
                        </linearGradient>
                        </defs>
                    </svg>
                </div>
               <div class="icon-2">
                <svg width="302" height="302" viewBox="0 0 302 302" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g filter="url(#filter0_f_2337_5282)">
                    <path d="M234.678 38.4808L198.329 110.138L274.714 85.1672L289.589 130.668L213.203 155.638L284.86 191.988L263.205 234.677L191.548 198.328L216.518 274.713L171.018 289.588L146.047 213.202L109.698 284.859L67.0084 263.204L103.358 191.547L26.9721 216.517L12.0979 171.017L88.4837 146.046L16.8268 109.697L38.4818 67.0074L110.139 103.357L85.1682 26.9711L130.669 12.0969L155.639 88.4827L191.989 16.8258L234.678 38.4808Z" fill="url(#paint0_linear_2337_5282)"></path>
                    </g>
                    <defs>
                    <filter id="filter0_f_2337_5282" x="0.0976562" y="0.0966797" width="301.49" height="301.491" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                    <feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood>
                    <feBlend mode="normal" in="SourceGraphic" in2="BackgroundImageFix" result="shape"></feBlend>
                    <feGaussianBlur stdDeviation="6" result="effect1_foregroundBlur_2337_5282"></feGaussianBlur>
                    </filter>
                    <linearGradient id="paint0_linear_2337_5282" x1="27.6543" y1="88.352" x2="274.032" y2="213.333" gradientUnits="userSpaceOnUse">
                    <stop offset="0" stop-color="var(--primary-color35)"></stop>
                    <stop offset="1" stop-color="var(--primary-color35)" stop-opacity="0"></stop>
                    </linearGradient>
                    </defs>
                    </svg>
               </div>
                <div class="container">
                    <div class="row ">   
                        <div class="col-xl-6 col-lg-5 col-md-12 ">
                            <div class="tf-heading style-2 wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                                <h2 class="heading">{{ __('common.fuel_gameplay') }}</h2>
                                  <p>{{ __('common.instant_recharge') }}</p>
                            </div>
                        </div> 
                        <div class="col-xl-6 col-lg-7 col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="tf-step  wow fadeInUp" data-wow-delay="0.2s">
                                        <div class="step-title">
                                            <div class="sub-number">
                                                01
                                            </div>                                          
                                        </div>
                                        <p>{{ __('common.step_choose_amount') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="tf-step wow fadeInUp" data-wow-delay="0.3s">
                                        <div class="step-title">
                                            <div class="sub-number">
                                                02
                                            </div>
                                         
                                        </div>
                                        <p>{{ __('common.step_bonus_applied') }} </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="tf-step wow fadeInUp" data-wow-delay="0.4s" >
                                        <div class="step-title">
                                            <div class="sub-number">
                                                03
                                            </div>                                    
                                        </div>
                                        <p> {{ __('common.step_secure_payment') }} </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="tf-step wow fadeInUp" data-wow-delay="0.5s">
                                        <div class="step-title">
                                            <div class="sub-number">
                                                04
                                            </div>                                   
                                        </div>
                                        <p> {{ __('common.step_points_received') }} </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </section>
   <section class="pricing-section">
        <div class="container">
            <div class="sec-title text-center">
                <h2>{{ __('common.bonus_tier_title') }}</h2>
            </div>
            <div class="outer-box cylinder-outer">
                <div class="cylinder-wrapper">
                    <div class="cylinder-container" id="pricing-cylinder">
                        <!-- Pricing Block 1 -->
                        <div class="pricing-block cylinder-card" style="--card-index: 0;">
                            <div class="inner-box">
                                <div class="icon-box">
                                    <div class="icon-outer"><i class="icofont-paper-plane"></i></div>
                                </div>
                                <div class="price-box">
                                    <div class="title">{{ __('common.bonus_standard') }}</div>
                                    <h4 class="price">
                                        {{ session('currency') === 'JPY' ? '¥1 - ¥100,000' : '$1 - $600' }}
                                    </h4>
                                </div>
                                <ul class="features">
                                    <li class="true">{{ __('common.1x_points') }}</li>                          
                                </ul>
                            </div>
                        </div>

                        <!-- Pricing Block 2 -->
                        <div class="pricing-block cylinder-card" style="--card-index: 1;">
                            <div class="inner-box">
                                <div class="icon-box">
                                    <div class="icon-outer"><i class="icofont-diamond"></i></div>
                                </div>
                                <div class="price-box">
                                    <div class="title">{{ __('common.bonus_50_extra') }}</div>
                                    <h4 class="price">
                                        {{ session('currency') === 'JPY' ? '¥100,001 - ¥300,000' : '$601 - $2,000' }}
                                    </h4>
                                </div>
                                <ul class="features">
                                    <li class="true">{{ __('common.1.5x_points') }}</li>                             
                                </ul>
                            </div>
                        </div>

                        <!-- Pricing Block 3 -->
                        <div class="pricing-block cylinder-card" style="--card-index: 2;">
                            <div class="inner-box">
                                <div class="icon-box">
                                    <div class="icon-outer"><i class="icofont-rocket"></i></div>
                                </div>
                                <div class="price-box">
                                    <div class="title">{{ __('common.bonus_100_extra') }}</div>
                                    <h4 class="price">
                                        {{ session('currency') === 'JPY' ? '¥300,001 - ¥500,000' : '$2,001 - $3,200' }}
                                    </h4>
                                </div>
                                <ul class="features">
                                    <li class="true">{{ __('common.2x_points') }}</li>                      
                                </ul>                       
                            </div>
                        </div>

                        <!-- Pricing Block 4 -->
                        <div class="pricing-block cylinder-card" style="--card-index: 3;">
                            <div class="inner-box">
                                <div class="icon-box">
                                    <div class="icon-outer"><i class="icofont-speed-meter"></i></div>
                                </div>
                                <div class="price-box">
                                    <div class="title">{{ __('common.bonus_400_extra') }}</div>
                                    <h4 class="price">
                                        {{ session('currency') === 'JPY' ? '¥500,001 and above' : '$3,201 and above' }}
                                    </h4>
                                </div>
                                <ul class="features">
                                    <li class="true">{{ __('common.5x_points') }}</li>                              
                                </ul>                       
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Cylindrical Navigation Dots overlay -->
                <div class="cylinder-nav mt-4 d-flex justify-content-center align-items-center">
                    <button class="cylinder-btn prev" id="cylinder-prev"><i class="icofont-rounded-left"></i></button>
                    <div class="cylinder-dots d-flex mx-3">
                        <span class="cylinder-dot active" data-index="0"></span>
                        <span class="cylinder-dot" data-index="1"></span>
                        <span class="cylinder-dot" data-index="2"></span>
                        <span class="cylinder-dot" data-index="3"></span>
                    </div>
                    <button class="cylinder-btn next" id="cylinder-next"><i class="icofont-rounded-right"></i></button>
                </div>
            </div>
        </div>
    </section>
        <section class="tf-section section-work">
                <div class="container">
                    <div class="row">   
                        <div class="col-md-12 ">
                            <div class="tf-heading mb-5 wow fadeInUp text-center">
                                <h2 class="heading">{{ __('common.how_it_works') }}</h2>
                                  <p class="title">{{ __('common.features_subtitle') }}</p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 ">
                           <div class="tf-work style-2  wow fadeInUp box" data-wow-delay="0.2s" >
                                <div class="image">
                                    <img id="work-5" src="assets/images/work-5.svg" alt="Image">
                                </div>
                                <h5 class="step">{{ __('common.feature_instant_bonus_title') }}</h5>
                                <p class="title"> {{ __('common.feature_instant_bonus_text') }}</p>
                                

                           </div>
                        </div>   
                        <div class="col-lg-3 col-md-6 col-sm-6 ">
                            <div class="tf-work style-2 wow fadeInUp box" data-wow-delay="0.3s">
                                 <div class="image">
                                     <img id="work-6" src="assets/images/work-6.svg" alt="Image">
                                 </div>
                                 <h5 class="step"> {{ __('common.feature_higher_topup_title') }} </h5>
                                 <p class="title">{{ __('common.feature_higher_topup_text') }}</p>
 
                            </div>
                         </div>   
                         <div class="col-lg-3 col-md-6 col-sm-6 ">
                            <div class="tf-work style-2 wow fadeInUp box" data-wow-delay="0.4s" >
                                 <div class="image">
                                     <img id="work-7" src="assets/images/work-7.svg" alt="Image">
                                 </div>
                                 <h5 class="step"> {{ __('common.feature_transparent_title') }}</h5>
                                 <p class="title">{{ __('common.feature_transparent_text') }}</p>
 
                            </div>
                         </div>   
                         <div class="col-lg-3 col-md-6 col-sm-6 ">
                            <div class="tf-work style-2 mb30 wow fadeInUp box" data-wow-delay="0.5s">
                                 <div class="image">
                                     <img id="work-8" src="assets/images/work-8.svg" alt="Image">
                                 </div>
                                 <h5 class="step"> {{ __('common.feature_better_value_title') }}</h5>
                                 <p class="title"> {{ __('common.feature_better_value_text') }} </p>
 
                            </div>
                         </div>   
                        
                        
                    </div>

                </div>
            </section>  
       <section class="epoint-form">
        <div class="container">
           <div class="point-winfo mt-5 mb-4">
    <div class="text-center mb-4">   
      <p>{{ __('common.disclaimer_note') }}</p>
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
            </div>
          
      </section>  


 

</main>
@endsection
        @push('scripts')
   <script>
$(document).ready(function () {

    let currency = "{{ session('currency') }}";

    function calpoints(amount) {
        amount = parseFloat(amount);
        if (isNaN(amount) || amount <= 0) return 0;

        let points = amount;

        if (currency === "USD") {

            if (amount <= 600) points = amount;
            else if (amount <= 2000) points = amount * 1.5;
            else if (amount <= 3200) points = amount * 2;
            else points = amount * 5;

        } else if (currency === "JPY") {

            if (amount <= 100000) points = amount;
            else if (amount <= 300000) points = amount * 1.5;
            else if (amount <= 500000) points = amount * 2;
            else points = amount * 5;

        } else if (currency === "HKD") {
            points = amount / 8;
        }

        return Math.floor(points);
    }

    $('#price').on('input', function () {
        let value = $(this).val();
        $('#points').val(calpoints(value));
    });

    // ==========================================
    // CYBER NINJA JUMPING ANIMATIONS
    // ==========================================
    const ninja = document.getElementById('cyber-ninja');
    const cards = document.querySelectorAll('.categ-descrptn');
    
    if (cards.length > 0 && ninja) {
        let currentCardIndex = Math.floor(Math.random() * cards.length);
        let autoJumpTimer = null;
        let landingTimeout = null;
        
        function positionNinjaOnCard(card) {
            const container = document.querySelector('.categ-info');
            const containerRect = container.getBoundingClientRect();
            const cardRect = card.getBoundingClientRect();
            
            const left = cardRect.left - containerRect.left + (cardRect.width / 2) - 25; 
            const top = cardRect.top - containerRect.top - 46; 
            
            return { left, top };
        }
        
        // Initial placement
        const initialCard = cards[currentCardIndex];
        const pos = positionNinjaOnCard(initialCard);
        ninja.style.left = pos.left + 'px';
        ninja.style.top = pos.top + 'px';
        
        setTimeout(() => {
            ninja.classList.add('active');
            ninja.classList.add('landed');
        }, 150);
        
        function jumpToCard(targetCard, index) {
            if (index === currentCardIndex) return;
            
            currentCardIndex = index;
            const targetPos = positionNinjaOnCard(targetCard);
            
            ninja.classList.remove('landed');
            ninja.classList.add('mid-air');
            
            ninja.style.left = targetPos.left + 'px';
            ninja.style.top = targetPos.top + 'px';
            
            if (landingTimeout) clearTimeout(landingTimeout);
            
            landingTimeout = setTimeout(() => {
                ninja.classList.remove('mid-air');
                ninja.classList.add('landed');
            }, 1200); 
        }
        
        function jumpToNextCard() {
            let nextIndex = Math.floor(Math.random() * cards.length);
            while (nextIndex === currentCardIndex && cards.length > 1) {
                nextIndex = Math.floor(Math.random() * cards.length);
            }
            jumpToCard(cards[nextIndex], nextIndex);
        }
        
        // Start automatic jumps
        autoJumpTimer = setInterval(jumpToNextCard, 5500);
        
        // Hover listeners for instant reactive jumping
        cards.forEach((card, idx) => {
            card.addEventListener('mouseenter', () => {
                if (autoJumpTimer) {
                    clearInterval(autoJumpTimer);
                    autoJumpTimer = null;
                }
                jumpToCard(card, idx);
            });
            
            card.addEventListener('mouseleave', () => {
                if (!autoJumpTimer) {
                    autoJumpTimer = setInterval(jumpToNextCard, 5500);
                }
            });
        });
        
        window.addEventListener('resize', () => {
            const activeCard = cards[currentCardIndex];
            const pos = positionNinjaOnCard(activeCard);
            ninja.style.left = pos.left + 'px';
            ninja.style.top = pos.top + 'px';
        });
    }

    // ==========================================
    // 3D PRICING CYLINDER ROTATION CONTROLLER
    // ==========================================
    const cylinder = document.getElementById('pricing-cylinder');
    const cylinderCards = document.querySelectorAll('.cylinder-card');
    const cylinderDots = document.querySelectorAll('.cylinder-dot');
    const prevBtn = document.getElementById('cylinder-prev');
    const nextBtn = document.getElementById('cylinder-next');
    
    if (cylinder && cylinderCards.length > 0) {
        let activeIndex = 0;
        let isTransitioning = false;
        
        function rotateCylinder(index) {
            if (isTransitioning) return;
            isTransitioning = true;
            
            activeIndex = (index + 4) % 4; // safe indexes wrap
            const angle = -activeIndex * 90;
            cylinder.style.transform = `rotateY(${angle}deg)`;
            
            // Set classes to toggle depth scaling and clickable front card
            cylinderCards.forEach((card, i) => {
                if (i === activeIndex) {
                    card.classList.add('front-active');
                } else {
                    card.classList.remove('front-active');
                }
            });
            
            // Toggle active dot indicators
            cylinderDots.forEach((dot, i) => {
                if (i === activeIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
            
            setTimeout(() => {
                isTransitioning = false;
            }, 800); // matches the 0.8s CSS transition duration
        }
        
        // Initial call to set active pricing cards
        rotateCylinder(0);
        
        // Scroll reveal dynamic cylinder rotator!
        $(window).on('scroll', function() {
            if ($(window).width() <= 768) return; // disable cylindrical scroll on mobile flat lists
            
            const sec = $('.pricing-section');
            if (sec.length === 0) return;
            
            const scrollTop = $(window).scrollTop();
            const secTop = sec.offset().top;
            const secHeight = sec.outerHeight();
            const windowHeight = $(window).height();
            
            // Detect when pricing is inside scroll scope
            if (scrollTop + windowHeight > secTop + 100 && scrollTop < secTop + secHeight - 100) {
                const scrollInside = scrollTop + windowHeight / 2 - secTop;
                const ratio = Math.max(0, Math.min(1, scrollInside / secHeight));
                
                // Map ratio (0 to 1) into indices 0, 1, 2, 3
                const targetIndex = Math.min(3, Math.floor(ratio * 4));
                if (targetIndex !== activeIndex) {
                    rotateCylinder(targetIndex);
                }
            }
        });
        
        // Buttons triggers
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                rotateCylinder(activeIndex - 1);
            });
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                rotateCylinder(activeIndex + 1);
            });
        }
        
        // Dot triggers
        cylinderDots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                rotateCylinder(idx);
            });
        });
    }

});
</script>


            
            
           
        @endpush('scripts')
