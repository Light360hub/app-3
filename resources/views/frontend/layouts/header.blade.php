<!-- ==========Header Section Starts Here========== -->
<header class="header-section style2">
            <div class="header-menu-part">  
            <div class="header-bottom d-flex flex-wrap justify-content-between align-items-center">             
              <div class="container pe-0">
               <div class="row justify-content-center"> 
                <div class="col-xl-2 col-lg-2 col-sm-12">     
                  <div class="brand-logo d-none d-lg-inline-block">
                    <div class="logo text-center">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/images/logo/logo.png') }}" alt="logo">
                        </a>
                    </div>
                  </div>
                </div>
               <div class="col-xl-9 col-lg-9 col-sm-12">   
                <div class="header-wrapper justify-content-center">
                    <div class="mobile-logo d-lg-none">
                        <a href="{{ route('home') }}"><img src="{{ asset('assets/images/logo/logo.png') }}" alt="logo"></a>
                    </div>
                    <div class="menu-area">
                        <ul class="menu">
                            <li class="menu-item-has-children"><a href="{{ route('home') }}">{{ __('common.home')}}</a></li>                    
                            <li class="menu-item-has-children"><a href="{{ route('pages', 'about-us') }}">{{ __('common.about')}}</a></li>
                            <li class="menu-item-has-children">
                                
                                <a href="javascript:void(0)" class="darr">{{ __('common.our_games')}}</a>
                                
                                <ul class="submenu game_ulst">
                                @php $categories = Helper::productCategoryList("all"); @endphp
                                @foreach($categories->where('status','active') as $cat_info)
                                    <li><a href="{{ route('product-cat', $cat_info->slug) }}">{{ $cat_info->title }}</a></li>
                                @endforeach
                            </ul>
                            </li>    
                            <!--
                            <li>
                                <a href="{{ route('cat-list', 'PC') }}">PC games</a>
                            </li>                                        
                            -->
                            <!--<li><a href="{{ route('contact') }}">{{ __('common.contact') }}</a></li>-->
                            <li class="menu-item-has-children">
                                <a class="darr">
                                @php
                                    if(session('currency') == 'HKD') {
                                        print "$ HKD";
                                    }
                                    elseif(session('currency') == 'JPY') {
                                        print "¥ JPY";
                                    }
                                   else {                                        
                                        print "$ USD";
                                    } 
                   @endphp  
                 
                                </a>
                                
                                <ul class="submenu">
                               <li><a href="{{ route('change.currency', 'JPY') }}" class="dropdown-item">¥ JPY</a></li>
                                    <li><a href="{{ route('change.currency', 'USD') }}" class="dropdown-item">$ USD</a></li>
                                    <!-- <li><a href="{{ route('change.currency', 'HKD') }}" class="dropdown-item">$ HKD</a></li> -->
                            </ul>
                            </li>
                      
                         <li class="menu-item-has-children">
                            <a href="javascript:void(0)" class="darr">   
                             @php
                                if(session('app_locale') == 'ja') {
                  print '<img src="'.url('assets/img/japan.png').'" class=" flag-image"> '.__('common.japanese');
                                }
                                else {
print '<img src="'.url('assets/img/united-kingdom.png').'" class=" flag-image"> ' . __('common.english');
                           
                                }
                            @endphp 
                          
                             </a> 
                              <ul class="submenu">
                                 <li><a href="{{ route('change.language', 'en') }}" class="dropdown-item"> <img src="{{ asset('assets/img/united-kingdom.png')}}" class="me-2"> {{ __('common.english') }}</a></li>
                                 <li><a href="{{ route('change.language', 'ja') }}" class="dropdown-item"> <img src="{{ asset('assets/img/japan.png')}}" class="me-2"> {{ __('common.japanese') }}</a></li>                                   
                              </ul>
                            </li>
                           <li class="menu-item-has-children">
                                <a href="javascript:void(0)" class="darr"> {{ __('common.my_account') }} </a> 
                              <ul class="submenu">
                                 @auth
                                                <li><a href="{{ route('user') }}" class="dropdown-item"> {{ __('common.my_account') }} </a></li>
                                                <li><a href="{{ route('user.logout') }}" class="dropdown-item">{{ __('common.logout') }}</a></li>
                                            @else
                                                <li><a href="{{ route('login.form') }}" class="dropdown-item">{{ __('common.log_in') }}</a></li>
                                                <li><a href="{{ route('register.form') }}" class="dropdown-item">{{ __('common.sign_up') }}</a></li>
                                            @endauth
                                                                
                              </ul>
                            </li>
                            @auth
    @php
        $points = DB::table('users')
            ->where('id', auth()->id())
            ->value('points');
    @endphp

    <li>
        <a href="javascript:void(0)">
            <span>{{ __('common.credits') }}: <b class="dash-epnt1">{{ $points }}</b></span>
        </a>
    </li>
