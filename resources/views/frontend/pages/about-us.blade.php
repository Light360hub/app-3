@extends('frontend.layouts.master')

@section('title','About Us')

@section('main-content')
<section class="pageheader-section" style="position:relative;overflow:hidden;background:#000;">
    <video class="bq-ph-video" autoplay muted loop playsinline preload="auto">
        <source src="{{ asset('assets/images/125392-733383543_medium.mp4') }}" type="video/mp4">
    </video>
    <div class="bq-ph-overlay"></div>
		<div class="container bq-ph-content">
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
<section class="tf-about-ss about-reboot">

    <div class="about-bg-grid" aria-hidden="true"></div>
    <div class="about-float-orb orb-1" aria-hidden="true"></div>
    <div class="about-float-orb orb-2" aria-hidden="true"></div>
    <div class="about-float-orb orb-3" aria-hidden="true"></div>

    <div class="container position-relative">
        <div class="row align-items-center g-5">

            <!-- LEFT: Holographic Identity Panel -->
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="about-holo-panel">
                    <div class="holo-sweep-bar"></div>
                    <div class="holo-corner tl"></div>
                    <div class="holo-corner tr"></div>
                    <div class="holo-corner bl"></div>
                    <div class="holo-corner br"></div>

                    <div class="holo-brand-wrap">
                        <span class="holo-brand-name">BOLT<em>-Q</em></span>
                        <span class="holo-brand-cursor">_</span>
                    </div>

                    <p class="holo-mission">{{ __('common.about_us_title') }}</p>

                    <div class="holo-divider"></div>

                    <div class="holo-stats">
                        <div class="holo-stat-item">
                            <div class="holo-stat-val">
                                <span class="count-up" data-target="50">0</span>+
                            </div>
                            <div class="holo-stat-key">GAMES</div>
                        </div>
                        <div class="holo-stat-sep"></div>
                        <div class="holo-stat-item">
                            <div class="holo-stat-val">
                                <span class="count-up" data-target="99">0</span>%
                            </div>
                            <div class="holo-stat-key">UPTIME</div>
                        </div>
                        <div class="holo-stat-sep"></div>
                        <div class="holo-stat-item">
                            <div class="holo-stat-val">24/7</div>
                            <div class="holo-stat-key">SUPPORT</div>
                        </div>
                    </div>

                    <div class="holo-status">
                        <span class="holo-status-led"></span>
                        ALL SYSTEMS OPERATIONAL
                    </div>
                </div>
            </div>

            <!-- RIGHT: Protocol Mission Logs -->
            <div class="col-xl-7 col-lg-7 col-md-12">
                <div class="about-protocol-stack">

                    <div class="proto-entry" style="--i:0">
                        <div class="proto-sweep"></div>
                        <div class="proto-head">
                            <span class="proto-id">PROTOCOL_01</span>
                            <div class="proto-line"></div>
                        </div>
                        <h3 class="proto-title">{{ __('common.about_step_01_title') }}</h3>
                        <p class="proto-body">{{ __('common.about_step_01_description') }}</p>
                    </div>

                    <div class="proto-entry" style="--i:1">
                        <div class="proto-sweep"></div>
                        <div class="proto-head">
                            <span class="proto-id">PROTOCOL_02</span>
                            <div class="proto-line"></div>
                        </div>
                        <h3 class="proto-title">{{ __('common.about_step_02_title') }}</h3>
                        <p class="proto-body">{{ __('common.about_step_02_description') }}</p>
                    </div>

                    <div class="proto-entry" style="--i:2">
                        <div class="proto-sweep"></div>
                        <div class="proto-head">
                            <span class="proto-id">PROTOCOL_03</span>
                            <div class="proto-line"></div>
                        </div>
                        <h3 class="proto-title">{{ __('common.about_step_03_title') }}</h3>
                        <p class="proto-body">{{ __('common.about_step_03_description') }}</p>
                    </div>

                    <div class="proto-entry" style="--i:3">
                        <div class="proto-sweep"></div>
                        <div class="proto-head">
                            <span class="proto-id">PROTOCOL_04</span>
                            <div class="proto-line"></div>
                        </div>
                        <h3 class="proto-title">{{ __('common.about_step_04_title') }}</h3>
                        <p class="proto-body">{{ __('common.about_step_04_description') }}</p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


     
@endsection

@push('scripts')
<script>
(function () {
    // Protocol entries: stagger slide-in on scroll
    const entries = document.querySelectorAll('.proto-entry');
    if (entries.length) {
        const obs = new IntersectionObserver((list) => {
            list.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
        }, { threshold: 0.15 });
        entries.forEach(el => obs.observe(el));
    }

    // Count-up animation for holo stats
    const counters = document.querySelectorAll('.count-up');
    if (counters.length) {
        const panelObs = new IntersectionObserver((list) => {
            list.forEach(e => {
                if (!e.isIntersecting) return;
                const el = e.target;
                const target = parseInt(el.getAttribute('data-target'), 10);
                const dur = 1400;
                const step = 16;
                const inc = target / (dur / step);
                let cur = 0;
                const tick = setInterval(() => {
                    cur = Math.min(cur + inc, target);
                    el.textContent = Math.floor(cur);
                    if (cur >= target) clearInterval(tick);
                }, step);
                panelObs.unobserve(el);
            });
        }, { threshold: 0.4 });
        counters.forEach(c => panelObs.observe(c));
    }
})();
</script>
@endpush
