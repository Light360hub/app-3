@extends('frontend.layouts.master')

@section('meta')
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name='copyright' content=''>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="keywords" content="online shop, purchase, cart, ecommerce site, best online shopping">
	<meta name="description" content="{{$product_detail->summary}}">
	<meta property="og:url" content="{{route('product-detail',$product_detail->slug)}}">
	<meta property="og:type" content="article">
	<meta property="og:title" content="{{$product_detail->title}}">
	<meta property="og:image" content="{{ asset($product_detail->photo) }}">
	<meta property="og:description" content="{{$product_detail->description}}">
@endsection

@section('title', $product_detail->title)
@section('description', $product_detail->summary)

@section('main-content')
<main>

{{-- Page Header --}}
<section class="pageheader-section pd-pageheader pd-pageheader--video">
    <video class="bq-ph-video" autoplay muted loop playsinline preload="auto">
        <source src="{{ asset('assets/images/125392-733383543_medium.mp4') }}" type="video/mp4">
    </video>
    <div class="bq-ph-overlay"></div>
    <div class="container bq-ph-content">
        <div class="section-wrapper text-center">
            <h2 class="pd-ph-title">{{ $product_detail->title }}</h2>
            <p class="pd-ph-sub">GAME BOOST &amp; RANK UPGRADE SERVICE</p>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0 pd-ph-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('common.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product_detail->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
</section>

{{-- Product Main Section --}}
<section class="pd-main-section">
    <div class="about-bg-grid" aria-hidden="true"></div>
    <div class="about-float-orb orb-1" aria-hidden="true"></div>
    <div class="about-float-orb orb-2" aria-hidden="true"></div>
    <div class="about-float-orb orb-3" aria-hidden="true"></div>

    <div class="container position-relative">

        {{-- Product Row --}}
        <div class="row g-5 mb-5 align-items-start">

            {{-- Image --}}
            <div class="col-md-5 col-12">
                @php $photo = explode(',', $product_detail->photo); @endphp
                <div class="pd-img-card">
                    <div class="holo-sweep-bar"></div>
                    <img src="{{ env('WEBSITE_URL') .'/'. $photo[0] }}" alt="{{ $product_detail->title }}" class="pd-img">
                </div>
            </div>

            {{-- Info --}}
            <div class="col-md-7 col-12">
                <div class="pd-info-card">
                    <div class="holo-sweep-bar"></div>

                    <span class="pd-game-tag">[ BOOST_SERVICE ]</span>
                    <h1 class="pd-title">{{ $product_detail->title }}</h1>

                    {{-- Rating hidden per original --}}
                    <p class="rating" style="display:none;">
                        @php $rate = ceil($product_detail->getReview->avg('rate')) @endphp
                        @for($i=1; $i<=5; $i++)
                            @if($rate>=$i)<i class="icofont-star"></i>@else<i class="icofont-star gt-color"></i>@endif
                        @endfor
                        ({{ $product_detail['getReview']->count() }} reviews)
                    </p>

                    <div class="pd-summary">
                        {!! $product_detail->summary !!}
                    </div>

                    <div class="holo-divider"></div>

                    <div class="pd-price-row">
                        <span class="pd-price-label">{{ __('common.points') }}</span>
                        <span class="pd-price-val">{{ number_format($product_detail->price, 0) }}</span>
                    </div>

                    <div class="holo-divider"></div>

                    {{-- Optional Training --}}
                    <div class="pd-addon-row">
                        <input type="checkbox" id="addon" class="pd-addon-check">
                        <label for="addon" class="pd-addon-label">
                            {{ __('common.optional_training') }}
                            <a href="#optn_tranadd" class="pd-addon-link">{{ __('common.read_more') }}</a>
                        </label>
                    </div>

                    {{-- Training Slider (toggled by #addon via .we class) --}}
                    <div class="gt-shop-details-content">

                        <div class="we pd-slider-wrap">
                            <h4 class="chse_num we pd-slider-heading">{{ __('common.number_of_hours') }}</h4>
                            <div class="pd-slider-track">
                                <input type="range" min="0" max="10" value="0" class="slider pd-range" id="product_slider">
                                <span class="tooltip1 pd-tooltip" id="sliderTooltip">0</span>
                            </div>
                        </div>

                        <p class="prce_snme we pd-training-pts">
                            <strong>{{ __('common.points') }}:</strong>
                            <span class="pd-training-val"><span id="product_price">00</span></span>
                        </p>

                    </div>

                    <form action="{{ route('single-add-to-cart') }}" method="POST" class="pd-cart-form">
                        @csrf
                        <input type="hidden" name="quant[1]" value="1" id="quantity">
                        <input type="hidden" name="slug" value="{{ $product_detail->slug }}">
                        <input type="hidden" name="hours" id="product_quantity" value="0">
                        <button type="submit" class="pd-cart-btn">{{ __('common.add_to_cart') }}</button>
                    </form>

                </div>
            </div>
        </div>

        {{-- Description + Training + Reviews --}}
        <div class="pd-lower-card">
            <div class="holo-sweep-bar"></div>

            {{-- Description --}}
            <div class="pd-desc-block">
                <h3 class="pd-section-title">{{ __('common.description') }}</h3>
                <div class="holo-divider"></div>
                <div class="pd-desc-body">
                    <p>{!! $product_detail->description !!}</p>
                    <ul>{!! $product_detail->extra_description !!}</ul>
                </div>
            </div>

            {{-- Training Addon --}}
            <div id="optn_tranadd" class="pd-training-block">
                @if(session('app_locale') == 'ja')
                <div class="gt-shop-details-content training-addon-section">
                    <h3>私たちはあなたのアカウントを後押ししながら、見て、学び、改善</h3>
                    <p>あなたのブーストサービスへのオプションのアドオンとして提供される私たちの排他的なライブコーチングの経験で次のレベルにあなたのゲー</p>
                    <p>上記のスライダーを使用して時間数を選択することで、あなただけの定期的なブーストを取得していない—あなたは彼らがリアルタイムですべての決定、戦略、およびメカニックをご案内しながら、あなたは私たちのプロのプレーヤーがライブあなたのアカウントを後押し見ることができるパーソナライズされたトレーニングセッションのロックを解除しています。</p>
                    <p>このサービスは、自分のアカウントにランクを上げたいだけでなく、途中でゲームプレイを改善する方法を理解したいプレイヤーに最適です。</p>
                    <h5 class="mt-4 mb-4">トレーニングアドオンには何が含まれていますか？</h5>
                    <ul>
                        <li><strong>ライブ観戦アクセス：</strong>画面共有（購入後に利用可能なプラットフォームオプション）を介して、割り当てられたブースタープレイをライブで見ることが これにより、リプレイも編集もなく、純粋でプロフェッショナルなレベルの実行だけで、ゲームプレイを観察できます。</li>
                        <li><strong>リアルタイムの指示＆解説：</strong>ブースターが再生されると、彼らは彼らの戦略を説明し、重要な決定を呼び出し、彼らの思考プロセスを共有します。あなたは、彼らが特定の演劇を作る、彼らが行う方法を回転させる、または特定の瞬間に能力/アイテムを使用する理由を正確に学びます。</li>
                        <li><strong>インタラクティブな学習体験：</strong>質問がありますか？明確化したいですか？セッション中は、好みに応じて、ボイスチャットまたはテキストのいずれかを介してライブで対話できます。これは没入型コーチング環境にあなたのセッションをオンにします。</li>
                        <li><strong>スキル開発の焦点：</strong>あなたはポジショニング、意思決定、ゲームセンス、照準、動き、またはメタ戦略を習得しようとしているかどうか-この経験は、より高い</li>
                    </ul>
                    <h5 class="mt-4 mb-4">価格設定の仕組み</h5>
                    <p>このトレーニングアドオンは、上記のスライダーで示されているように、時間あたり<strong></strong>の価格です。コアブースティングパッケージから<strong>別途料金</strong>で、観察したい時間と訓練したい時間に基づいて時間数を選択することができます。</p>
                    <h5 class="mt-4 mb-4">重要な注意事項</h5>
                    <ul>
                        <li>トレーニングセッションは、あなたのブーストが完了している間に<strong>行われます</strong>ので、あなたのアカウントがリアルタイムで成長を見ることから利益</li>
                        <li>すべてのセッションは<strong>プライベートで安全</strong>です。第三者は関与していません—あなたと、あなたの割り当てられたブースターだけです。</li>
                        <li>このサービスは<strong>完全にオプション</strong>です。ライブトレーニングなしでブーストのみが必要な場合は、スライダーをスキップして通常どおり続行できます。</li>
                    </ul>
                    <h5 class="mt-4 mb-4">アカウントをレベルアップしながらスキルをレベルアップする準備はできていますか？</h5>
                    <p>上のスライダーを使用してトレーニング時間数を選択し、プロプレーヤーからエリートレベルの洞察をアンロックします。</p>
                </div>
                @else
                <div class="gt-shop-details-content training-addon-section">
                    <h3>Watch, Learn, and Improve While We Boost Your Account</h3>
                    <p>Take your gaming skills to the next level with our exclusive live coaching experience, offered as an optional add-on to your boosting service.</p>
                    <p>By selecting the number of hours using the slider above, you're not just getting a regular boost — you're unlocking a personalized training session where you can watch our professional player boost your account live, while they guide you through every decision, strategy, and mechanic in real time.</p>
                    <p>This service is perfect for players who not only want their account to climb ranks but also want to understand how to improve their gameplay along the way.</p>
                    <h5 class="mt-4 mb-4">What's Included in the Training Add-On?</h5>
                    <ul>
                        <li><strong>Live Spectating Access:</strong> Watch your assigned booster play live via screen share (platform options available after purchase). No replays, no edits — just pure, professional-level execution.</li>
                        <li><strong>Real-Time Instruction &amp; Commentary:</strong> As the booster plays, they'll explain their strategies, call out key decisions, and share their thought process.</li>
                        <li><strong>Interactive Learning Experience:</strong> Interact live during the session via voice chat or text. This turns your session into an immersive coaching environment.</li>
                        <li><strong>Skill Development Focus:</strong> Whether you're trying to master positioning, decision-making, game sense, aiming, movement, or meta strategies — this experience is tailored to teach you what truly works at higher ranks.</li>
                    </ul>
                    <h5 class="mt-4 mb-4">How Pricing Works</h5>
                    <p>This training add-on is priced <strong>per hour</strong>, as shown above with the slider. It is <strong>charged separately</strong> from the core boosting package, and you can choose the number of hours based on how long you'd like to observe and train.</p>
                    <h5 class="mt-4 mb-4">Important Notes</h5>
                    <ul>
                        <li>The training session is conducted <strong>while your boost is being completed</strong>, so you'll benefit from seeing your account grow in real time.</li>
                        <li>All sessions are <strong>private and secure</strong>. No third parties involved — just you and your assigned booster.</li>
                        <li>This service is <strong>completely optional</strong>. If you only want the boost without live training, you can skip the slider and proceed as usual.</li>
                    </ul>
                    <h5 class="mt-4 mb-4">Ready to level up your skills while leveling up your account?</h5>
                    <p>Use the slider above to select the number of training hours and unlock elite-level insights from pro players.</p>
                </div>
                @endif
            </div>

            {{-- Reviews List --}}
            @if($product_detail['getReview']->count())
            <div class="pd-reviews-block">
                <h3 class="pd-section-title">
                    Player Reviews
                    <span class="pd-review-count">({{ $product_detail['getReview']->count() }})</span>
                </h3>
                <div class="holo-divider"></div>
                <ul class="pd-reviews-list">
                    @foreach($product_detail['getReview'] as $data)
                    <li class="pd-review-item">
                        <div class="pd-review-meta">
                            <span class="pd-reviewer-name">{{ $data->name }}</span>
                            <span class="pd-stars">
                                @for($i=1; $i<=5; $i++)
                                    <i class="icofont-star{{ $data->rate >= $i ? '' : ' pd-star-dim' }}"></i>
                                @endfor
                            </span>
                        </div>
                        <p class="pd-review-text">{{ $data->review }}</p>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Add Review --}}
            <div class="pd-add-review-block">
                <h4 class="pd-section-subtitle">Add a Review</h4>
                <div class="holo-divider"></div>
                @auth
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
                <form action="{{ route('review.store', $product_detail->slug) }}" method="post">
                    @csrf
                    <div class="pd-star-row">
                        <span class="pd-star-label">Your Rating:</span>
                        <ul class="star-rating">
                            <i class="fas fa-star" data-value="1"></i>
                            <i class="fas fa-star" data-value="2"></i>
                            <i class="fas fa-star" data-value="3"></i>
                            <i class="fas fa-star" data-value="4"></i>
                            <i class="fas fa-star" data-value="5"></i>
                        </ul>
                        <input type="hidden" name="rate" id="rating-value" value="{{ old('rate') }}" required>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6 col-12">
                            <input type="text" name="name" id="name" placeholder="Full Name" required class="pd-input">
                        </div>
                        <div class="col-md-6 col-12">
                            <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="Email Address" required class="pd-input">
                        </div>
                        <div class="col-12">
                            <textarea name="review" id="review" rows="4" placeholder="Share your experience..." required class="pd-input pd-textarea">{{ old('review') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button class="pd-cart-btn" type="submit">Submit Review</button>
                        </div>
                    </div>
                </form>
                @else
                <p class="pd-login-prompt">
                    {{ __('common.add_a_review') }}?
                    <a href="{{ route('login.form') }}" class="pd-login-link">{{ __('common.login') }}</a>
                </p>
                @endauth
            </div>

        </div>{{-- end pd-lower-card --}}

    </div>
</section>

</main>
@endsection

@push('styles')
<style>
/* ── Banner ── */
.pd-pageheader {
    position: relative !important;
    overflow: hidden !important;
    padding: 70px 0 50px !important;
}
.pd-ph-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: clamp(1.3rem, 3.5vw, 2.6rem) !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 3px !important;
    text-transform: uppercase !important;
    margin: 0 0 10px !important;
    line-height: 1.2 !important;
    word-break: break-word !important;
    text-shadow: 0 0 40px rgba(139,92,246,0.5), 0 0 80px rgba(139,92,246,0.2) !important;
}
.pd-ph-sub {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    letter-spacing: 4px !important;
    color: rgba(226,232,240,0.35) !important;
    text-transform: uppercase !important;
    margin: 0 0 20px !important;
}
.pd-ph-breadcrumb {
    display: flex !important;
    flex-direction: row !important;
    align-items: center !important;
    flex-wrap: wrap !important;
    list-style: none !important;
    padding: 0 !important;
}
.pd-ph-breadcrumb .breadcrumb-item a {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: rgba(148,163,184,0.6) !important;
    text-decoration: none !important;
    text-transform: uppercase !important;
    transition: color .2s !important;
}
.pd-ph-breadcrumb .breadcrumb-item a:hover { color: var(--aurora-cyan) !important; }
.pd-ph-breadcrumb .breadcrumb-item.active {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    color: var(--aurora-cyan) !important;
    text-transform: uppercase !important;
}
.pd-ph-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    color: rgba(139,92,246,0.5) !important;
    content: "›" !important;
}

/* ── Main Section ── */
.pd-main-section {
    background: var(--cosmic-bg-dark) !important;
    padding: 70px 0 90px !important;
    position: relative !important;
    overflow: hidden !important;
}

/* ── Shared Glass Card ── */
.pd-img-card,
.pd-info-card,
.pd-lower-card {
    position: relative !important;
    background: rgba(13, 9, 26, 0.88) !important;
    backdrop-filter: blur(24px) saturate(180%) !important;
    -webkit-backdrop-filter: blur(24px) saturate(180%) !important;
    border: 1px solid rgba(139, 92, 246, 0.3) !important;
    border-radius: 20px !important;
    overflow: hidden !important;
    box-shadow: 0 24px 60px rgba(0,0,0,0.7),
                inset 0 1px 0 rgba(255,255,255,0.05),
                0 0 40px rgba(139,92,246,0.08) !important;
}
.pd-img-card::before,
.pd-info-card::before,
.pd-lower-card::before {
    content: '' !important;
    position: absolute !important;
    inset: 0 !important;
    background-image:
        linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px) !important;
    background-size: 24px 24px !important;
    pointer-events: none !important;
    z-index: 0 !important;
}
.pd-img-card > *,
.pd-info-card > *,
.pd-lower-card > * { position: relative !important; z-index: 1 !important; }

/* ── Image Card ── */
.pd-img-card {
    padding: 30px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-height: 320px !important;
    border-color: rgba(0,242,254,0.2) !important;
}
.pd-img {
    display: block !important;
    max-width: 100% !important;
    max-height: 380px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    border-radius: 10px !important;
    filter: drop-shadow(0 0 18px rgba(139,92,246,0.4)) !important;
    transition: filter .4s !important;
}
.pd-img-card:hover .pd-img {
    filter: drop-shadow(0 0 28px rgba(0,242,254,0.55)) !important;
}

/* ── Info Card ── */
.pd-info-card { padding: 40px 44px !important; }

.pd-game-tag {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 9px !important;
    font-weight: 700 !important;
    letter-spacing: 2.5px !important;
    color: rgba(0,242,254,0.5) !important;
    display: block !important;
    margin: 10px 0 12px !important;
}
.pd-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: clamp(1.1rem, 2.2vw, 1.65rem) !important;
    font-weight: 900 !important;
    color: #fff !important;
    letter-spacing: 2px !important;
    text-transform: uppercase !important;
    margin: 0 0 20px !important;
    line-height: 1.3 !important;
    text-shadow: 0 0 20px rgba(139,92,246,0.4) !important;
}
.pd-summary {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.65) !important;
    line-height: 1.75 !important;
    margin-bottom: 24px !important;
    border-left: 2px solid rgba(139,92,246,0.4) !important;
    padding-left: 14px !important;
}
.pd-price-row {
    display: flex !important;
    align-items: baseline !important;
    gap: 12px !important;
    margin-bottom: 24px !important;
}
.pd-price-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 2px !important;
    color: rgba(148,163,184,0.6) !important;
    text-transform: uppercase !important;
}
.pd-price-val {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 2.4rem !important;
    font-weight: 900 !important;
    color: var(--aurora-cyan) !important;
    text-shadow: 0 0 20px rgba(0,242,254,0.6) !important;
    line-height: 1 !important;
    letter-spacing: 2px !important;
}

