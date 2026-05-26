@extends('frontend.layouts.master')
@section('main-content')
<main>
         
   
<!--<section class="categ-section pt-5 pb-5 position-relative">       
<div class="container">
<h2 class="ehead-wttle">{{ __('common.collection_title') }}</h2>
<div class="categ-info">
<div class="row justify-content-center mb-4">
@php
                        $category_lists = Helper::productCategoryList('all')->sortBy('id')->take(4);
                    @endphp
                    @foreach($category_lists as $category)
<div class="col-lg-3 col-sm-3 col-12">
  <div class="categ-descrptn">
   <a href="<?=url('product-cat'.'/'.$category->slug)?>" class="categ-wlnk"> 
    <div class="categ-img position-relative overflow-hidden"> 
        <img src="{{ env('WEBSITE_URL') . $category->photo }}" class="img-fluid" alt="{{ __('common.game_category_alt') }}"> 
     </div>   
    <div class="tab-qtext">   
     <p> {{ $category->title }} </p>   
    </div>
  </a>    
 </div>
 </div>
@endforeach
</div>
</div>
</div>
</section>-->

<section class="banner-cslde">
  <ul class='hslider'>
    <li class='fitem' style="background-image: url('https://cdn.mos.cms.futurecdn.net/dP3N4qnEZ4tCTCLq59iysd.jpg')">
      <div class='content'>
        <h2 class='title'>"Lossless Youths"</h2>
        <p class='description'> Lorem ipsum, dolor sit amet consectetur
        adipisicing elit. Tempore fuga voluptatum, iure corporis inventore
        praesentium nisi. Id laboriosam ipsam enim.  </p>
        <button>Read More</button>
      </div>
    </li>
    <li class='fitem' style="background-image: url('https://i.redd.it/tc0aqpv92pn21.jpg')">
      <div class='content'>
        <h2 class='title'>"Estrange Bond"</h2>
        <p class='description'> Lorem ipsum, dolor sit amet consectetur
        adipisicing elit. Tempore fuga voluptatum, iure corporis inventore
        praesentium nisi. Id laboriosam ipsam enim.  </p>
        <button>Read More</button>
      </div>
    </li>
    <li class='fitem' style="background-image: url('https://wharferj.files.wordpress.com/2015/11/bio_north.jpg')">
      <div class='content'>
        <h2 class='title'>"The Gate Keeper"</h2>
        <p class='description'> Lorem ipsum, dolor sit amet consectetur
        adipisicing elit. Tempore fuga voluptatum, iure corporis inventore
        praesentium nisi. Id laboriosam ipsam enim.  </p>
        <button>Read More</button>
      </div>
    </li>
    <li class='fitem' style="background-image: url('https://images7.alphacoders.com/878/878663.jpg')">
      <div class='content'>
        <h2 class='title'>"Last Trace Of Us"</h2>
        <p class='description'>
          Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore fuga voluptatum, iure corporis inventore praesentium nisi. Id laboriosam ipsam enim.
        </p>
        <button>Read More</button>
      </div>
    </li>
    <li class='fitem' style="background-image: url('https://theawesomer.com/photos/2017/07/simon_stalenhag_the_electric_state_6.jpg')">
      <div class='content'>
        <h2 class='title'>"Urban Decay"</h2>
        <p class='description'>
          Lorem ipsum, dolor sit amet consectetur adipisicing elit. Tempore fuga voluptatum, iure corporis inventore praesentium nisi. Id laboriosam ipsam enim.
        </p>
        <button>Read More</button>
      </div>
    </li>
    <li class='fitem' style="background-image: url('https://da.se/app/uploads/2015/09/simon-december1994.jpg')">
      <div class='content'>
        <h2 class='title'>"The Migration"</h2>
        <p class='description'> Lorem ipsum, dolor sit amet consectetur
        adipisicing elit. Tempore fuga voluptatum, iure corporis inventore
        praesentium nisi. Id laboriosam ipsam enim.  </p>
        <button>Read More</button>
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
   <a href="{{ url('product-cat/' . $category->slug) }}" class="game-card-link"> 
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

 <!--<div class="slider-wrapper">

  <div class="prslde-content">
    <div class="bg-shape">
      <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405214/starwars/logo.webp" alt="">
    </div>

    
    <div class="product-img">

      <div class="product-img__item" id="img1">
        <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405217/starwars/item-1.webp" alt="star wars" class="product-img__img">
      </div>

      <div class="product-img__item" id="img2">
        <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405217/starwars/item-2.webp" alt="star wars" class="product-img__img">
      </div>

      <div class="product-img__item" id="img3">
        <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405218/starwars/item-3.webp" alt="star wars" class="product-img__img">
      </div>

      <div class="product-img__item" id="img4">
        <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405215/starwars/item-4.webp" alt="star wars" class="product-img__img">
      </div>


    </div>



   -<div class="product-slider">
      <button class="prev disabled">
        <span class="icon">
          <svg class="icon icon-arrow-right"><use xlink:href="#icon-arrow-left"></use></svg>
        </span>
      </button>
      <button class="next">
        <span class="icon">
          <svg class="icon icon-arrow-right"><use xlink:href="#icon-arrow-right"></use></svg>
        </span>
      </button>

      <div class="product-slider__wrp swiper-wrapper">
        <div class="product-slider__item swiper-slide" data-target="img4">
          <div class="product-slider__card">
            <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405223/starwars/item-4-bg.webp" alt="star wars" class="product-slider__cover">
            <div class="product-slider__content">
              <h1 class="product-slider__title">
                STORMTROPER <br>
                HELMET
              </h1>
              <span class="product-slider__price">$1.299,<sup>99</sup></span>
              <div class="product-ctr">
                <div class="product-labels">
                  <div class="product-labels__title">HELMET SIZE</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type5" >
                      <span class="product-labels__txt">S</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type5" checked>
                      <span class="product-labels__txt">M</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type5" >
                      <span class="product-labels__txt">L</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type5" >
                      <span class="product-labels__txt">XL</span>
                    </label>

                  </div>

                </div>

                <span class="hr-vertical"></span>

                <div class="product-inf">
                  <div class="product-inf__percent">
                    <div class="product-inf__percent-circle">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
                        <defs>
                          <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#0c1e2c" stop-opacity="0" />
                            <stop offset="100%" stop-color="#cb2240" stop-opacity="1" />
                          </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="47" stroke-dasharray="240, 300" stroke="#cb2240" stroke-width="4" fill="none"/>
                      </svg>
                    </div>
                    <div class="product-inf__percent-txt">
                      80%
                    </div>
                  </div>

                  <span class="product-inf__title">DURABILITY RATE</span>
                </div>

              </div>

              <div class="product-slider__bottom">
                <button class="product-slider__cart">
                  ADD TO CART
                </button>

                <button class="product-slider__fav js-fav"><span class="heart"></span> ADD TO WISHLIST</button>
              </div>
            </div>
          </div>
        </div>
        <div class="product-slider__item swiper-slide" data-target="img1">
          <div class="product-slider__card">
            <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405222/starwars/item-1-bg.webp" alt="star wars" class="product-slider__cover">
            <div class="product-slider__content">
              <h1 class="product-slider__title">
                IMPERIAL  ARMY’S <br> TIE FIGHTER
              </h1>
              <span class="product-slider__price">$9.999,<sup>99</sup></span>
              <div class="product-ctr">
                <div class="product-labels">
                  <div class="product-labels__title">ENGINE UNIT</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type1" checked>
                      <span class="product-labels__txt">P-S4 TWIN</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type1">
                      <span class="product-labels__txt">P-W401</span>
                    </label>
                  </div>

                </div>

                <span class="hr-vertical"></span>

                <div class="product-inf">
                  <div class="product-inf__percent">
                    <div class="product-inf__percent-circle">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
                        <defs>
                          <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#0c1e2c" stop-opacity="0" />
                            <stop offset="100%" stop-color="#cb2240" stop-opacity="1" />
                          </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="47" stroke-dasharray="225, 300" stroke="#cb2240" stroke-width="4" fill="none"/>
                      </svg>
                    </div>
                    <div class="product-inf__percent-txt">
                      75%
                    </div>
                  </div>

                  <span class="product-inf__title">DURABILITY</span>
                </div>

              </div>

              <div class="product-slider__bottom">
                <button class="product-slider__cart">
                  ADD TO CART
                </button>

                <button class="product-slider__fav js-fav"><span class="heart"></span> ADD TO WISHLIST</button>
              </div>
            </div>
          </div>
        </div>

        <div class="product-slider__item swiper-slide" data-target="img2">
          <div class="product-slider__card">
            <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405222/starwars/item-2-bg.webp" alt="star wars" class="product-slider__cover">
            <div class="product-slider__content">
              <h1 class="product-slider__title">
                KYLO REN'S <br> LIGHTSABER
              </h1>
              <span class="product-slider__price">$1.699,<sup>99</sup></span>
              <div class="product-ctr">
                <div class="product-labels">
                  <div class="product-labels__title">VOLTAGE RANGE</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type3" checked>
                      <span class="product-labels__txt">2000 <sup>WATT</sup></span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type3">
                      <span class="product-labels__txt">2800 <sup>WATT</sup></span>
                    </label>
                  </div>

                  <div class="product-labels__title">LASER SIZE</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type2" >
                      <span class="product-labels__txt">S</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type2" checked>
                      <span class="product-labels__txt">M</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type2" >
                      <span class="product-labels__txt">L</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type2" >
                      <span class="product-labels__txt">XL</span>
                    </label>

                  </div>

                </div>

                <span class="hr-vertical"></span>

                <div class="product-inf">
                  <div class="product-inf__percent">
                    <div class="product-inf__percent-circle">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
                        <defs>
                          <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#0c1e2c" stop-opacity="0" />
                            <stop offset="100%" stop-color="#cb2240" stop-opacity="1" />
                          </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="47" stroke-dasharray="240, 300" stroke="#cb2240" stroke-width="4" fill="none"/>
                      </svg>
                    </div>
                    <div class="product-inf__percent-txt">
                      80%
                    </div>
                  </div>

                  <span class="product-inf__title">DURABILITY</span>
                </div>

              </div>

              <div class="product-slider__bottom">
                <button class="product-slider__cart">
                  ADD TO CART
                </button>

                <button class="product-slider__fav js-fav"><span class="heart"></span> ADD TO WISHLIST</button>
              </div>
            </div>
          </div>
        </div>

        <div class="product-slider__item swiper-slide" data-target="img3">
          <div class="product-slider__card">
            <img src="https://res.cloudinary.com/muhammederdem/image/upload/q_60/v1536405215/starwars/item-3-bg.webp" alt="star wars" class="product-slider__cover">
            <div class="product-slider__content">
              <h1 class="product-slider__title">
                IMPERIAL ARMY'S <br>
                DEATH STAR
              </h1>
              <span class="product-slider__price">$9.999,<sup>99</sup></span>
              <div class="product-ctr">
                <div class="product-labels">
                  <div class="product-labels__title">HYPERDRIVE RATING</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type6" checked>
                      <span class="product-labels__txt">CLASS 4</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type6">
                      <span class="product-labels__txt">CLASS 20</span>
                    </label>
                  </div>

                  <div class="product-labels__title">ARMANENT</div>

                  <div class="product-labels__group">
                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type7" checked>
                      <span class="product-labels__txt">SUPERLASER</span>
                    </label>

                    <label class="product-labels__item">
                      <input type="radio" class="product-labels__checkbox" name="type7">
                      <span class="product-labels__txt">TURBOLASER</span>
                    </label>
                  </div>

                </div>

                <span class="hr-vertical"></span>

                <div class="product-inf">
                  <div class="product-inf__percent">
                    <div class="product-inf__percent-circle">
                      <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100">
                        <defs>
                          <linearGradient id="gradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#0c1e2c" stop-opacity="0" />
                            <stop offset="100%" stop-color="#cb2240" stop-opacity="1" />
                          </linearGradient>
                        </defs>
                        <circle cx="50" cy="50" r="47" stroke-dasharray="240, 300" stroke="#cb2240" stroke-width="4" fill="none"/>
                      </svg>
                    </div>
                    <div class="product-inf__percent-txt">
                      80%
                    </div>
                  </div>

                  <span class="product-inf__title">DURABILITY RATE</span>
                </div>

              </div>

              <div class="product-slider__bottom">
                <button class="product-slider__cart">
                  ADD TO CART
                </button>

                <button class="product-slider__fav js-fav"><span class="heart"></span> ADD TO WISHLIST</button>
              </div>
            </div>
          </div>
        </div>

        

      </div>
    </div>

  </div>
