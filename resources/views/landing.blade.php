<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>سكنك — سكن الطلبة في المنيا</title>
    <meta name="description" content="سكنك: منصة سكن الطلبة. شقق قريبة من الجامعة، صور وفيديو لكل شقة، معاينة قبل الدفع، وتفاوض على السعر مع صاحب الشقة." />
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}" />
</head>
<body>

<header class="nav">
    <div class="wrap nav-inner">
        <a class="brand" href="{{ url('/') }}" aria-label="سكنك">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M24 6 6 20v22h12V30h12v12h12V20L24 6Z" fill="url(#g1)"/>
                    <path d="M24 6 6 20v4l18-14 18 14v-4L24 6Z" fill="#0284c7" opacity=".55"/>
                    <rect x="20" y="30" width="8" height="12" rx="1.4" fill="#f0f9ff"/>
                    <defs>
                        <linearGradient id="g1" x1="6" y1="6" x2="42" y2="42" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#7dd3fc"/><stop offset="1" stop-color="#0ea5e9"/>
                        </linearGradient>
                    </defs>
                </svg>
            </span>
            <span class="brand-text">
                <strong>سكنك</strong>
                <small>SAKANAK</small>
            </span>
        </a>

        <nav class="nav-links" aria-label="روابط الصفحة">
            <a href="#features">المميزات</a>
            <a href="#how">إزاي بيشتغل</a>
            <a href="#roles">للطلبة وأصحاب الشقق</a>
        </nav>

        <div class="nav-actions">
            <a class="btn btn-ghost" href="{{ route('login') }}">تسجيل الدخول</a>
            <a class="btn btn-solid" href="{{ route('register') }}">إنشاء حساب</a>
        </div>
    </div>
</header>

<main>
    <section class="hero">
        <div class="hero-glow" aria-hidden="true"></div>
        <div class="wrap hero-inner">

            <div class="hero-copy">
                <span class="chip"><i class="dot"></i> منصة سكن الطلبة · المنيا</span>
                <h1>
                    سكنك
                    <span class="h1-sub">سكن طلبة… من غير لفت ودوران</span>
                </h1>
                <p class="lead">
                    شقق قريبة من جامعتك، صور وفيديو لكل شقة، سعر واضح للسرير، ومعاينة قبل أي دفع.
                    ولو السعر مش مناسب، فاوض صاحب الشقة من جوه المنصة.
                </p>

                <div class="cta-row">
                    <a class="btn btn-solid btn-lg" href="{{ route('register') }}">ابدأ دلوقتي</a>
                    <a class="btn btn-ghost btn-lg" href="{{ route('login') }}">تسجيل الدخول</a>
                </div>

                <ul class="hero-points">
                    <li><span class="tick" aria-hidden="true"></span> معاينة قبل الدفع</li>
                    <li><span class="tick" aria-hidden="true"></span> تفاوض على السعر</li>
                    <li><span class="tick" aria-hidden="true"></span> عقد موثّق على المنصة</li>
                </ul>
            </div>

            <div class="hero-visual" aria-hidden="true">
                <div class="scene">
                    <div class="scene-inner" id="sceneInner">
                        <div class="ground"></div>
                        <div class="ground-shadow"></div>

                        <div class="bld bld-1" style="--w:96px;--d:96px;--h:116px;--x:-118px;--z:26px">
                            <i class="f f-front"></i><i class="f f-back"></i>
                            <i class="f f-right"></i><i class="f f-left"></i>
                            <i class="f f-top"></i>
                        </div>
                        <div class="bld bld-2" style="--w:80px;--d:80px;--h:74px;--x:-14px;--z:-96px">
                            <i class="f f-front"></i><i class="f f-back"></i>
                            <i class="f f-right"></i><i class="f f-left"></i>
                            <i class="f f-top"></i>
                        </div>
                        <div class="bld bld-3" style="--w:74px;--d:74px;--h:150px;--x:44px;--z:56px">
                            <i class="f f-front"></i><i class="f f-back"></i>
                            <i class="f f-right"></i><i class="f f-left"></i>
                            <i class="f f-top"></i>
                        </div>

                        <span class="pin" style="--x:-150px;--z:-70px"></span>
                        <span class="pin pin-2" style="--x:20px;--z:120px"></span>
                    </div>
                </div>

                <div class="float-card card-price">
                    <span class="fc-label">شقة ٣ غرف — أمام جامعة المنيا</span>
                    <strong>1,000 <small>ج.م / سرير</small></strong>
                    <span class="fc-tag">متاح ٢ سرير</span>
                </div>

                <div class="float-card card-visit">
                    <span class="fc-ico" aria-hidden="true"></span>
                    <span>
                        <b>طلب معاينة</b>
                        <small>صاحب الشقة وافق</small>
                    </span>
                </div>

                <div class="float-card card-offer">
                    <span class="fc-label">عرضك</span>
                    <strong>850 <small>ج.م</small></strong>
                    <span class="fc-tag fc-tag-ok">في انتظار الرد</span>
                </div>
            </div>

        </div>
    </section>

    <section class="section" id="features">
        <div class="wrap">
            <header class="section-head">
                <span class="eyebrow">المميزات</span>
                <h2>كل حاجة محتاجها قبل ما تسكن</h2>
                <p>من أول ما تدور لحد ما تستلم مفتاح الشقة، كله على المنصة.</p>
            </header>

            <div class="cards">
                <article class="card">
                    <span class="card-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    </span>
                    <h3>دوّر واختار</h3>
                    <p>فلتر بالمكان والسعر وعدد السراير، وشوف صور الشقة وفيديو التور قبل ما تتحرك من مكانك.</p>
                </article>

                <article class="card">
                    <span class="card-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="2.6"/></svg>
                    </span>
                    <h3>اطلب معاينة</h3>
                    <p>ابعت طلب معاينة في التاريخ اللي يناسبك، وصاحب الشقة يقبل أو يرفض، وتشوف الشقة على الطبيعة.</p>
                </article>

                <article class="card">
                    <span class="card-ico" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 3v18"/><path d="M7 8h10"/><path d="M5 12h14"/><path d="M7 16h10"/></svg>
                    </span>
                    <h3>اتفق على السعر</h3>
                    <p>ابعت عرضك بالسعر اللي يناسبك، وصاحب الشقة يرد بقبول أو عرض مقابل، ولما تتفقوا ارفع العقد.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section-alt" id="how">
        <div class="wrap">
            <header class="section-head">
                <span class="eyebrow">إزاي بيشتغل</span>
                <h2>تلات خطوات وتبقى ساكن</h2>
            </header>

            <ol class="steps">
                <li>
                    <span class="step-num">1</span>
                    <h3>اعمل حساب</h3>
                    <p>اختار انت طالب بتدور على سكن، ولا صاحب شقة عايز يعرض وحدته.</p>
                </li>
                <li>
                    <span class="step-num">2</span>
                    <h3>اختار شقتك</h3>
                    <p>اتفرج على الشقق المتاحة، قارن الأسعار، وابعت طلب معاينة.</p>
                </li>
                <li>
                    <span class="step-num">3</span>
                    <h3>اتفق واستلم</h3>
                    <p>فاوض على السعر، ولما تتفقوا صاحب الشقة بيرفع نسخة العقد الموقّع.</p>
                </li>
            </ol>
        </div>
    </section>

    <section class="section" id="roles">
        <div class="wrap roles">
            <article class="role-card role-student">
                <h2>لو انت طالب</h2>
                <p>سكن قريب من الجامعة، بسعر تعرفه من الأول، ومعاينة قبل ما تدفع مليم.</p>
                <a class="btn btn-solid" href="{{ route('register') }}">سجّل كطالب</a>
            </article>

            <article class="role-card role-owner">
                <h2>لو عندك شقة</h2>
                <p>اعرض وحدتك بصور وفيديو، استقبل طلبات المعاينة، واختار العرض المناسب ليك.</p>
                <a class="btn btn-outline" href="{{ route('register') }}">سجّل كصاحب شقة</a>
            </article>
        </div>
    </section>

    <section class="cta-band">
        <div class="wrap cta-band-inner">
            <div>
                <h2>جاهز تبدأ؟</h2>
                <p>سجّل حسابك في دقيقة، وابدأ تدور على سكنك.</p>
            </div>
            <div class="cta-row">
                <a class="btn btn-white btn-lg" href="{{ route('register') }}">إنشاء حساب</a>
                <a class="btn btn-ghost-light btn-lg" href="{{ route('login') }}">تسجيل الدخول</a>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="wrap footer-inner">
        <div class="brand brand-footer">
            <span class="brand-text">
                <strong>سكنك</strong>
                <small>SAKANAK</small>
            </span>
        </div>
        <p>منصة سكن الطلبة · مشروع تخرج فريق Astra — مدرسة وي للتكنولوجيا التطبيقية</p>
        <div class="footer-links">
            <a href="{{ route('login') }}">تسجيل الدخول</a>
            <a href="{{ route('register') }}">إنشاء حساب</a>
        </div>
    </div>
</footer>

<script>
    // ميل بسيط للـ 3D مع حركة الماوس — من غير أي مكتبات
    (function () {
        var scene = document.getElementById('sceneInner');
        if (!scene || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        var raf = null, tx = 0, ty = 0;
        window.addEventListener('pointermove', function (e) {
            var w = window.innerWidth, h = window.innerHeight;
            tx = ((e.clientX / w) - 0.5) * 10;
            ty = ((e.clientY / h) - 0.5) * -8;
            if (raf) return;
            raf = requestAnimationFrame(function () {
                raf = null;
                scene.style.setProperty('--tilt-x', ty.toFixed(2) + 'deg');
                scene.style.setProperty('--tilt-y', tx.toFixed(2) + 'deg');
            });
        }, { passive: true });
    })();
</script>
</body>
</html>