/* ── Addon Row ── */
.pd-addon-row {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 16px !important;
}
.pd-addon-check {
    width: 18px !important;
    height: 18px !important;
    flex-shrink: 0 !important;
    accent-color: var(--aurora-purple) !important;
    cursor: pointer !important;
}
.pd-addon-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    letter-spacing: 1px !important;
    color: rgba(226,232,240,0.8) !important;
    text-transform: uppercase !important;
    cursor: pointer !important;
    margin: 0 !important;
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-wrap: wrap !important;
}
.pd-addon-link {
    font-size: 11px !important;
    font-weight: 600 !important;
    color: var(--aurora-cyan) !important;
    text-decoration: none !important;
    letter-spacing: 1.5px !important;
    border: 1px solid rgba(0,242,254,0.3) !important;
    padding: 2px 8px !important;
    border-radius: 3px !important;
    transition: all .2s !important;
}
.pd-addon-link:hover { background: rgba(0,242,254,0.08) !important; color: #fff !important; }

/* ── Slider ── */
.pd-slider-wrap { padding: 10px 0 6px !important; }
.pd-slider-heading {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 2px !important;
    color: rgba(226,232,240,0.6) !important;
    text-transform: uppercase !important;
    margin-bottom: 16px !important;
}
.pd-slider-track { position: relative !important; padding-bottom: 28px !important; }
.pd-range {
    -webkit-appearance: none !important;
    appearance: none !important;
    width: 100% !important;
    height: 4px !important;
    background: rgba(139,92,246,0.25) !important;
    border-radius: 4px !important;
    outline: none !important;
    cursor: pointer !important;
}
.pd-range::-webkit-slider-thumb {
    -webkit-appearance: none !important;
    width: 20px !important;
    height: 20px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, var(--aurora-purple), var(--aurora-cyan)) !important;
    box-shadow: 0 0 10px rgba(0,242,254,0.5) !important;
    cursor: pointer !important;
}
.pd-range::-moz-range-thumb {
    width: 20px !important;
    height: 20px !important;
    border-radius: 50% !important;
    background: linear-gradient(135deg, var(--aurora-purple), var(--aurora-cyan)) !important;
    box-shadow: 0 0 10px rgba(0,242,254,0.5) !important;
    cursor: pointer !important;
    border: none !important;
}
.pd-tooltip {
    position: absolute !important;
    bottom: 0 !important;
    transform: translateX(-50%) !important;
    font-family: 'Orbitron', sans-serif !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: var(--aurora-cyan) !important;
    background: rgba(0,242,254,0.08) !important;
    border: 1px solid rgba(0,242,254,0.3) !important;
    padding: 1px 8px !important;
    border-radius: 3px !important;
}
.pd-training-pts {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.7) !important;
    margin: 8px 0 16px !important;
}
.pd-training-val {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 1.2rem !important;
    font-weight: 700 !important;
    color: var(--aurora-cyan) !important;
    margin-left: 8px !important;
    text-shadow: 0 0 10px rgba(0,242,254,0.5) !important;
}