@endauth


  
                        </ul>
                    
        



                       <!-- <div class="ms-auto">
                        @auth
                            <a href="{{ route('user') }}" class="default-button colorbtn1"><i class="icofont-user"></i> <span>{{Auth::user()->name}}</span> </a>
                            <a href="{{ route('user.logout') }}" class="default-button colorbtn1"><i class="icofont-users"></i> <span>{{ __('common.logout') }}</span></a>
                        @else
                            <a href="{{ route('login.form') }}" class="default-button colorbtn1"><i class="icofont-user"></i> <span>{{ __('common.log_in') }}</span> </a>
                            <a href="{{ route('register.form') }}" class="default-button colorbtn1"><i class="icofont-users"></i> <span>{{ __('common.sign_up') }}</span></a>
                        @endauth
                        </div>-->
                        <!-- toggle icons -->
                        <div class="header-bar d-lg-none">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                        <div class="ellepsis-bar d-lg-none">
                            <i class="icofont-info-square"></i>
                        </div>
                     </div>
                    </div>
                   </div>
                   <!--end grid section -->
                   <div class="col-xl-1 col-lg-1 col-sm-12">
                     <div class="cart-ninfo position-relative">
                              <i class="icofont-cart-alt "></i>   
                                @if(Helper::getAllProductFromCart())
                                <b class="cart_info">{{ Helper::totalCartQuantity() }}</b>
                                @else
                                <b class="cart_info">0</b>
                                @endif
                            </div>
                        </div>
                          
                    </div>
                </div> 
                <!-- end row section-->
            </div>
          </div>  
     
    </div>
</header>
<!-- ==========Header Section Ends Here========== -->
<!-- Cart Sidebar -->
<div class="cartfix-area">
    <div class="cartcanvas__info">

        {{-- Header --}}
        <div class="bq-cart__header">
            <div class="bq-cart__title-block">
                <i class="icofont-cart-alt bq-cart__icon"></i>
                <span class="bq-cart__title">{{ __('common.shopping_cart') }}</span>
                @if(Helper::cartCount())
                <span class="bq-cart__badge">{{ Helper::totalCartQuantity() }}</span>
                @endif
            </div>
            <button class="cartcanvas__close bq-cart__close" aria-label="Close cart">
                <i class="icofont-close"></i>
            </button>
        </div>
        <div class="bq-cart__sweep"></div>

        {{-- Body --}}
        <div class="bq-cart__body">
            @if(Helper::cartCount())
            <ul class="bq-cart__list">
                @foreach(Helper::getAllProductFromCart() as $key => $cart)
                @if(isset($cart->product['id']) && $cart->product['id'] > 6)
                    @php
                        $product_detail = App\Models\Product::getProductBySlug($cart->product->slug);
                        $a = $cart['price'] - $product_detail->price;
                        $hours = $a / 20; $basic = $product_detail->price; $perhour = 20;
                    @endphp
                    <li class="bq-cart__item">
                        <div class="bq-cart__item-info">
                            <a href="{{ route('product-detail', $cart->product->slug) }}" class="bq-cart__item-name">{{ $cart->product['title'] }}</a>
                            @if($a > 0)
                            <p class="bq-cart__item-base">{{ number_format($basic, 0) }} pts base</p>
                            <div class="bq-cart__hours-tag">
                                <span>{{ $hours }} {{ __('common.hours') }}</span>
                                <span class="bq-cart__hours-formula">( {{ $hours }} × {{ number_format($perhour, 0) }} )</span>
                                <a href="{{ route('trainingdelete', $cart->id) }}" class="bq-cart__rm-train"><i class="icofont-close"></i></a>
                            </div>
                            @endif
                            <p class="bq-cart__item-price">{{ number_format($cart['price'], 0) }} <span>PTS</span></p>
                        </div>
                        <a href="{{ route('cart-delete', $cart->id) }}" class="bq-cart__delete" title="Remove"><i class="icofont-trash"></i></a>
                    </li>
                @else
                    @php
                        $user_id = auth()->check() ? auth()->id() : session('guest');
                        $points = App\Models\Cart::where('user_id', $user_id)->where('order_id', null)->pluck('points')->first();
                    @endphp
                    <li class="bq-cart__item">
                        <div class="bq-cart__item-info">
                            <a href="{{ route('product-detail', $cart->product->slug) }}" class="bq-cart__item-name">{{ $points . ' ' . $cart->product['title'] }}</a>
                            <p class="bq-cart__item-price">{{ Helper::getCurrencySymbol(session('currency')) }} {{ number_format($cart['price'], session('currency') == 'JPY' ? 0 : 2) }}</p>
                        </div>
                        <a href="{{ route('cart-delete', $cart->id) }}" class="bq-cart__delete" title="Remove"><i class="icofont-trash"></i></a>
                    </li>
                @endif
                @endforeach
            </ul>
            @else
            <div class="bq-cart__empty">
                <i class="icofont-cart-alt"></i>
                <p>{{ __('common.no_cart_available') }}</p>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        @if(Helper::cartCount())
        @php $total_amount = Helper::totalCartPrice(); @endphp
        <div class="bq-cart__footer">
            <div class="bq-cart__total-row">
                <span class="bq-cart__total-label">{{ __('common.total') }}</span>
                @if(isset($cart->product['id']) && $cart->product['id'] > 6)
                <span class="bq-cart__total-value">{{ number_format($total_amount, 0) }} PTS</span>
                @else
                <span class="bq-cart__total-value">{{ Helper::getCurrencySymbol(session('currency')) }} {{ number_format($total_amount, session('currency') == 'JPY' ? 0 : 2) }}</span>
                @endif
            </div>
            <div class="bq-cart__actions">
                @if(isset($cart->product['id']) && $cart->product['id'] > 6)
                <a href="{{ route('gamecart') }}" class="bq-cart__btn bq-cart__btn--primary">{{ __('common.redeem_cart') }}</a>
                @else
                <a href="{{ route('cart') }}" class="bq-cart__btn bq-cart__btn--ghost">{{ __('common.view_cart') }}</a>
                <a href="{{ route('checkout') }}" class="bq-cart__btn bq-cart__btn--primary">{{ __('common.checkout') }}</a>
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
<!-- Offcanvas Overlay -->
<div class="offcanvas__overlay"></div>