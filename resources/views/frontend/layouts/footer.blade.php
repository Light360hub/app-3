<!-- ================ Footer =============== -->
<footer class="bq-footer">

    <div class="bq-footer__glow-line" aria-hidden="true"></div>

    {{-- Newsletter band --}}
    <div class="bq-footer__newsletter-band">
        <div class="container">
            <div class="bq-nl-inner">
                <div class="bq-nl-left">
                    <h3 class="bq-nl-title">{{ __('common.newsletter') }}</h3>
                    <p class="bq-nl-desc">{{ __('common.community_leaders') }}</p>
                    <p class="success_message bq-nl-success">{{ __('common.subscribing') }}</p>
                </div>
                <div class="bq-nl-right">
                    <form id="news-form" class="bq-nl-form" novalidate>
                        <div class="bq-nl-field">
                            <input type="email" name="email" class="bq-nl-input"
                                   placeholder="{{ __('common.enter_email') }}" required>
                            <button type="submit" class="bq-nl-btn" aria-label="Subscribe">
                                <span>TRANSMIT</span>
                                <i class="icofont-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Main body --}}
    <div class="bq-footer__body">
        <div class="container">
            <div class="bq-footer__grid">

                {{-- Brand + contact --}}
                <div class="bq-fcol bq-fcol--brand">
                    <a href="{{ route('home') }}" class="bq-flogo">
                        <img src="{{ asset('assets/images/logo/logo.png') }}" alt="Bolt Q logo">
                    </a>
                    <div class="bq-fcontact">
                        <div class="bq-fcontact-item">
                            <span class="bq-fcontact-icon"><i class="icofont-company"></i></span>
                            <span class="bq-fcontact-text">{{ __('common.company_name') }}</span>
                        </div>
                        <div class="bq-fcontact-item">
                            <span class="bq-fcontact-icon"><i class="icofont-email"></i></span>
                            <span class="bq-fcontact-text">{{ __('common.company_email') }}</span>
                        </div>
                        <div class="bq-fcontact-item">
                            <span class="bq-fcontact-icon"><i class="icofont-address-book"></i></span>
                            <span class="bq-fcontact-text">{{ __('common.company_address') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Quick links --}}
                <div class="bq-fcol bq-fcol--links">
                    <h4 class="bq-fcol-title">{{ __('common.quick_links') }}</h4>
                    <ul class="bq-flinks">
                        <li><a href="{{ route('pages', 'about-us') }}">{{ __('common.about') }}</a></li>
                        <li><a href="{{ route('contact') }}">{{ __('common.contact') }}</a></li>
                        <li><a href="{{ route('pages','terms-conditions') }}">{{ __('common.terms_policy') }}</a></li>
                        <li><a href="{{ route('pages','privacy-policy') }}">{{ __('common.privacy_policy') }}</a></li>
                        <li><a href="{{ route('pages','delivery-policy') }}">{{ __('common.delivery_policy') }}</a></li>
                        <li><a href="{{ route('pages','refund-policy') }}">{{ __('common.refund_policy') }}</a></li>
                    </ul>
                </div>

                {{-- Payment + legal --}}
                <div class="bq-fcol bq-fcol--legal">
                    <h4 class="bq-fcol-title">PAYMENT</h4>
                    <img src="{{ asset('assets/img/payment/payment.png') }}" alt="Accepted payment methods" class="bq-payment-img">
                    <p class="bq-copyright">
                        &copy; {{ date('Y') }}&nbsp;<a href="{{ route('home') }}">{{ __('common.company_name') }}</a><br>
                        {{ __('common.all_right_reserved') }}
                    </p>
                </div>

            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="bq-footer__bottom">
        <div class="container">
            <div class="bq-footer__bottom-inner">
                <span class="bq-footer__bottom-tag">[ SYS_v2.0 // BOLT_Q ]</span>
                <span class="bq-footer__bottom-copy">&copy; {{ date('Y') }} {{ __('common.company_name') }} &mdash; ALL RIGHTS RESERVED</span>
                <span class="bq-footer__bottom-status">
                    <span class="bq-status-dot"></span> SECURE CONNECTION
                </span>
            </div>
        </div>
    </div>

</footer>

<style>
/* ─────────────────────────────────────────
   BoltQ Footer — Futuristic Theme
───────────────────────────────────────── */
.bq-footer {
    background: #08050e;
    position: relative;
    overflow: hidden;
    font-family: 'Outfit', sans-serif;
}
.bq-footer::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,0.013) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.013) 1px, transparent 1px);
    background-size: 30px 30px;
    pointer-events: none;
    z-index: 0;
}