/* ── Add to Cart Button ── */
.pd-cart-form { margin-top: 24px !important; }
.pd-cart-btn {
    display: inline-block !important;
    padding: 15px 40px !important;
    border: none !important;
    border-radius: 4px !important;
    background: linear-gradient(135deg, var(--aurora-purple) 0%, var(--aurora-pink) 100%) !important;
    color: #fff !important;
    font-family: 'Orbitron', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    cursor: pointer !important;
    box-shadow: 0 0 18px rgba(139,92,246,0.45) !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
    line-height: normal !important;
    height: auto !important;
    text-decoration: none !important;
}
.pd-cart-btn:hover {
    transform: translateY(-3px) scale(1.02) !important;
    box-shadow: 0 0 28px rgba(236,72,153,0.65) !important;
    background: linear-gradient(135deg, var(--aurora-cyan) 0%, var(--aurora-purple) 100%) !important;
    color: #fff !important;
}

/* ── Lower Card ── */
.pd-lower-card { padding: 48px !important; margin-top: 0 !important; }
.pd-desc-block,
.pd-training-block,
.pd-reviews-block,
.pd-add-review-block { margin-bottom: 48px !important; }
.pd-section-title {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 1.05rem !important;
    font-weight: 700 !important;
    color: #fff !important;
    letter-spacing: 2px !important;
    text-transform: uppercase !important;
    margin: 0 0 16px !important;
    text-shadow: 0 0 12px rgba(139,92,246,0.4) !important;
}
.pd-section-subtitle {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 0.9rem !important;
    font-weight: 700 !important;
    color: rgba(226,232,240,0.85) !important;
    letter-spacing: 1.5px !important;
    text-transform: uppercase !important;
    margin: 0 0 16px !important;
}
.pd-review-count {
    font-size: 0.75rem !important;
    color: var(--aurora-cyan) !important;
    letter-spacing: 1px !important;
}
.pd-desc-body {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.65) !important;
    line-height: 1.8 !important;
    text-align: justify !important;
}
.pd-desc-body p { margin-bottom: 12px !important; }
.pd-desc-body ul { padding-left: 18px !important; margin-bottom: 12px !important; }
.pd-desc-body li { margin-bottom: 6px !important; }
.pd-desc-body strong { color: rgba(226,232,240,0.9) !important; }