<svg class="hidden" hidden>
  <symbol id="icon-arrow-left" viewBox="0 0 32 32">
    <path d="M0.704 17.696l9.856 9.856c0.896 0.896 2.432 0.896 3.328 0s0.896-2.432 0-3.328l-5.792-5.856h21.568c1.312 0 2.368-1.056 2.368-2.368s-1.056-2.368-2.368-2.368h-21.568l5.824-5.824c0.896-0.896 0.896-2.432 0-3.328-0.48-0.48-1.088-0.704-1.696-0.704s-1.216 0.224-1.696 0.704l-9.824 9.824c-0.448 0.448-0.704 1.056-0.704 1.696s0.224 1.248 0.704 1.696z"></path>
  </symbol>
  <symbol id="icon-arrow-right" viewBox="0 0 32 32">
    <path d="M31.296 14.336l-9.888-9.888c-0.896-0.896-2.432-0.896-3.328 0s-0.896 2.432 0 3.328l5.824 5.856h-21.536c-1.312 0-2.368 1.056-2.368 2.368s1.056 2.368 2.368 2.368h21.568l-5.856 5.824c-0.896 0.896-0.896 2.432 0 3.328 0.48 0.48 1.088 0.704 1.696 0.704s1.216-0.224 1.696-0.704l9.824-9.824c0.448-0.448 0.704-1.056 0.704-1.696s-0.224-1.248-0.704-1.664z"></path>
  </symbol>
