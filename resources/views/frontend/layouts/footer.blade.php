<!-- ================ footer Section start Here =============== -->
    <footer class="footer-section">             
        <div class="footer-middle pt-5 pb-3" >
            <div class="container">
               <div class="row m-0">
                  <div class="col-12">
                     <div class="footer__newsletter aos-init aos-animate" data-aos="fade-up" data-aos-duration="600" >
                        <div class="row align-items-center gutter-24">
                           <div class="col-12 col-lg-6">
                              <div class="footer__newsletter-content">
                                    <h3>{{ __('common.newsletter') }}</h3>  
                                       <p class="mb-0">{{ __('common.community_leaders') }}</p>
                                            <p class="success_message" style="color:#fff;">{{ __('common.subscribing') }} </p>
                           </div>
</div>
                           <div class="col-12 col-lg-6 col-xl-5 offset-xl-1">
                              <div class="footer__newsletter-form">
                                  <form id="news-form">
                                       <input type="email" class="form-control" name="email" placeholder="{{ __('common.enter_email') }}" required >
                                    <button type="submit" aria-label="subscribe to our newsletter" title="subscribe to our newsletter"> <i class="icofont-paper-plane"></i>

                                    </button>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            
               <!-- end footer newsletter -->  
                <div class="row m-0 mt-5 mb-5">
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-middle-item-wrapper">
                            <div class="footer-middle-item mb-3">
                                <a href="{{route('home')}}">  
                                    <img src="{{ asset('assets/images/logo/logo.png') }}" alt="logo">
                                </a>
                            </div>
                        </div>
                         <div class="col-12">
                        <div class="footer-top-item lab-item">
                            <div class="lab-inner" style="display: -webkit-inline-box;">
                                <div class="lab-thumb">                                   
                                   <i class="icofont-company"></i>
                                </div>
                                <div class="lab-content" style="padding-top: 10px;">
                                    <span> {{ __('common.company_name') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                         <div class="col-12 mt-20">
                        <div class="footer-top-item lab-item">
                            <div class="lab-inner" style="display: -webkit-inline-box;">
                                <div class="lab-thumb">
                                      <i class="icofont-email"></i>
                                </div>
                                <div class="lab-content" style="padding-top: 10px;">
                                    <span> {{ __('common.company_email') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 mt-20">
                        <div class="footer-top-item lab-item">
                            <div class="lab-inner" style="display: -webkit-inline-box;">
                                <div class="lab-thumb">
                                 <i class="icofont-address-book"></i>
                                </div>
                                <div class="lab-content">
                                    <span > {{ __('common.company_address') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-12 ">
                        <div class="footer-middle-item-wrapper">
                            <div class="footer-middle-item mb-lg-0">
                                <div class="fm-item-title">
                                    <h3 >{{ __('common.quick_links') }}</h3>
                                </div>
                                <ul>
                                  <!-- <li><a href="{{ route('home') }}"> <i class="icofont-caret-right"></i> {{ __('common.home') }}</a></li> -->
                                   <li><a href="{{ route('pages', 'about-us') }}"> <i class="icofont-caret-right"></i> {{ __('common.about') }}</a></li>
                                   <li><a href="{{ route('contact') }}"> <i class="icofont-caret-right"></i> {{ __('common.contact') }}</a></li>
                                     <li><a href="{{route('pages','terms-conditions')}}"> <i class="icofont-caret-right"></i> 
                                        {{ __('common.terms_policy') }}</a></li> 
                                         <li><a href="{{route('pages','privacy-policy')}}"> <i class="icofont-caret-right"></i>  {{ __('common.privacy_policy') }}</a></li>
                                         <li><a href="{{route('pages','delivery-policy')}}"> 
                                                   <i class="icofont-caret-right"></i>  {{ __('common.delivery_policy') }}</a></li>  
                                    <li><a href="{{route('pages','refund-policy')}}">  <i class="icofont-caret-right"></i> {{ __('common.refund_policy') }}</a>
                                            </li> 
                                    
                                   
                                            
                                          
                                    
                                         
                                  </ul>
                               
                            </div>
                        </div>
                    
                    </div>
                    <div class="col-lg-4 col-md-6 col-12">
                        <div class="footer-middle-item-wrapper">
                             <p>©  {{ date('Y') }}  <a href="{{route('home')}}">{{ __('common.company_name') }}</a>.<br> {{ __('common.all_right_reserved') }}     </p> 
                               <img src="{{ asset('assets/img/payment/payment.png') }}">
                        </div>
                    </div>
                </div>
                 
                </div>     
            </div>
             <div class="footer-bottom-content pt-3">
                    <div class="container">
                       
                           
                        </div>
                    </div>
        </div>       
    </footer>
    <style>
            .success_message {
            display: none;
            color: #000000;
            margin-top: 10px;
            }
            .success_message.show {
            display: block;
            }

        </style>
    <!-- ================ footer Section end Here =============== -->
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
    e.preventDefault(); // Prevent page reload

    $(".success_message").addClass("show");

    // Fade out after 3 seconds and reset input
    setTimeout(function () {
      $(".success_message").removeClass("show");

      // Clear the input field
      $("#news-form input[type='email']").val("");
    }, 5000);
  });
});
    setTimeout(function() {   
     $('.alert').slideUp();    
	}, 5000);
	</script>
      <script>
        $(function()
        {
          $(".btn-buy").hover(
            function()
            {
                $(this).addClass('buyhv');
            },
            function()
            {
                $(this).removeClass('buyhv');
            }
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
        // initialSlide: 2,
        loop: false,
        navigation: {
            nextEl: '.next',
            prevEl: '.prev'
        },
        // mousewheel: {
        //     // invert: false
        // },
        on: {
            init: function(){
                var index = this.activeIndex;

                var target = $('.product-slider__item').eq(index).data('target');

                console.log(target);

                $('.product-img__item').removeClass('active');
                $('.product-img__item#'+ target).addClass('active');
            }
        }

    });

    swiper.on('slideChange', function () {
        var index = this.activeIndex;

        var target = $('.product-slider__item').eq(index).data('target');

        console.log(target);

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