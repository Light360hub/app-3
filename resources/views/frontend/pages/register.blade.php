@extends('frontend.layouts.master')

@section('title','Register – Bolt Q')

@section('main-content')
<main>

{{-- Page Header --}}
<section class="pageheader-section login-pageheader login-pageheader--video">
    <video class="bq-ph-video" autoplay muted loop playsinline preload="auto">
        <source src="{{ asset('assets/images/125392-733383543_medium.mp4') }}" type="video/mp4">
    </video>
    <div class="bq-ph-overlay"></div>
    <div class="container bq-ph-content">
        <div class="section-wrapper text-center">
            <h2 class="login-ph-title">SIGN<em>_UP</em></h2>
            <p class="login-ph-sub">CREATE YOUR ACCOUNT TO GET STARTED</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0 login-ph-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('common.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('common.registeration') }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Register Form Section --}}
<section class="login-reboot">

    <div class="about-bg-grid" aria-hidden="true"></div>
    <div class="about-float-orb orb-1" aria-hidden="true"></div>
    <div class="about-float-orb orb-2" aria-hidden="true"></div>
    <div class="about-float-orb orb-3" aria-hidden="true"></div>

    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9 col-sm-11 col-12">

                <div class="login-card">
                    <div class="holo-sweep-bar"></div>

                    <div class="holo-brand-wrap">
                        <span class="holo-brand-name">SIGN<em>_UP</em></span>
                        <span class="holo-brand-cursor">_</span>
                    </div>

                    <div class="holo-divider"></div>

                    @if ($errors->any())
                        <div class="login-alert" role="alert">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form name="frmRegister" id="frmRegister" action="{{ route('register.submit') }}" method="post" novalidate>
                        @csrf

                        <div class="login-field">
                            <label class="login-label" for="name">{{ __('common.name') }}</label>
                            <input type="text" name="name" id="name" required
                                   placeholder="{{ __('common.name') }}"
                                   value="{{ old('name') }}"
                                   class="login-input{{ $errors->has('name') ? ' login-input--err' : '' }}">
                            @error('name')
                                <span class="login-err" id="name-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label class="login-label" for="email">{{ __('common.email') }}</label>
                            <input type="email" name="email" id="email" required
                                   placeholder="{{ __('common.email') }}"
                                   value="{{ old('email') }}"
                                   class="login-input{{ $errors->has('email') ? ' login-input--err' : '' }}">
                            @error('email')
                                <span class="login-err" id="email-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label class="login-label" for="password">{{ __('common.password') }}</label>
                            <input type="password" name="password" id="password" required
                                   placeholder="{{ __('common.password') }}"
                                   class="login-input{{ $errors->has('password') ? ' login-input--err' : '' }}">
                            @error('password')
                                <span class="login-err" id="password-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="login-field">
                            <label class="login-label" for="password_confirmation">{{ __('common.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   placeholder="{{ __('common.confirm_password') }}"
                                   class="login-input">
                        </div>

                        <div class="login-field">
                            <label class="login-label" for="captcha">{{ __('common.fill_captcha') }}</label>
                            <div class="reg-captcha-row">
                                <input type="text" name="captcha" id="captcha" autocomplete="off" required
                                       placeholder="{{ __('common.fill_captcha') }}"
                                       class="login-input{{ $errors->has('captcha') ? ' login-input--err' : '' }}">
                                <div class="reg-captcha-img">@captcha</div>
                            </div>
                            @error('captcha')
                                <span class="login-err" id="captcha-error">{{ __('common.captcha_error') }}</span>
                            @enderror
                        </div>

                        <div class="reg-terms-row">
                            <input class="reg-checkbox" name="terms" type="checkbox" value="" id="agre-condtn" required>
                            <label for="agre-condtn" class="reg-terms-label">
                                {{ __('common.terms_agreement') }}
                                <a href="{{ route('pages', 'terms-conditions') }}" class="login-signup-link">{{ __('common.terms_policy') }}</a>
                            </label>
                        </div>

                        <button type="submit" class="login-btn">{{ __('common.register') }}</button>
                    </form>

                    <div class="holo-divider login-bottom-divider"></div>

                    <p class="login-signup-row">
                        {{ __('common.existing_account') }}?
                        <a href="{{ route('login.form') }}" class="login-signup-link">{{ __('common.log_in') }}</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

</main>
@endsection

@push('styles')
<style>
/* ── Page Header Banner ── */
.login-pageheader {
    position: relative !important;
    overflow: hidden !important;
    padding: 80px 0 60px !important;
}
.login-pageheader--video { background: #000 !important; }
.login-ph-breadcrumb {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    list-style: none !important;
    padding: 0 !important;
}
.login-ph-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 3.2rem !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 4px !important;
    text-transform: uppercase !important;
    margin: 0 0 10px !important;
    line-height: 1.1 !important;
    text-shadow: 0 0 40px rgba(139, 92, 246, 0.5), 0 0 80px rgba(139, 92, 246, 0.2) !important;
}
.login-ph-title em {
    font-style: normal !important;
    color: var(--aurora-cyan) !important;
    text-shadow: 0 0 20px rgba(0, 242, 254, 0.8) !important;
}
.login-ph-sub {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    letter-spacing: 3.5px !important;
    color: rgba(226, 232, 240, 0.38) !important;
    text-transform: uppercase !important;
    margin: 0 0 22px !important;
}
.login-ph-breadcrumb .breadcrumb-item a {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: rgba(148, 163, 184, 0.6) !important;
    text-decoration: none !important;
    text-transform: uppercase !important;
    transition: color .2s !important;
}
.login-ph-breadcrumb .breadcrumb-item a:hover { color: var(--aurora-cyan) !important; }
.login-ph-breadcrumb .breadcrumb-item.active {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: var(--aurora-cyan) !important;
    text-transform: uppercase !important;
}
.login-ph-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(139, 92, 246, 0.5) !important;
    content: "›" !important;
}

/* ── Register Section ── */
.login-reboot {
    background: var(--cosmic-bg-dark) !important;
    padding: 80px 0 100px !important;
    position: relative !important;
    overflow: hidden !important;
}

/* ── Glass Card ── */
.login-card {
    position: relative !important;
    background: rgba(13, 9, 26, 0.88) !important;
    backdrop-filter: blur(24px) saturate(180%) !important;
    -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
    border: 1px solid rgba(139, 92, 246, 0.35) !important;
    border-radius: 20px !important;
    padding: 52px 48px 44px !important;
    overflow: hidden !important;
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.7),
                inset 0 1px 0 rgba(255, 255, 255, 0.06),
                0 0 50px rgba(139, 92, 246, 0.1) !important;
}
.login-card::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background-image:
        linear-gradient(rgba(255,255,255,0.018) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.018) 1px, transparent 1px) !important;
    background-size: 22px 22px !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.login-card > * { position: relative !important; z-index: 1 !important; }

/* ── Brand title spacing inside card ── */
.login-card .holo-brand-wrap { margin-top: 14px !important; margin-bottom: 18px !important; }
.login-card .holo-brand-name { font-size: 2.4rem !important; }
.login-card .holo-brand-cursor { font-size: 1.8rem !important; }

/* ── Fields ── */
.login-field { margin: 20px 0 !important; }
.login-label {
    display: block !important;
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: rgba(226, 232, 240, .85) !important;
    text-transform: uppercase !important;
    margin-bottom: 8px !important;
}

/* Inputs */
.login-card .login-input {
    display: block !important;
    width: 100% !important;
    background: rgba(4, 2, 10, 0.9) !important;
    border: 1px solid rgba(139, 92, 246, .35) !important;
    border-radius: 8px !important;
    padding: 14px 18px !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 15px !important;
    color: #e2e8f0 !important;
    outline: none !important;
    box-shadow: none !important;
    transition: border-color .3s, box-shadow .3s !important;
    box-sizing: border-box !important;
    height: auto !important;
    line-height: normal !important;
}
.login-card .login-input:focus {
    border-color: rgba(0, 242, 254, .65) !important;
    box-shadow: 0 0 0 3px rgba(0, 242, 254, .1),
                inset 0 0 14px rgba(0, 242, 254, .05) !important;
    background: rgba(4, 2, 10, 0.95) !important;
}
.login-card .login-input--err { border-color: rgba(236, 72, 153, .6) !important; }
.login-card .login-input::placeholder { color: rgba(148, 163, 184, .4) !important; }

.login-err {
    display: block !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 12px !important;
    color: #ec4899 !important;
    margin-top: 6px !important;
}

/* ── Captcha row ── */
.reg-captcha-row {
    display: flex !important;
    gap: 12px !important;
    align-items: center !important;
}
.reg-captcha-row .login-input { flex: 1 !important; width: auto !important; }
.reg-captcha-img {
    flex-shrink: 0 !important;
    border-radius: 6px !important;
    overflow: hidden !important;
    border: 1px solid rgba(139, 92, 246, .3) !important;
    line-height: 0 !important;
}
.reg-captcha-img img {
    display: block !important;
    height: 48px !important;
    width: auto !important;
}

/* ── Terms row ── */
.reg-terms-row {
    display: flex !important;
    align-items: flex-start !important;
    gap: 10px !important;
    margin: 22px 0 4px !important;
}
.reg-checkbox {
    flex-shrink: 0 !important;
    width: 16px !important;
    height: 16px !important;
    margin-top: 3px !important;
    accent-color: var(--aurora-purple) !important;
    cursor: pointer !important;
}
.reg-terms-label {
    font-family: 'Outfit', sans-serif !important;
    font-size: 13px !important;
    color: rgba(226, 232, 240, .55) !important;
    line-height: 1.5 !important;
    cursor: pointer !important;
    margin: 0 !important;
}

/* ── Button ── */
.login-card .login-btn {
    display: block !important;
    width: 100% !important;
    margin-top: 24px !important;
    padding: 15px 32px !important;
    border: none !important;
    border-radius: 4px !important;
    background: linear-gradient(135deg, var(--aurora-purple) 0%, var(--aurora-pink) 100%) !important;
    color: #fff !important;
    font-family: 'Orbitron', sans-serif !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    cursor: pointer !important;
    box-shadow: 0 0 18px rgba(139, 92, 246, .45) !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
    text-align: center !important;
    line-height: normal !important;
    height: auto !important;
}
.login-card .login-btn:hover {
    transform: translateY(-3px) scale(1.02) !important;
    box-shadow: 0 0 28px rgba(236, 72, 153, .65) !important;
    background: linear-gradient(135deg, var(--aurora-cyan) 0%, var(--aurora-purple) 100%) !important;
}

/* ── Bottom row ── */
.login-bottom-divider { margin: 28px 0 20px !important; }
.login-signup-row {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226, 232, 240, .45) !important;
    text-align: center !important;
    margin: 0 !important;
}
.login-signup-link {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    color: var(--aurora-cyan) !important;
    text-decoration: none !important;
    text-shadow: 0 0 8px rgba(0, 242, 254, .35) !important;
    margin-left: 4px !important;
    transition: color .2s, text-shadow .2s !important;
}
.login-signup-link:hover {
    color: #fff !important;
    text-shadow: 0 0 16px rgba(0, 242, 254, .85) !important;
}

@media (max-width: 576px) {
    .login-ph-title { font-size: 2rem !important; }
    .login-pageheader { padding: 55px 0 40px !important; }
    .login-reboot { padding: 50px 0 70px !important; }
    .login-card { padding: 36px 24px 32px !important; }
    .reg-captcha-row { flex-direction: column !important; align-items: stretch !important; }
    .reg-captcha-img img { height: 44px !important; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script>
<script>
$(document).ready(function () {
    $("#frmRegister").validate({
        rules: {
            password: { required: true, minlength: 5 },
            email:    { required: true, email: true },
            terms:    "required",
            captcha:  "required"
        },
        messages: {
            password: {
                required: "{{ __('common.password_required') }}",
                minlength: "{{ __('common.password_min') }}"
            },
            email:   "{{ __('common.email_required') }}",
            terms:   "{{ __('common.terms_required') }}",
            captcha: "{{ __('common.fill_it') }}"
        },
        errorClass: 'login-err',
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass('login-input--err');
        },
        unhighlight: function (element) {
            $(element).removeClass('login-input--err');
        }
    });
});
</script>
@endpush