</svg>
  

</div>-->

 <section class="tf-section tf-about style-2 pt-5 pb-5">
    <div class="container">
        <div class="row align-items-center">   
            
            <!-- Left Chamber: Holographic Control Console Panel -->
            <div class="col-xl-5 col-lg-5 col-md-12 mb-5 mb-lg-0">
                <div class="cyber-console-panel">
                    <!-- Concentric Tech Radar SVG -->
                    <div class="console-radar-wrapper">
                        <svg width="220" height="220" viewBox="0 0 220 220" class="console-radar-svg">
                            <circle cx="110" cy="110" r="100" class="radar-circle-outer" stroke-dasharray="10 30" />
                            <circle cx="110" cy="110" r="85" class="radar-circle-middle" stroke-dasharray="80 50" />
                            <circle cx="110" cy="110" r="70" class="radar-circle-inner" stroke-dasharray="5 15" />
                            <circle cx="110" cy="110" r="50" class="radar-circle-core" />
                        </svg>
                    </div>
                    
                    <!-- Dynamic Diagnostic Monitor Screen -->
                    <div class="console-screen-card">
                        <div class="screen-header">
                            <span class="screen-tag">[ SYSTEM_MONITOR_HUD ]</span>
                            <span class="screen-node-code" id="hud-node-code">NODE_00</span>
                        </div>
                        <div class="screen-body">
                            <h3 class="screen-title" id="hud-title">{{ __('common.fuel_gameplay') }}</h3>
                            <p class="screen-desc" id="hud-desc">{{ __('common.instant_recharge') }}</p>
                        </div>
                        <div class="screen-footer">
                            <div class="status-grid">
                                <span>MATRIX: OK</span>
                                <span>SYNC: ACTIVE</span>
                                <span>POWER: 100%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 

            <!-- Right Chamber: 4-Node Cybernetic Transmission Pods -->
            <div class="col-xl-7 col-lg-7 col-md-12">
                <div class="transmission-nodes-grid">
                    
                    <!-- Node 1 -->
                    <div class="step-node" data-node="1" data-code="NODE_01" data-title="{{ __('common.fuel_gameplay') }}" data-desc="{{ __('common.step_choose_amount') }}">
                        <div class="node-badge">01</div>
                        <div class="node-content">
                            <h4 class="node-title">CHOOSE AMOUNT</h4>
                            <p class="node-summary">{{ __('common.step_choose_amount') }}</p>
                        </div>
                        <div class="node-scanner"></div>
                    </div>

                    <!-- Node 2 -->
                    <div class="step-node" data-node="2" data-code="NODE_02" data-title="BONUS PIPELINE" data-desc="{{ __('common.step_bonus_applied') }}">
                        <div class="node-badge">02</div>
                        <div class="node-content">
                            <h4 class="node-title">BONUS APPLIED</h4>
                            <p class="node-summary">{{ __('common.step_bonus_applied') }}</p>
                        </div>
                        <div class="node-scanner"></div>
                    </div>

                    <!-- Node 3 -->
                    <div class="step-node" data-node="3" data-code="NODE_03" data-title="PAYMENT ENDPOINT" data-desc="{{ __('common.step_secure_payment') }}">
                        <div class="node-badge">03</div>
                        <div class="node-content">
                            <h4 class="node-title">SECURE GATEWAY</h4>
                            <p class="node-summary">{{ __('common.step_secure_payment') }}</p>
                        </div>
                        <div class="node-scanner"></div>
                    </div>

                    <!-- Node 4 -->
                    <div class="step-node" data-node="4" data-code="NODE_04" data-title="CREDITS DISPATCH" data-desc="{{ __('common.step_points_received') }}">
                        <div class="node-badge">04</div>
                        <div class="node-content">
                            <h4 class="node-title">POINTS INJECTED</h4>
                            <p class="node-summary">{{ __('common.step_points_received') }}</p>
                        </div>
                        <div class="node-scanner"></div>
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
            <div class="outer-box">
                <div class="row">
                    <!-- Pricing Block -->
                    <div class="pricing-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp p-2">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="icofont-paper-plane"></i></div>
                            </div>
                            <div class="price-box">
                                <div class="title"> Standard points </div>
                                <h4 class="price">$1 - $600</h4>
                            </div>
                            <ul class="features">
                                <li class="true">1× Points</li>                              
                            </ul>
                          
                        </div>
                    </div>

                    <!-- Pricing Block -->
                    <div class="pricing-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp p-2" data-wow-delay="400ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="icofont-diamond"></i>