/* Top glow divider */
.bq-footer__glow-line {
    height: 1px;
    position: relative;
    z-index: 1;
    background: linear-gradient(90deg,
        transparent 0%,
        rgba(139,92,246,0) 8%,
        #8b5cf6 35%,
        #00f2fe 50%,
        #8b5cf6 65%,
        rgba(139,92,246,0) 92%,
        transparent 100%);
    box-shadow: 0 0 14px rgba(0,242,254,0.35);
}

/* ── Newsletter Band ── */
.bq-footer__newsletter-band {
    position: relative;
    z-index: 1;
    padding: 52px 0;
    border-bottom: 1px solid rgba(139,92,246,0.14);
}
.bq-nl-inner {
    display: flex;
    align-items: center;
    gap: 40px;
    background: linear-gradient(135deg, rgba(139,92,246,0.09) 0%, rgba(0,242,254,0.05) 100%);
    border: 1px solid rgba(139,92,246,0.28);
    border-radius: 18px;
    padding: 38px 48px;
    box-shadow: 0 0 50px rgba(139,92,246,0.07), inset 0 1px 0 rgba(255,255,255,0.04);
    position: relative;
    overflow: hidden;
}
.bq-nl-inner::before {
    content: '';
    position: absolute;
    top: 0; left: -100%; right: 0; height: 1px;
    width: 200%;
    background: linear-gradient(90deg, transparent, #00f2fe 50%, transparent);
    animation: nlSweep 4s linear infinite;
}
@keyframes nlSweep {
    0%   { transform: translateX(-50%); }
    100% { transform: translateX(0%); }
}
.bq-nl-left  { flex: 1; }
.bq-nl-badge {
    display: inline-block;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase;
    color: #00f2fe; opacity: 0.65;
    margin-bottom: 10px;
}
.bq-nl-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.55rem; font-weight: 800;
    color: #fff; letter-spacing: 2px;
    text-transform: uppercase; margin: 0 0 8px;
    text-shadow: 0 0 24px rgba(139,92,246,0.45);
}
.bq-nl-desc {
    font-size: 14px;
    color: rgba(226,232,240,0.48);
    margin: 0;
}
.bq-nl-success {
    display: none;
    font-size: 13px;
    color: #00f2fe;
    margin-top: 8px;
    text-shadow: 0 0 10px rgba(0,242,254,0.5);
}
.bq-nl-success.show { display: block !important; }

.bq-nl-right { flex: 0 0 400px; }
.bq-nl-field {
    display: flex;
    background: rgba(4,2,10,0.95);
    border: 1px solid rgba(139,92,246,0.35);
    border-radius: 8px;
    overflow: hidden;
    transition: border-color 0.3s, box-shadow 0.3s;
}
.bq-nl-field:focus-within {
    border-color: rgba(0,242,254,0.6);
    box-shadow: 0 0 0 3px rgba(0,242,254,0.08);
}
.bq-nl-input {
    flex: 1; background: transparent; border: none; outline: none;
    padding: 15px 18px;
    font-family: 'Outfit', sans-serif; font-size: 14px; color: #e2e8f0;
}
.bq-nl-input::placeholder { color: rgba(148,163,184,0.38); }
.bq-nl-btn {
    display: flex; align-items: center; gap: 8px;
    padding: 15px 22px;
    background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
    border: none; color: #fff;
    font-family: 'Rajdhani', sans-serif; font-size: 12px;
    font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
    cursor: pointer; white-space: nowrap;
    transition: background 0.3s, box-shadow 0.3s;
}
.bq-nl-btn:hover {
    background: linear-gradient(135deg, #00f2fe 0%, #8b5cf6 100%);
    box-shadow: 0 0 22px rgba(0,242,254,0.4);
}

/* ── Footer Body ── */
.bq-footer__body {
    position: relative; z-index: 1;
    padding: 60px 0 44px;
}
.bq-footer__grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr 1fr;
    gap: 52px;
}

