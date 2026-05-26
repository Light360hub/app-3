@extends('frontend.layouts.master')

@section('title','Payment Failed')

@section('main-content')
<main>

{{-- Page Header --}}
<section class="pageheader-section os-pageheader os-pageheader--video">
    <video class="bq-ph-video" autoplay muted loop playsinline preload="auto">
        <source src="{{ asset('assets/images/125392-733383543_medium.mp4') }}" type="video/mp4">
    </video>
    <div class="bq-ph-overlay"></div>
    <div class="container bq-ph-content">
        <div class="section-wrapper text-center">
            <h2 class="os-ph-title">ORDER<em>_STATUS</em></h2>
            <p class="os-ph-sub">TRANSACTION VERIFICATION FAILED</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0 os-ph-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('common.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('common.order_status') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Order Failed Section --}}
<section class="os-reboot">
    <div class="about-bg-grid" aria-hidden="true"></div>
    <div class="about-float-orb orb-1" aria-hidden="true"></div>
    <div class="about-float-orb orb-2" aria-hidden="true"></div>
    <div class="about-float-orb orb-3" aria-hidden="true"></div>

    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9 col-12">

                <div class="os-card os-card--failed">
                    <div class="holo-sweep-bar os-sweep--failed"></div>

                    <div class="os-icon-wrap">
                        <div class="os-icon os-icon--failed">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 18L18 6M6 6l12 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="os-ring os-ring--fail-1"></div>
                        <div class="os-ring os-ring--fail-2"></div>
                    </div>

                    <h2 class="os-title os-title--failed">{{ __('common.payment_unsuccessful') }}</h2>

                    <div class="holo-divider os-divider--failed"></div>

                    <h6 class="of-label">{{ __('common.payment_error') }}</h6>
                    <p class="of-message">{{ __('common.payment_failure_message') }}</p>

                    <div class="of-info-block">
                        <h6 class="of-block-label">{{ __('common.what_you_can_do') }}</h6>
                        <ul class="of-list">
                            <li>{{ __('common.check_payment_details') }}</li>
                            <li>{{ __('common.contact_bank') }}</li>
                            <li>{{ __('common.try_different_payment') }}</li>
                        </ul>
                    </div>

                    <div class="of-info-block of-info-block--assist">
                        <h6 class="of-block-label">{{ __('common.need_assistance') }}</h6>
                        <p class="of-message of-message--left">{{ __('common.reach_out') }}. {{ __('common.we_are_here') }}</p>
                    </div>

                    <div class="holo-divider os-bottom-divider"></div>

                    <a class="os-action-btn os-action-btn--failed" href="{{ route('home') }}">
                        RETURN HOME
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

</main>
@endsection

@push('styles')
<style>
/* ── Page Header ── */
.os-pageheader {
    position: relative !important;
    overflow: hidden !important;
    padding: 80px 0 60px !important;
    background-image: none !important;
}
.os-pageheader--video { background: #000 !important; }
.os-ph-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 3.2rem !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 4px !important;
    text-transform: uppercase !important;
    margin: 0 0 10px !important;
    line-height: 1.1 !important;
    text-shadow: 0 0 40px rgba(139,92,246,.5), 0 0 80px rgba(139,92,246,.2) !important;
}
.os-ph-title em {
    font-style: normal !important;
    color: var(--aurora-cyan) !important;
    text-shadow: 0 0 20px rgba(0,242,254,.8) !important;
}
.os-ph-sub {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 3.5px !important;
    color: rgba(226,232,240,.38) !important;
    text-transform: uppercase !important;
    margin: 0 0 22px !important;
}
.os-ph-breadcrumb {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    list-style: none !important;
    padding: 0 !important;
}
.os-ph-breadcrumb .breadcrumb-item a {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: rgba(148,163,184,.6) !important;
    text-decoration: none !important;
    text-transform: uppercase !important;
    transition: color .2s !important;
}
.os-ph-breadcrumb .breadcrumb-item a:hover { color: var(--aurora-cyan) !important; }
.os-ph-breadcrumb .breadcrumb-item.active {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: var(--aurora-cyan) !important;
    text-transform: uppercase !important;
}
.os-ph-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(139,92,246,.5) !important;
    content: "›" !important;
}

/* ── Content Section ── */
.os-reboot {
    background: var(--cosmic-bg-dark) !important;
    padding: 80px 0 100px !important;
    position: relative !important;
    overflow: hidden !important;
}

/* ── Glass Card ── */
.os-card {
    position: relative !important;
    background: rgba(13,9,26,0.88) !important;
    backdrop-filter: blur(24px) saturate(180%) !important;
    -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
    border: 1px solid rgba(139,92,246,.35) !important;
    border-radius: 20px !important;
    padding: 52px 48px 44px !important;
    overflow: hidden !important;
    box-shadow: 0 30px 60px rgba(0,0,0,.7),
                inset 0 1px 0 rgba(255,255,255,.06),
                0 0 50px rgba(139,92,246,.1) !important;
    text-align: center !important;
}
.os-card::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background-image:
        linear-gradient(rgba(255,255,255,.018) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.018) 1px, transparent 1px) !important;
    background-size: 22px 22px !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.os-card > * { position: relative !important; z-index: 1 !important; }
