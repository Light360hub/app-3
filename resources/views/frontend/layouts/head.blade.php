    <!-- Meta Tag -->
    <!--@yield('meta')-->
    <!-- Title Tag  -->
    <meta charset="utf-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index, follow" />
    <title>@yield('title','Bolt Q – High-Speed Gaming Boost & Skill Training')</title>
    <meta name="description" content="@yield('meta_description','Bolt Q offers rapid boosting, competitive rank upgrades and performance coaching for gamers seeking instant improvement and advantage.')">
    <meta name="keywords" content="@yield('fast game boost, rank upgrades, esports coaching, gaming services')">
    <!-- site favicon -->
	<link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">
	<!-- Place favicon.ico in the root directory -->

	<!-- All stylesheet and icons css  -->
	<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/icofont.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/swiper.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/lightcase.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ url('assets/css/style3.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/futuristic-header.css') }}">
    <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
    @stack('styles')
    <!-- Open Graph / Facebook Meta Tags -->
 <meta property="og:title" content="Bolt Q – High-Speed Gaming Boost & Skill Training">
 <meta property="og:description" content="Turbocharge your gameplay with Bolt Q’s expert gaming solutions.">
<meta property="og:type" content="website">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:image" content="{{ asset('storage/photos/category/40.webp') }}">
<meta property="og:site_name" content="Boltq">
<meta property="og:locale" content="en_US">
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-F28RFMC5YF"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-F28RFMC5YF');
</script>
<style>
        .cookiesBtn,#cookies-policy .cookiesBtn__link {
               
    cursor: pointer;
    display: block;
    font: inherit;
    font-size:14px;
    font-weight: 600;
    /* line-height: 1em; */
    margin: 0;
    overflow: hidden;
    /* padding: .86em 1em; */
    text-align: center;
    text-decoration: none;
    text-overflow: ellipsis;
    transition: opacity .2s 
ease-out;
     white-space: normal !important;;
    width: 100%;
    text-transform: uppercase;
    border: 1px solid #1698bb  !important;
    background-color: #1698bb  !important;
    color: #fff !important;
    padding:10px 2px !important;
    border-radius: 6px;
    transition: .5s;
    font-family: 'Rajdhani', sans-serif !important;
    font-weight: 600;
    
        }
        
        #cookies-policy .cookies__alert {
            border: 3px solid #1698bb  !important;
        }
    #cookies-policy .cookies__title {
        color:  #273648  !important;
        text-align: center;
    font-size: 16px;
    }
    </style>
    
    @cookieconsentscripts
 @cookieconsentview