/* Column title */
.bq-fcol-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 12px; font-weight: 700;
    letter-spacing: 2.5px; color: #fff;
    text-transform: uppercase; margin: 0 0 22px;
    padding-bottom: 14px;
    border-bottom: 1px solid rgba(139,92,246,0.2);
    position: relative;
}
.bq-fcol-title::after {
    content: '';
    position: absolute; bottom: -1px; left: 0;
    width: 36px; height: 1px;
    background: #00f2fe;
    box-shadow: 0 0 6px rgba(0,242,254,0.6);
}

/* Brand col */
.bq-flogo { display: inline-block; margin-bottom: 26px; }
.bq-flogo img { height: 46px; width: auto; }
.bq-fcontact { display: flex; flex-direction: column; gap: 14px; }
.bq-fcontact-item { display: flex; align-items: flex-start; gap: 12px; }
.bq-fcontact-icon {
    flex-shrink: 0; width: 34px; height: 34px;
    display: flex; align-items: center; justify-content: center;
    background: rgba(139,92,246,0.1);
    border: 1px solid rgba(139,92,246,0.22);
    border-radius: 7px;
    color: #00f2fe; font-size: 15px; margin-top: 1px;
    transition: background 0.2s, border-color 0.2s;
}
.bq-fcontact-item:hover .bq-fcontact-icon {
    background: rgba(0,242,254,0.1);
    border-color: rgba(0,242,254,0.35);
}
.bq-fcontact-text {
    font-size: 13px;
    color: rgba(226,232,240,0.48);
    line-height: 1.65;
}