.os-card--failed {
    border-color: rgba(236,72,153,.28) !important;
    box-shadow: 0 30px 60px rgba(0,0,0,.7),
                inset 0 1px 0 rgba(255,255,255,.06),
                0 0 60px rgba(236,72,153,.1) !important;
}

/* ── Sweep bar ── */
.os-sweep--failed {
    background: linear-gradient(90deg, transparent, rgba(236,72,153,.65), transparent) !important;
}

/* ── Animated icon ── */
.os-icon-wrap {
    position: relative !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-bottom: 28px !important;
    width: 96px !important;
    height: 96px !important;
}
.os-icon {
    width: 72px !important;
    height: 72px !important;
    border-radius: 50% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: relative !important;
    z-index: 2 !important;
}
.os-icon--failed {
    background: rgba(236,72,153,.1) !important;
    border: 2px solid rgba(236,72,153,.65) !important;
    color: #ec4899 !important;
    box-shadow: 0 0 32px rgba(236,72,153,.4),
                inset 0 0 20px rgba(236,72,153,.08) !important;
}
.os-icon--failed svg { width: 36px !important; height: 36px !important; }

.os-ring {
    position: absolute !important;
    border-radius: 50% !important;
    animation: os-ring-pulse 2.4s ease-out infinite !important;
}
.os-ring--fail-1 {
    width: 90px !important;
    height: 90px !important;
    border: 1px solid rgba(236,72,153,.35) !important;
    animation-delay: 0s !important;
}
.os-ring--fail-2 {
    width: 112px !important;
    height: 112px !important;
    border: 1px solid rgba(236,72,153,.15) !important;
    animation-delay: .65s !important;
}
@keyframes os-ring-pulse {
    0%   { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(1.45); opacity: 0; }
}

/* ── Title ── */
.os-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 1.85rem !important;
    font-weight: 900 !important;
    letter-spacing: 2px !important;
    text-transform: uppercase !important;
    margin: 0 0 20px !important;
    line-height: 1.2 !important;
}
.os-title--failed {
    color: #ec4899 !important;
    text-shadow: 0 0 20px rgba(236,72,153,.5) !important;
}

/* ── Dividers ── */
.os-divider--failed { border-color: rgba(236,72,153,.2) !important; }
.os-bottom-divider { margin: 26px 0 22px !important; }

/* ── Content labels ── */
.of-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 2.5px !important;
    color: rgba(236,72,153,.65) !important;
    text-transform: uppercase !important;
    margin: 0 0 8px !important;
}
.of-message {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,.65) !important;
    text-align: center !important;
    margin: 0 0 8px !important;
}
.of-message--left { text-align: left !important; }

/* ── Info blocks ── */
.of-info-block {
    margin-top: 20px !important;
    padding: 16px 20px !important;
    background: rgba(236,72,153,.05) !important;
    border: 1px solid rgba(236,72,153,.2) !important;
    border-radius: 10px !important;
    text-align: left !important;
}
.of-info-block--assist {
    background: rgba(139,92,246,.05) !important;
    border-color: rgba(139,92,246,.2) !important;
}
.of-block-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    letter-spacing: 2px !important;
    color: rgba(148,163,184,.55) !important;
    text-transform: uppercase !important;
    margin: 0 0 10px !important;
}
.of-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
}
.of-list li {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(148,163,184,.75) !important;
    padding: 7px 0 7px 22px !important;
    position: relative !important;
    border-bottom: 1px solid rgba(139,92,246,.1) !important;
}
.of-list li::before {
    content: '›' !important;
    position: absolute !important;
    left: 0 !important;
    color: var(--aurora-purple) !important;
    font-size: 18px !important;
    line-height: 1.1 !important;
}
.of-list li:last-child { border-bottom: none !important; }

/* ── Action button ── */
.os-action-btn {
    display: inline-block !important;
    padding: 14px 42px !important;
    border-radius: 4px !important;
    font-family: 'Orbitron', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    text-decoration: none !important;
    cursor: pointer !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
}
.os-action-btn--failed {
    background: linear-gradient(135deg, rgba(236,72,153,.12) 0%, rgba(139,92,246,.2) 100%) !important;
    border: 1px solid rgba(139,92,246,.45) !important;
    color: #b06aee !important;
    box-shadow: 0 0 18px rgba(139,92,246,.18) !important;
}
.os-action-btn--failed:hover {
    background: linear-gradient(135deg, var(--aurora-purple) 0%, var(--aurora-pink) 100%) !important;
    border-color: transparent !important;
    color: #fff !important;
    transform: translateY(-3px) scale(1.02) !important;
    box-shadow: 0 0 30px rgba(236,72,153,.5) !important;
}

@media (max-width: 576px) {
    .os-ph-title { font-size: 2rem !important; }
    .os-pageheader { padding: 55px 0 40px !important; }
    .os-reboot { padding: 50px 0 70px !important; }
    .os-card { padding: 36px 22px 32px !important; }
    .os-title { font-size: 1.4rem !important; }
}
</style>
@endpush