.pd-training-block h3 {
    font-family: 'Orbitron', sans-serif !important;
    font-size: 0.95rem !important;
    font-weight: 700 !important;
    color: var(--aurora-purple) !important;
    letter-spacing: 1.5px !important;
    margin-bottom: 16px !important;
    text-shadow: 0 0 10px rgba(139,92,246,0.4) !important;
}
.pd-training-block p,
.pd-training-block li {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.65) !important;
    line-height: 1.75 !important;
}
.pd-training-block h5 {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 1.5px !important;
    color: var(--aurora-cyan) !important;
    text-transform: uppercase !important;
}
.pd-training-block ul { padding-left: 18px !important; }

/* ── Reviews ── */
.pd-reviews-list {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    display: flex !important;
    flex-direction: column !important;
    gap: 12px !important;
}
.pd-review-item {
    background: rgba(139,92,246,0.04) !important;
    border: 1px solid rgba(139,92,246,0.18) !important;
    border-radius: 10px !important;
    padding: 16px 20px !important;
}
.pd-review-meta {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin-bottom: 8px !important;
}
.pd-reviewer-name {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 14px !important;
    font-weight: 700 !important;
    letter-spacing: 1px !important;
    color: var(--aurora-cyan) !important;
    text-transform: uppercase !important;
}
.pd-stars i { color: var(--aurora-purple) !important; font-size: 12px !important; }
.pd-star-dim { opacity: 0.2 !important; }
.pd-review-text {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.6) !important;
    margin: 0 !important;
    line-height: 1.65 !important;
}