/* Links col */
.bq-flinks { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
.bq-flinks li a {
    font-family: 'Rajdhani', sans-serif;
    font-size: 14px; font-weight: 600;
    letter-spacing: 0.6px; text-transform: uppercase;
    color: rgba(226,232,240,0.48);
    text-decoration: none;
    display: flex; align-items: center; gap: 8px;
    transition: color 0.2s, padding-left 0.2s;
}
.bq-flinks li a::before {
    content: '›';
    color: #8b5cf6; font-size: 17px; line-height: 1;
    transition: color 0.2s;
}
.bq-flinks li a:hover { color: #00f2fe; padding-left: 4px; }
.bq-flinks li a:hover::before { color: #00f2fe; }

/* Legal col */
.bq-payment-img {
    max-width: 100%; height: auto;
    filter: brightness(0.65) contrast(1.1);
    margin-bottom: 22px; display: block;
}
.bq-copyright {
    font-size: 13px;
    color: rgba(226,232,240,0.32);
    line-height: 1.9;
}
.bq-copyright a { color: #00f2fe; text-decoration: none; transition: color 0.2s; }
.bq-copyright a:hover { color: #fff; }

/* ── Bottom Bar ── */
.bq-footer__bottom {
    position: relative; z-index: 1;
    border-top: 1px solid rgba(139,92,246,0.1);
    padding: 18px 0;
}
.bq-footer__bottom-inner {
    display: flex; align-items: center;
    justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.bq-footer__bottom-tag {
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: 2px; text-transform: uppercase;
    color: rgba(139,92,246,0.45);
}
.bq-footer__bottom-copy {
    font-family: 'Outfit', sans-serif;
    font-size: 12px; letter-spacing: 0.5px;
    color: rgba(226,232,240,0.25); text-transform: uppercase;
}
.bq-footer__bottom-status {
    display: flex; align-items: center; gap: 7px;
    font-family: 'Rajdhani', sans-serif;
    font-size: 11px; font-weight: 600;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: rgba(0,242,254,0.4);
}
.bq-status-dot {
    width: 7px; height: 7px; border-radius: 50%;
    background: #00f2fe;
    box-shadow: 0 0 8px rgba(0,242,254,0.85);
    animation: statusPulse 2.2s ease-in-out infinite;
}
@keyframes statusPulse {
    0%, 100% { opacity: 1; box-shadow: 0 0 8px rgba(0,242,254,0.85); }
    50%       { opacity: 0.25; box-shadow: 0 0 2px rgba(0,242,254,0.2); }
}

/* ── Responsive ── */
@media (max-width: 992px) {
    .bq-nl-inner    { flex-direction: column; align-items: flex-start; padding: 28px 24px; gap: 24px; }
    .bq-nl-right    { flex: 0 0 100%; width: 100%; }
    .bq-footer__grid { grid-template-columns: 1fr 1fr; gap: 36px; }
    .bq-fcol--brand  { grid-column: 1 / -1; }
}
@media (max-width: 576px) {
    .bq-footer__grid { grid-template-columns: 1fr; }
    .bq-footer__bottom-inner { justify-content: center; text-align: center; }
    .bq-footer__bottom-tag   { display: none; }
    .bq-nl-inner { padding: 22px 18px; }
}
</style>
<!-- ================ Footer End =============== -->
	<script src="{{ asset('assets/js/vendor/jquery-3.6.0.min.js') }}"></script>
	<script src="{{ asset('assets/js/vendor/modernizr-3.11.2.min.js') }}"></script>
	<script src="{{ asset('assets/js/circularProgressBar.min.js') }}"></script>
	<script src="{{ asset('assets/js/isotope.pkgd.min.js') }}"></script>
	<script src="{{ asset('assets/js/swiper.min.js') }}"></script>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
	<script src="{{ asset('assets/js/lightcase.js') }}"></script>
	<script src="{{ asset('assets/js/waypoints.min.js') }}"></script>
	<script src="{{ asset('assets/js/wow.min.js') }}"></script>
	<script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins.js') }}"></script>
	<script src="{{ asset('assets/js/main.js') }}"></script>
    <script>
$(document).ready(function () {
  $("#news-form").on("submit", function (e) {
    e.preventDefault();
    $(".bq-nl-success").addClass("show");
    setTimeout(function () {
      $(".bq-nl-success").removeClass("show");
      $("#news-form input[type='email']").val("");
    }, 5000);
  });
});
    setTimeout(function() {
     $('.alert').slideUp();
	}, 5000);
	</script>
      <script>
        $(function() {
          $(".btn-buy").hover(
            function() { $(this).addClass('buyhv'); },
            function() { $(this).removeClass('buyhv'); }
          );
        });
        </script>
       <script>
    const slider = document.querySelector('.hslider');

function activate(e) {
  const fitems = document.querySelectorAll('.fitem');
  e.target.matches('.next') && slider.append(fitems[0])
  e.target.matches('.prev') && slider.prepend(fitems[fitems.length-1]);
}

document.addEventListener('click',activate,false);
 var swiper = new Swiper('.product-slider', {
        spaceBetween: 30,
        effect: 'fade',
        loop: false,
        navigation: {
            nextEl: '.next',
            prevEl: '.prev'
        },
        on: {
            init: function(){
                var index = this.activeIndex;
                var target = $('.product-slider__item').eq(index).data('target');
                $('.product-img__item').removeClass('active');
                $('.product-img__item#'+ target).addClass('active');
            }
        }
    });

    swiper.on('slideChange', function () {
        var index = this.activeIndex;
        var target = $('.product-slider__item').eq(index).data('target');
        $('.product-img__item').removeClass('active');
        $('.product-img__item#'+ target).addClass('active');
        if(swiper.isEnd) {
            $('.prev').removeClass('disabled');
            $('.next').addClass('disabled');
        } else {
            $('.next').removeClass('disabled');
        }
        if(swiper.isBeginning) {
            $('.prev').addClass('disabled');
        } else {
            $('.prev').removeClass('disabled');
        }
    });

    $(".js-fav").on("click", function() {
        $(this).find('.heart').toggleClass("is-active");
    });
</script>
</body>
</html>
