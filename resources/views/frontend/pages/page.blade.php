@extends('frontend.layouts.master')

@section('title', $page_data->page_title)
@section('description','Policy')

@section('main-content')
<main>

    {{-- Banner --}}
    <section class="pageheader-section policy-pageheader" style="position:relative;overflow:hidden;background:#000;">
        <video class="bq-ph-video" autoplay muted loop playsinline preload="auto">
            <source src="{{ asset('assets/images/125392-733383543_medium.mp4') }}" type="video/mp4">
        </video>
        <div class="bq-ph-overlay"></div>
        <div class="container bq-ph-content">
            <div class="section-wrapper text-center">
                <h2 class="policy-ph-title">{{ $page_data->page_title }}</h2>
                <p class="policy-ph-sub">LEGAL DOCUMENTATION — BOLT Q SYSTEMS</p>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center mb-0 policy-ph-breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}">{{ __('common.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $page_data->page_title }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="policy-content-section">
        <div class="about-bg-grid" aria-hidden="true"></div>
        <div class="about-float-orb orb-1" aria-hidden="true"></div>
        <div class="about-float-orb orb-2" aria-hidden="true"></div>
        <div class="about-float-orb orb-3" aria-hidden="true"></div>

        <div class="container position-relative">
            <div class="policy-card">
                <div class="holo-sweep-bar"></div>
                <div class="policy-card-body">
                    {!! $page_data->page_desc !!}
                </div>
            </div>
        </div>
    </section>

</main>
@endsection

@push('styles')
<style>
/* ── Policy Page Banner ── */
.policy-pageheader {
    position: relative !important;
    overflow: hidden !important;
    padding: 80px 0 60px !important;
    background-size: cover !important;
    background-position: center !important;
}
.policy-pageheader::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background: linear-gradient(to bottom, rgba(8,5,14,0.55) 0%, rgba(8,5,14,0.75) 100%) !important;
    z-index: 1 !important;
}
.policy-ph-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 2.8rem !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 4px !important;
    text-transform: uppercase !important;
    margin: 0 0 10px !important;
    line-height: 1.1 !important;
    text-shadow: 0 0 40px rgba(139,92,246,0.55), 0 0 80px rgba(139,92,246,0.2) !important;
}
.policy-ph-sub {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 3.5px !important;
    color: rgba(226,232,240,0.35) !important;
    text-transform: uppercase !important;
    margin: 0 0 22px !important;
}
.policy-ph-breadcrumb {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    list-style: none !important;
    padding: 0 !important;
}
.policy-ph-breadcrumb .breadcrumb-item a {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important; font-weight: 600 !important;
    letter-spacing: 1px !important; text-transform: uppercase !important;
    color: rgba(148,163,184,0.55) !important;
    text-decoration: none !important;
    transition: color .2s !important;
}
.policy-ph-breadcrumb .breadcrumb-item a:hover { color: #00f2fe !important; }
.policy-ph-breadcrumb .breadcrumb-item.active {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important; font-weight: 600 !important;
    letter-spacing: 1px !important; text-transform: uppercase !important;
    color: #00f2fe !important;
}
.policy-ph-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    content: "›" !important;
    color: rgba(139,92,246,0.5) !important;
}
@media (max-width: 576px) {
    .policy-ph-title { font-size: 1.8rem !important; }
    .policy-pageheader { padding: 55px 0 40px !important; }
}

/* ── Policy Content Section ── */
.policy-content-section {
    background: #08050e !important;
    padding: 72px 0 96px !important;
    position: relative !important;
    overflow: hidden !important;
}

/* ── Policy Glass Card ── */
.policy-card {
    position: relative !important;
    background: rgba(13,9,26,0.9) !important;
    backdrop-filter: blur(20px) saturate(160%) !important;
    -webkit-backdrop-filter: blur(20px) saturate(160%) !important;
    border: 1px solid rgba(139,92,246,0.3) !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    box-shadow: 0 30px 60px rgba(0,0,0,0.65),
                inset 0 1px 0 rgba(255,255,255,0.05),
                0 0 50px rgba(139,92,246,0.08) !important;
}
.policy-card::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background-image:
        linear-gradient(rgba(255,255,255,0.016) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.016) 1px, transparent 1px) !important;
    background-size: 24px 24px !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.policy-card > * { position: relative !important; z-index: 1 !important; }

.policy-card-body {
    padding: 48px 56px !important;
}

/* ── Prose styles inside policy card ── */
.policy-card-body h1,
.policy-card-body h2,
.policy-card-body h3,
.policy-card-body h4 {
    font-family: 'Orbitron', sans-serif !important;
    color: #fff !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    margin-top: 36px !important;
    margin-bottom: 14px !important;
    display: block !important;
}
.policy-card-body h1 { font-size: 1.5rem !important; color: #00f2fe !important; }
.policy-card-body h2 { font-size: 1.25rem !important; color: rgba(226,232,240,0.9) !important; }
.policy-card-body h3 { font-size: 1.05rem !important; color: rgba(226,232,240,0.75) !important; margin-top: 24px !important; }

.policy-card-body p {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14.5px !important;
    line-height: 1.85 !important;
    color: rgba(226,232,240,0.55) !important;
    margin-bottom: 16px !important;
}
.policy-card-body ul,
.policy-card-body ol {
    padding-left: 0 !important;
    margin-bottom: 20px !important;
    list-style: none !important;
}
.policy-card-body ul li,
.policy-card-body ol li {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.5) !important;
    line-height: 34px !important;
    padding-left: 20px !important;
    position: relative !important;
}
.policy-card-body ul li::before {
    content: '›' !important;
    position: absolute !important;
    left: 0 !important;
    color: #8b5cf6 !important;
    font-size: 18px !important;
    line-height: 34px !important;
}
.policy-card-body a {
    color: #00f2fe !important;
    text-decoration: none !important;
    transition: color .2s !important;
}
.policy-card-body a:hover { color: #fff !important; }

.policy-card-body hr {
    border: none !important;
    border-top: 1px solid rgba(139,92,246,0.2) !important;
    margin: 30px 0 !important;
}

@media (max-width: 768px) {
    .policy-card-body { padding: 32px 24px !important; }
    .policy-content-section { padding: 48px 0 64px !important; }
}
</style>
@endpush