/* ── Review Form ── */
.pd-star-row {
    display: flex !important;
    align-items: center !important;
    gap: 14px !important;
    margin-bottom: 4px !important;
}
.pd-star-label {
    font-family: 'Rajdhani', sans-serif !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    letter-spacing: 1px !important;
    color: rgba(226,232,240,0.7) !important;
    text-transform: uppercase !important;
}
.star-rating {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
    display: flex !important;
    gap: 5px !important;
}
.star-rating .fa-star {
    color: rgba(148,163,184,0.25) !important;
    cursor: pointer !important;
    font-size: 22px !important;
    transition: color .2s !important;
}
.star-rating .fa-star.selected { color: #f59e0b !important; }
.pd-input {
    display: block !important;
    width: 100% !important;
    background: rgba(4,2,10,0.85) !important;
    border: 1px solid rgba(139,92,246,0.3) !important;
    border-radius: 8px !important;
    padding: 13px 16px !important;
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: #e2e8f0 !important;
    outline: none !important;
    box-shadow: none !important;
    transition: border-color .3s, box-shadow .3s !important;
    box-sizing: border-box !important;
    height: auto !important;
    line-height: normal !important;
}
.pd-input:focus {
    border-color: rgba(0,242,254,0.6) !important;
    box-shadow: 0 0 0 3px rgba(0,242,254,0.08) !important;
    background: rgba(4,2,10,0.95) !important;
}
.pd-input::placeholder { color: rgba(148,163,184,0.35) !important; }
.pd-textarea { resize: vertical !important; min-height: 110px !important; }
.pd-login-prompt {
    font-family: 'Outfit', sans-serif !important;
    font-size: 14px !important;
    color: rgba(226,232,240,0.45) !important;
}
.pd-login-link {
    color: var(--aurora-cyan) !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    margin-left: 4px !important;
    transition: color .2s !important;
}
.pd-login-link:hover { color: #fff !important; }

@media (max-width: 768px) {
    .pd-pageheader  { padding: 50px 0 36px !important; }
    .pd-main-section { padding: 40px 0 60px !important; }
    .pd-info-card   { padding: 28px 22px !important; }
    .pd-lower-card  { padding: 28px 22px !important; }
    .pd-price-val   { font-size: 1.8rem !important; }
}
</style>
@endpush

@push('scripts')
<script>
var currency = "{{ session('currency') }}";
document.addEventListener('DOMContentLoaded', function () {
    const slider        = document.getElementById("product_slider");
    const tooltip       = document.getElementById("sliderTooltip");
    const priceDisplay  = document.getElementById("product_price");
    const quantityInput = document.getElementById("product_quantity");
    const productPrice  = '<?php echo 20; ?>';

    function updateTooltip() {
        const value      = parseInt(slider.value);
        const totalPrice = value * productPrice;
        priceDisplay.textContent  = totalPrice.toFixed(0);
        quantityInput.value       = value;
        tooltip.textContent       = value;
        const percent  = (value - parseInt(slider.min)) / (parseInt(slider.max) - parseInt(slider.min));
        tooltip.style.left = `${percent * slider.offsetWidth}px`;
    }

    slider.addEventListener("input", updateTooltip);
    updateTooltip();
});

document.addEventListener("DOMContentLoaded", function () {
    const stars       = document.querySelectorAll(".star-rating .fa-star");
    const ratingInput = document.getElementById("rating-value");
    if (!stars.length || !ratingInput) return;
    stars.forEach(s => s.classList.remove("selected"));
    stars.forEach(star => {
        star.addEventListener("click", function () {
            const value = this.getAttribute("data-value");
            ratingInput.value = value;
            stars.forEach(s => s.classList.remove("selected"));
            for (let i = 0; i < value; i++) stars[i].classList.add("selected");
        });
    });
});

$('.we').hide();
$('#addon').change(function () {
    $(this).is(':checked') ? $('.we').slideDown() : $('.we').slideUp();
});
</script>
@endpush
