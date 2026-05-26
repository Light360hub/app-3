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
  {{-- SVG filter: strips white background from the ninja PNG at render-time --}}
  <svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
    <filter id="remove-white-bg" color-interpolation-filters="sRGB">
      <feColorMatrix type="matrix"
        values="1 0 0 0 0
                0 1 0 0 0
                0 0 1 0 0
               -3 0 0 0 3"/>
    </filter>
  </svg>
  <!-- Dynamic Cyber Ninja Overlay Element -->
  <div id="cyber-ninja" class="cyber-ninja-container">
     <img src="{{ asset('assets/images/cyber_ninja_avatar.png') }}" class="ninja-image" alt="Cyber Ninja">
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
    </div>
  </a>    
 </div>
@endforeach
</div>
</div>
</div>
</section>

 <section class="popin-up">
    <div class="popin-scan-line" aria-hidden="true"></div>
    <div class="container">
        <div class="popin-inner">
            <span class="popin-badge" aria-hidden="true">!</span>
            <p style="color:#97F312;">{{ __('common.points_disclaimer') }}</p>
        </div>
    </div>
</section>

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
                        <div class="screen-body">
                            <h3 class="screen-title" id="hud-title">{{ __('common.fuel_gameplay') }}</h3>
                            <p class="screen-desc" id="hud-desc">{{ __('common.instant_recharge') }}</p>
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
            <div class="tier-cards-grid">

                <!-- Tier I -->
                <div class="tier-face tier-1">
                    <div class="tier-inner">
                        <div class="tier-badge-wrap">
                            <span class="tier-roman">I</span>
                            <span class="tier-name">{{ __('common.bonus_standard') }}</span>
                        </div>
                        <div class="tier-mult-display">
                            <span class="mult-num">1</span><span class="mult-x">x</span>
                        </div>
                        <div class="tier-range-label">{{ __('common.1x_points') }}</div>
                        <div class="tier-price-range">
                            {{ session('currency') === 'JPY' ? '¥1 – ¥100,000' : '$1 – $600' }}
                        </div>
                        <div class="tier-power-bar">
                            <div class="tier-power-fill" data-width="20"></div>
                        </div>
                        <div class="tier-power-label">POWER LEVEL ▸ 20%</div>
                    </div>
                </div>

                <!-- Tier II -->
                <div class="tier-face tier-2">
                    <div class="tier-inner">
                        <div class="tier-badge-wrap">
                            <span class="tier-roman">II</span>
                            <span class="tier-name">{{ __('common.bonus_50_extra') }}</span>
                        </div>
                        <div class="tier-mult-display">
                            <span class="mult-num">1.5</span><span class="mult-x">x</span>
                        </div>
                        <div class="tier-range-label">{{ __('common.1.5x_points') }}</div>
                        <div class="tier-price-range">
                            {{ session('currency') === 'JPY' ? '¥100,001 – ¥300,000' : '$601 – $2,000' }}
                        </div>
                        <div class="tier-power-bar">
                            <div class="tier-power-fill" data-width="40"></div>
                        </div>
                        <div class="tier-power-label">POWER LEVEL ▸ 40%</div>
                    </div>
                </div>

                <!-- Tier III -->
                <div class="tier-face tier-3">
                    <div class="tier-inner">
                        <div class="tier-badge-wrap">
                            <span class="tier-roman">III</span>
                            <span class="tier-name">{{ __('common.bonus_100_extra') }}</span>
                        </div>
                        <div class="tier-mult-display">
                            <span class="mult-num">2</span><span class="mult-x">x</span>
                        </div>
                        <div class="tier-range-label">{{ __('common.2x_points') }}</div>
                        <div class="tier-price-range">
                            {{ session('currency') === 'JPY' ? '¥300,001 – ¥500,000' : '$2,001 – $3,200' }}
                        </div>
                        <div class="tier-power-bar">
                            <div class="tier-power-fill" data-width="65"></div>
                        </div>
                        <div class="tier-power-label">POWER LEVEL ▸ 65%</div>
                    </div>
                </div>

                <!-- Tier IV -->
                <div class="tier-face tier-4">
                    <span class="tier-best-badge">[ BEST DEAL ]</span>
                    <div class="tier-inner">
                        <div class="tier-badge-wrap">
                            <span class="tier-roman">IV</span>
                            <span class="tier-name">{{ __('common.bonus_400_extra') }}</span>
                        </div>
                        <div class="tier-mult-display">
                            <span class="mult-num">5</span><span class="mult-x">x</span>
                        </div>
                        <div class="tier-range-label">{{ __('common.5x_points') }}</div>
                        <div class="tier-price-range">
                            {{ session('currency') === 'JPY' ? '¥500,001+' : '$3,201+' }}
                        </div>
                        <div class="tier-power-bar">
                            <div class="tier-power-fill" data-width="100"></div>
                        </div>
                        <div class="tier-power-label">POWER LEVEL ▸ 100%</div>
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
    // CYBER NINJA — Arc Jump System
    // ==========================================
    const ninja = document.getElementById('cyber-ninja');
    const cards = document.querySelectorAll('.categ-descrptn');

    if (cards.length > 0 && ninja) {
        let currentCardIndex = Math.floor(Math.random() * cards.length);
        let autoJumpTimer = null;
        let isJumping = false;
        let idleTimeout = null;
        let currentPos = { left: 0, top: 0 };

        function getCardPos(card) {
            const container = document.querySelector('.categ-info');
            const cRect = container.getBoundingClientRect();
            const kRect = card.getBoundingClientRect();
            return {
                left: kRect.left - cRect.left + kRect.width / 2 - 40,
                top:  kRect.top  - cRect.top  - 76
            };
        }

        function setCardGlow(card) {
            cards.forEach(c => c.classList.remove('ninja-active-card'));
            if (card) card.classList.add('ninja-active-card');
        }

        function goIdle() {
            ninja.classList.remove('landed');
            ninja.classList.add('idle');
        }

        function animateArc(startPos, endPos, onDone) {
            const DURATION = 820;
            const dx = endPos.left - startPos.left;
            const dy = endPos.top  - startPos.top;
            const arcH = Math.max(55, Math.abs(dx) * 0.38);
            const t0 = performance.now();

            ninja.classList.remove('idle', 'landed');
            ninja.classList.add('mid-air');

            function step(now) {
                const raw = Math.min((now - t0) / DURATION, 1);
                // cubic ease-in-out
                const p = raw < 0.5
                    ? 4 * raw * raw * raw
                    : 1 - Math.pow(-2 * raw + 2, 3) / 2;

                const left = startPos.left + dx * p;
                const top  = startPos.top  + dy * p - arcH * Math.sin(raw * Math.PI);

                ninja.style.left = left + 'px';
                ninja.style.top  = top  + 'px';

                if (raw < 1) {
                    requestAnimationFrame(step);
                } else {
                    ninja.style.left = endPos.left + 'px';
                    ninja.style.top  = endPos.top  + 'px';
                    currentPos = { ...endPos };
                    ninja.classList.remove('mid-air');
                    ninja.classList.add('landed');
                    if (idleTimeout) clearTimeout(idleTimeout);
                    idleTimeout = setTimeout(goIdle, 440);
                    onDone();
                }
            }
            requestAnimationFrame(step);
        }

        function jumpToCard(targetCard, index) {
            if (index === currentCardIndex || isJumping) return;
            isJumping = true;
            setCardGlow(null);
            const start = { ...currentPos };
            const end   = getCardPos(targetCard);

            animateArc(start, end, () => {
                currentCardIndex = index;
                isJumping = false;
                setCardGlow(targetCard);
            });
        }

        function jumpToNext() {
            if (isJumping) return;
            let next = Math.floor(Math.random() * cards.length);
            let tries = 0;
            while (next === currentCardIndex && cards.length > 1 && tries++ < 10) {
                next = Math.floor(Math.random() * cards.length);
            }
            jumpToCard(cards[next], next);
        }

        // Initial placement
        currentPos = getCardPos(cards[currentCardIndex]);
        ninja.style.left = currentPos.left + 'px';
        ninja.style.top  = currentPos.top  + 'px';
        setTimeout(() => {
            ninja.classList.add('active', 'landed');
            setCardGlow(cards[currentCardIndex]);
            idleTimeout = setTimeout(goIdle, 440);
        }, 220);

        autoJumpTimer = setInterval(jumpToNext, 4800);

        cards.forEach((card, idx) => {
            card.addEventListener('mouseenter', () => {
                if (autoJumpTimer) { clearInterval(autoJumpTimer); autoJumpTimer = null; }
                jumpToCard(card, idx);
            });
            card.addEventListener('mouseleave', () => {
                if (!autoJumpTimer) autoJumpTimer = setInterval(jumpToNext, 4800);
            });
        });

        window.addEventListener('resize', () => {
            if (!isJumping) {
                currentPos = getCardPos(cards[currentCardIndex]);
                ninja.style.left = currentPos.left + 'px';
                ninja.style.top  = currentPos.top  + 'px';
            }
        });
    }

    // ==========================================
    // CYBERNETIC STEPS HUD CROSSFADE UPDATES
    // ==========================================
    const stepNodes = document.querySelectorAll('.step-node');
    const hudTitle = document.getElementById('hud-title');
    const hudDesc = document.getElementById('hud-desc');

    const defaultTitle = "{{ __('common.fuel_gameplay') }}";
    const defaultDesc = "{{ __('common.instant_recharge') }}";

    if (stepNodes.length > 0 && hudTitle) {
        stepNodes.forEach((node) => {
            node.addEventListener('mouseenter', () => {
                const monitor = document.querySelector('.console-screen-card');
                if (monitor) {
                    monitor.classList.add('glitch-active');
                    setTimeout(() => monitor.classList.remove('glitch-active'), 300);
                }
                hudTitle.textContent = node.getAttribute('data-title');
                hudDesc.textContent = node.getAttribute('data-desc');
            });
            node.addEventListener('mouseleave', () => {
                hudTitle.textContent = defaultTitle;
                hudDesc.textContent = defaultDesc;
            });
        });
    }

    // Power bar animate on entry
    const tierFills = document.querySelectorAll('.tier-power-fill');
    const tierSection = document.querySelector('.pricing-section');
    if (tierFills.length > 0 && tierSection) {
        let tierAnimated = false;
        new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting && !tierAnimated) {
                    tierAnimated = true;
                    tierFills.forEach(f => { f.style.width = f.getAttribute('data-width') + '%'; });
                }
            });
        }, { threshold: 0.2 }).observe(tierSection);
    }

});
</script>


            
            
           
        @endpush('scripts')