</div>
                            </div>
                            <div class="price-box">
                                <div class="title">50% extra points</div>
                                <h4 class="price">$601 - $2000
</h4>
                            </div>
                            <ul class="features">
                                <li class="true">1.5× Points</li>                               
                            </ul>
                            
                        </div>
                    </div>

                    <!-- Pricing Block -->
                    <div class="pricing-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp p-2" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="icofont-rocket"></i>
</div>
                            </div>
                            <div class="price-box">
                                <div class="title">100% extra points</div>
                                <h4 class="price"> $2001 - $3200</h4>
                            </div>
                            <ul class="features">
                                <li class="true">2× Points</li>                              
                            </ul>                       
                        </div>
                    </div>
                    <div class="pricing-block col-lg-3 col-md-6 col-sm-12 wow fadeInUp p-2" data-wow-delay="800ms">
                        <div class="inner-box">
                            <div class="icon-box">
                                <div class="icon-outer"><i class="icofont-rocket"></i>
</div>
                            </div>
                            <div class="price-box">
                                <div class="title">100% extra points</div>
                                <h4 class="price"> $2001 - $3200</h4>
                            </div>
                            <ul class="features">
                                <li class="true">2× Points</li>                              
                            </ul>                       
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
        <section class="tf-section section-work">
                <div class="container">
                    <div class="row">   
                        <div class="col-md-12 ">
                            <div class="tf-heading mb-5 wow fadeInUp text-center">
                                <h2 class="heading"> HOW TO <span> Boltq  </span>WORK</h2>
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
                                 <p class="title">{{ __('common.feature_transparent_text') }</p>
 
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
    // CYBERNETIC STEPS HUD CROSSFADE UPDATES
    // ==========================================
    const stepNodes = document.querySelectorAll('.step-node');
    const hudNodeCode = document.getElementById('hud-node-code');
    const hudTitle = document.getElementById('hud-title');
    const hudDesc = document.getElementById('hud-desc');
    
    const defaultCode = "NODE_00";
    const defaultTitle = "{{ __('common.fuel_gameplay') }}";
    const defaultDesc = "{{ __('common.instant_recharge') }}";
    
    if (stepNodes.length > 0 && hudTitle) {
        stepNodes.forEach((node) => {
            node.addEventListener('mouseenter', () => {
                const code = node.getAttribute('data-code');
                const title = node.getAttribute('data-title');
                const desc = node.getAttribute('data-desc');
                
                const monitor = document.querySelector('.console-screen-card');
                if (monitor) {
                    monitor.classList.add('glitch-active');
                    setTimeout(() => {
                        monitor.classList.remove('glitch-active');
                    }, 300);
                }
                
                if (hudNodeCode) hudNodeCode.textContent = code;
                hudTitle.textContent = title;
                hudDesc.textContent = desc;
            });
            
            node.addEventListener('mouseleave', () => {
                if (hudNodeCode) hudNodeCode.textContent = defaultCode;
                hudTitle.textContent = defaultTitle;
                hudDesc.textContent = defaultDesc;
            });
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
            
            activeIndex = (index + 4) % 4;
            const angle = -activeIndex * 90;
            cylinder.style.transform = `rotateY(${angle}deg)`;
            
            cylinderCards.forEach((card, i) => {
                if (i === activeIndex) {
                    card.classList.add('front-active');
                } else {
                    card.classList.remove('front-active');
                }
            });
            
            cylinderDots.forEach((dot, i) => {
                if (i === activeIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
            
            setTimeout(() => {
                isTransitioning = false;
            }, 800);
        }
        
        rotateCylinder(0);
        
        $(window).on('scroll', function() {
            if ($(window).width() <= 768) return;
            
            const sec = $('.pricing-section');
            if (sec.length === 0) return;
            
            const scrollTop = $(window).scrollTop();
            const secTop = sec.offset().top;
            const secHeight = sec.outerHeight();
            const windowHeight = $(window).height();
            
            if (scrollTop + windowHeight > secTop + 100 && scrollTop < secTop + secHeight - 100) {
                const scrollInside = scrollTop + windowHeight / 2 - secTop;
                const ratio = Math.max(0, Math.min(1, scrollInside / secHeight));
                const targetIndex = Math.min(3, Math.floor(ratio * 4));
                if (targetIndex !== activeIndex) {
                    rotateCylinder(targetIndex);
                }
            }
        });
        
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
        
        cylinderDots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                rotateCylinder(idx);
            });
        });
    }

});
            </script>

            
            
           
        @endpush('scripts')
