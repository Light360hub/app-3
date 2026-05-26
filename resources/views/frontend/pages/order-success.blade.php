@extends('frontend.layouts.master')

@section('title','Payment Success')
@php
use App\Models\Order;
$order = Order::where('trans_id', $transaction_id)->first();
@endphp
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
            <p class="os-ph-sub">TRANSACTION VERIFICATION COMPLETE</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0 os-ph-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('common.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('common.order_status') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Order Success Section --}}
<section class="os-reboot">
    <div class="about-bg-grid" aria-hidden="true"></div>
    <div class="about-float-orb orb-1" aria-hidden="true"></div>
    <div class="about-float-orb orb-2" aria-hidden="true"></div>
    <div class="about-float-orb orb-3" aria-hidden="true"></div>

    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9 col-12">

                <div class="os-card os-card--success">
                    <div class="holo-sweep-bar os-sweep--success"></div>

                    <div class="os-icon-wrap">
                        <div class="os-icon os-icon--success">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="os-ring os-ring--1"></div>
                        <div class="os-ring os-ring--2"></div>
                    </div>

                    <h2 class="os-title os-title--success">{{ __('common.order_successful') }}</h2>

                    <div class="holo-divider"></div>

                    <div class="os-invoice-block">
                        <span class="os-invoice-label">{{ __('common.invoice_number') }}</span>
                        <span class="os-invoice-value">{{ $transaction_id }}</span>
                    </div>

                    <p class="os-body-text">{{ __('common.thank_you_order') }}</p>
                    <p class="os-sub-text">{{ __('common.order_confirmation') }} <span class="os-txid">{{ $transaction_id }}</span></p>

                    <div class="holo-divider os-bottom-divider"></div>

                    <a class="os-action-btn os-action-btn--success" href="{{ route('user.order.show', $order->id) }}">
                        {{ __('common.view_more') }}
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
.os-card--success {
    border-color: rgba(0,242,254,.3) !important;
    box-shadow: 0 30px 60px rgba(0,0,0,.7),
                inset 0 1px 0 rgba(255,255,255,.06),
                0 0 60px rgba(0,242,254,.12) !important;
}

/* ── Sweep bar ── */
.os-sweep--success {
    background: linear-gradient(90deg, transparent, rgba(0,242,254,.65), transparent) !important;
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
.os-icon--success {
    background: rgba(0,242,254,.1) !important;
    border: 2px solid rgba(0,242,254,.65) !important;
    color: var(--aurora-cyan) !important;
    box-shadow: 0 0 32px rgba(0,242,254,.4),
                inset 0 0 20px rgba(0,242,254,.08) !important;
}
.os-icon--success svg { width: 36px !important; height: 36px !important; }

.os-ring {
    position: absolute !important;
    border-radius: 50% !important;
    animation: os-ring-pulse 2.4s ease-out infinite !important;
}
.os-ring--1 {
    width: 90px !important;
    height: 90px !important;
    border: 1px solid rgba(0,242,254,.35) !important;
    animation-delay: 0s !important;
}
.os-ring--2 {
    width: 112px !important;
    height: 112px !important;
    border: 1px solid rgba(0,242,254,.15) !important;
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
.os-title--success {
    color: var(--aurora-cyan) !important;
    text-shadow: 0 0 20px rgba(0,242,254,.5) !important;
}

/* ── Invoice block ── */
.os-invoice-block {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    gap: 7px !important;
    margin: 22px 0 !important;
    padding: 18px 24px !important;
    background: rgba(0,242,254,.05) !important;
    border: 1px solid rgba(0,242,254,.22) !important;
    border-radius: 10px !important;
}
.os-invoice-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 2.5px !important;
    color: rgba(148,163,184,.55) !important;
    text-transform: uppercase !important;
}
.os-invoice-value {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 1.05rem !important;
    font-weight: 700 !important;
    color: var(--aurora-cyan) !important;
    letter-spacing: 1.5px !important;
    word-break: break-all !important;
}

/* ── Body text ── */
.os-body-text {
    font-family: 'Outfit', sans-serif !important;
    font-size: 16px !important;
    color: rgba(226,232,240,.8) !important;
    margin: 0 0 8px !important;
}
.os-sub-text {
    font-family: 'Outfit', sans-serif !important;
    font-size: 13px !important;
    color: rgba(148,163,184,.5) !important;
    margin: 0 !important;
}
.os-txid {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 11px !important;
    color: rgba(0,242,254,.65) !important;
    letter-spacing: 1px !important;
}
.os-bottom-divider { margin: 26px 0 22px !important; }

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
.os-action-btn--success {
    background: linear-gradient(135deg, rgba(0,242,254,.12) 0%, rgba(0,242,254,.22) 100%) !important;
    border: 1px solid rgba(0,242,254,.5) !important;
    color: var(--aurora-cyan) !important;
    box-shadow: 0 0 18px rgba(0,242,254,.18) !important;
}
.os-action-btn--success:hover {
    background: linear-gradient(135deg, var(--aurora-cyan) 0%, var(--aurora-purple) 100%) !important;
    border-color: transparent !important;
    color: #fff !important;
    transform: translateY(-3px) scale(1.02) !important;
    box-shadow: 0 0 30px rgba(0,242,254,.55) !important;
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
