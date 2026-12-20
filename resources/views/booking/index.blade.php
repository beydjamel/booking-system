<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Book an Appointment · Bloom Studio</title>
    <meta name="description" content="Book your appointment online in under a minute.">
    <style>
        :root {
            --bg: #f5f5f5;
            --surface: #ffffff;
            --text: #000000;
            --muted: #666666;
            --line: #e0e0e0;
            --accent: #000000;
            --accent-2: #444444;
            --accent-ink: #ffffff;
            --accent-soft: #eeeeee;
            --busy: #f0f0f0;
            --radius: 18px;
            --shadow: 0 1px 2px rgba(0, 0, 0, .04), 0 12px 32px rgba(0, 0, 0, .06);
            --ease: cubic-bezier(.2, .8, .2, 1);
            color-scheme: light;
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --bg: #000;
                --surface: #0d0d0d;
                --text: #fff;
                --muted: #a6a6a6;
                --line: #2a2a2a;
                --accent: #fff;
                --accent-2: #bfbfbf;
                --accent-ink: #000;
                --accent-soft: #1f1f1f;
                --busy: #171717;
                --shadow: none;
                color-scheme: dark;
            }
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
        }

        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            overflow-x: hidden;
            padding: env(safe-area-inset-top, 0) 16px env(safe-area-inset-bottom, 0);
        }

        .wrap {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px 0 72px;
        }

        .ic {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .muted {
            color: var(--muted);
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            letter-spacing: -.01em;
        }

        .brand-mark {
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: var(--accent);
            color: var(--accent-ink);
            display: grid;
            place-items: center;
        }

        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 26px;
            padding: clamp(24px, 5vw, 44px);
            background: linear-gradient(135deg, var(--accent-soft), var(--surface) 70%);
            border: 1px solid var(--line);
            box-shadow: var(--shadow);
            margin-bottom: 22px;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 24px;
            align-items: center;
        }

        @media (max-width: 680px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .hero-art {
                order: -1;
            }
        }

        .eyebrow {
            display: inline-block;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 10px;
        }

        h1 {
            font-size: clamp(1.8rem, 4.6vw, 2.6rem);
            letter-spacing: -.03em;
            line-height: 1.1;
            margin: 0 0 12px;
        }

        .lead {
            color: var(--muted);
            margin: 0;
            font-size: 1.02rem;
            max-width: 40ch;
        }

        .hero-stats {
            display: flex;
            gap: 22px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .hero-stats div {
            font-size: .85rem;
            color: var(--muted);
        }

        .hero-stats strong {
            display: block;
            font-size: 1.3rem;
            color: var(--text);
        }

        .hero-art {
            position: relative;
            aspect-ratio: 1;
            width: 100%;
            max-width: 340px;
            justify-self: center;
        }

        .blob {
            animation: float 7s ease-in-out infinite;
        }

        .blob.b2 {
            animation-duration: 9s;
            animation-delay: -3s;
        }

        .bloom {
            transform-origin: 50% 50%;
            animation: bloom 6s ease-in-out infinite;
        }

        .spark {
            animation: twinkle 3s ease-in-out infinite;
        }

        .spark.s2 {
            animation-delay: -1.2s;
        }

        .spark.s3 {
            animation-delay: -2.1s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-10px)
            }
        }

        @keyframes bloom {

            0%,
            100% {
                transform: rotate(0) scale(1)
            }

            50% {
                transform: rotate(8deg) scale(1.03)
            }
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: .25;
                transform: scale(.8)
            }

            50% {
                opacity: 1;
                transform: scale(1.1)
            }
        }

        .progress {
            height: 4px;
            background: var(--line);
            border-radius: 999px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .progress-bar {
            height: 100%;
            width: 33%;
            background: linear-gradient(90deg, var(--accent), var(--accent-2));
            transition: width .6s var(--ease);
            border-radius: 999px;
        }

        .steps {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .step-pill {
            font-size: .85rem;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--busy);
            color: var(--muted);
            transition: all .3s var(--ease);
        }

        .step-pill.active {
            background: var(--accent);
            color: var(--accent-ink);
        }

        .step-pill.done {
            background: var(--accent-soft);
            color: var(--text);
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: clamp(18px, 3vw, 28px);
            overflow: hidden;
        }

        .panel[hidden] {
            display: none;
        }

        .panel.enter {
            animation: panelIn .5s var(--ease) both;
        }

        @keyframes panelIn {
            from {
                opacity: 0;
                transform: translateX(18px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .panel-title {
            margin: 0 0 16px;
            font-size: 1.2rem;
            letter-spacing: -.01em;
        }

        .services {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        }

        .service {
            position: relative;
            display: block;
            cursor: pointer;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 18px;
            transition: transform .25s var(--ease), border-color .2s, box-shadow .25s;
            opacity: 0;
            animation: rise .6s var(--ease) forwards;
            animation-delay: calc(var(--i) * 80ms);
        }

        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(14px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .service:hover {
            transform: translateY(-3px);
            border-color: var(--accent);
        }

        .service:has(input:checked) {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .service input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .service .icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--accent-soft);
            display: grid;
            place-items: center;
            margin-bottom: 12px;
            transition: transform .3s var(--ease);
        }

        .service:hover .icon-wrap {
            transform: rotate(-6deg) scale(1.05);
        }

        .service strong {
            display: block;
            font-size: 1.05rem;
            margin-bottom: 2px;
        }

        .service small {
            color: var(--muted);
            display: block;
        }

        .service .meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
            font-size: .9rem;
        }

        .price {
            font-weight: 700;
        }

        .field {
            display: grid;
            gap: 6px;
            margin-bottom: 16px;
        }

        label {
            font-weight: 600;
            font-size: .92rem;
        }

        input,
        textarea {
            font: inherit;
            color: var(--text);
            background: var(--bg);
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 12px 14px;
            width: 100%;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus,
        textarea:focus,
        button:focus-visible {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .error {
            color: var(--text);
            font-size: .85rem;
            font-weight: 600;
            margin-top: 4px;
        }

        .error-box {
            border: 1px solid var(--text);
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: .9rem;
        }

        .slots {
            display: grid;
            gap: 8px;
            grid-template-columns: repeat(auto-fill, minmax(104px, 1fr));
            margin-top: 12px;
        }

        .slot {
            font: inherit;
            font-size: .92rem;
            cursor: pointer;
            padding: 11px 6px;
            border-radius: 12px;
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--line);
            transition: transform .2s var(--ease), background .2s, border-color .2s;
            animation: pop .35s var(--ease) both;
            animation-delay: calc(var(--i) * 25ms);
        }

        @keyframes pop {
            from {
                opacity: 0;
                transform: scale(.85)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .slot:hover {
            border-color: var(--accent);
            transform: translateY(-2px);
        }

        .slot[aria-pressed="true"] {
            background: var(--accent);
            color: var(--accent-ink);
            border-color: var(--accent);
        }

        #slotMsg {
            margin-top: 10px;
            font-size: .92rem;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .btn {
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            border-radius: 12px;
            padding: 13px 22px;
            border: 1px solid transparent;
            transition: transform .15s var(--ease), box-shadow .2s, opacity .2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn:active {
            transform: scale(.97);
        }

        .btn-primary {
            background: var(--accent);
            color: var(--accent-ink);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
        }

        .btn-primary:disabled {
            opacity: .4;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-ghost {
            background: transparent;
            color: var(--text);
            border-color: var(--line);
        }

        .summary {
            display: grid;
            gap: 10px;
            margin: 8px 0 4px;
        }

        .summary div {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed var(--line);
            padding-bottom: 8px;
        }

        .summary dt {
            color: var(--muted);
        }

        .summary dd {
            margin: 0;
            font-weight: 600;
            text-align: right;
        }

        .success {
            text-align: center;
            padding: 20px 0 8px;
        }

        .success-art {
            width: 120px;
            height: 120px;
            margin: 0 auto 14px;
        }

        .success-art circle {
            fill: var(--accent-soft);
            animation: pulseIn .6s var(--ease) both;
        }

        .success-art path {
            fill: none;
            stroke: var(--text);
            stroke-width: 6;
            stroke-linecap: round;
            stroke-linejoin: round;
            stroke-dasharray: 60;
            stroke-dashoffset: 60;
            animation: draw .6s .35s var(--ease) forwards;
        }

        @keyframes pulseIn {
            from {
                transform: scale(.4);
                opacity: 0
            }

            to {
                transform: scale(1);
                opacity: 1
            }
        }

        @keyframes draw {
            to {
                stroke-dashoffset: 0
            }
        }

        @media (max-width: 520px) {
            .actions .btn {
                flex: 1;
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation: none !important;
                transition: none !important;
            }

            .service,
            .success-art path {
                opacity: 1;
                stroke-dashoffset: 0;
            }
        }
    </style>
</head>

<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="brand-mark"><svg class="ic" viewBox="0 0 24 24">
                        <path d="M12 3c3 3 3 7 0 10-3-3-3-7 0-10z" />
                        <path d="M5 12c3-3 7-3 10 0-3 3-7 3-10 0z" />
                        <path d="M12 21c-3-3-3-7 0-10 3 3 3 7 0 10z" />
                    </svg></div>
                Bloom Studio
            </div>
        </header>

        <section class="hero" aria-label="Introduction">
            <div>
                <span class="eyebrow">Hair · Color · Skin · Nails</span>
                <h1>Book your appointment in under a minute.</h1>
                <p class="lead">Pick a service, choose a time that suits you, and we will take care of the rest.</p>
                <div class="hero-stats">
                    <div><strong>4.9★</strong>Client rating</div>
                    <div><strong>24/7</strong>Online booking</div>
                    <div><strong>0</strong>Double bookings</div>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <svg viewBox="0 0 300 300" width="100%" height="100%">
                    <circle class="blob" cx="150" cy="150" r="120" fill="#888" opacity=".15" />
                    <circle class="blob b2" cx="210" cy="90" r="40" fill="#bbb" opacity=".5" />
                    <g class="bloom" transform="translate(150 150)">
                        <g fill="#000" opacity=".9">
                            <ellipse cx="0" cy="-58" rx="30" ry="46" />
                            <ellipse cx="0" cy="-58" rx="30" ry="46" transform="rotate(72)" />
                            <ellipse cx="0" cy="-58" rx="30" ry="46" transform="rotate(144)" />
                            <ellipse cx="0" cy="-58" rx="30" ry="46" transform="rotate(216)" />
                            <ellipse cx="0" cy="-58" rx="30" ry="46" transform="rotate(288)" />
                        </g>
                        <circle r="26" fill="#ccc" />
                        <circle r="8" fill="#fff" opacity=".9" />
                    </g>
                    <path class="spark" d="M55 70 l4 10 10 4 -10 4 -4 10 -4 -10 -10 -4 10 -4z" fill="#000" />
                    <path class="spark s2" d="M245 220 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z" fill="#333" />
                    <path class="spark s3" d="M250 60 l2.5 6 6 2.5 -6 2.5 -2.5 6 -2.5 -6 -6 -2.5 6 -2.5z" fill="#000" />
                </svg>
            </div>
        </section>

        @if (session('booked'))
            @php $b = session('booked'); @endphp
            <main class="card">
                <section class="success" aria-live="polite">
                    <svg class="success-art" viewBox="0 0 120 120" aria-hidden="true">
                        <circle cx="60" cy="60" r="56" />
                        <path d="M36 62 L53 78 L86 44" />
                    </svg>
                    <h2 style="margin:0 0 6px;font-size:1.4rem">You're booked!</h2>
                    <p class="lead" style="margin:0 auto 20px">
                        {{ $b['service'] }} on {{ $b['date'] }} at {{ $b['time'] }}. See you soon,
                        {{ explode(' ', $b['name'])[0] }}!
                    </p>
                    <a class="btn btn-ghost" href="{{ route('booking.index') }}">Make another booking</a>
                </section>
            </main>
        @else
            <div class="progress" aria-hidden="true">
                <div class="progress-bar" id="progressBar"></div>
            </div>

            <nav class="steps" aria-label="Booking progress">
                <span class="step-pill" data-pill="1">1. Service</span>
                <span class="step-pill" data-pill="2">2. Date &amp; time</span>
                <span class="step-pill" data-pill="3">3. Your details</span>
            </nav>

            <form id="bookingForm" class="card" method="POST" action="{{ route('booking.store') }}" novalidate
                data-initial-step="{{ $errors->has('service_id') ? 1 : (($errors->has('date') || $errors->has('time')) ? 2 : ($errors->any() ? 3 : 1)) }}">
                @csrf

                @if ($errors->any())
                    <div class="error-box" role="alert">Please check the highlighted fields.</div>
                @endif

                {{-- Step 1: service --}}
                <section class="panel enter" data-step="1" aria-labelledby="s1">
                    <h2 id="s1" class="panel-title">Choose a service</h2>
                    <div class="services">
                        @foreach ($services as $i => $service)
                            <label class="service" style="--i: {{ $i }}">
                                <input type="radio" name="service_id" value="{{ $service->id }}"
                                    data-name="{{ $service->name }}" data-price="{{ number_format($service->price) }} DA"
                                    @checked(old('service_id') == $service->id)>
                                <span class="icon-wrap" aria-hidden="true">
                                    <svg class="ic" viewBox="0 0 24 24">
                                        <path d="M12 3c3 4 6 6.5 6 10a6 6 0 0 1-12 0c0-3.5 3-6 6-10z" />
                                    </svg>
                                </span>
                                <strong>{{ $service->name }}</strong>
                                <small>{{ $service->description }}</small>
                                <span class="meta">
                                    <span class="price">{{ number_format($service->price) }} DA</span>
                                    <small>{{ $service->duration_minutes }} min</small>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('service_id')
                    <div class="error" style="margin-top:12px">{{ $message }}</div>@enderror
                    <div class="actions">
                        <span></span>
                        <button class="btn btn-primary" type="button" id="toStep2">Continue →</button>
                    </div>
                </section>

                {{-- Step 2: date and time --}}
                <section class="panel" data-step="2" hidden aria-labelledby="s2">
                    <h2 id="s2" class="panel-title">Pick a date and time</h2>
                    <div class="field">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" min="{{ now()->toDateString() }}"
                            value="{{ old('date') }}">
                        @error('date')
                        <div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div id="slotMsg" class="muted"></div>
                    <div class="slots" id="slots" role="group" aria-label="Time slots"></div>
                    <input type="hidden" name="time" id="time" value="{{ old('time') }}">
                    @error('time')
                    <div class="error" style="margin-top:12px">{{ $message }}</div>@enderror
                    <div class="actions">
                        <button class="btn btn-ghost" type="button" data-back="1">← Back</button>
                        <button class="btn btn-primary" type="button" id="toStep3" disabled>Continue →</button>
                    </div>
                </section>

                {{-- Step 3: details --}}
                <section class="panel" data-step="3" hidden aria-labelledby="s3">
                    <h2 id="s3" class="panel-title">Your details</h2>

                    <div class="field">
                        <label for="customer_name">Full name</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
                            autocomplete="name" maxlength="80">
                        @error('customer_name')
                        <div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="customer_phone">Phone</label>
                        <input id="customer_phone" name="customer_phone" type="tel" value="{{ old('customer_phone') }}"
                            autocomplete="tel" inputmode="tel" placeholder="+213 …" maxlength="20">
                        @error('customer_phone')
                        <div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="customer_email">Email <span class="muted"
                                style="font-weight:400">(optional)</span></label>
                        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}"
                            autocomplete="email" maxlength="120">
                        @error('customer_email')
                        <div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="field">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" maxlength="300">{{ old('notes') }}</textarea>
                    </div>

                    <dl class="summary">
                        <div>
                            <dt>Service</dt>
                            <dd id="sumService"></dd>
                        </div>
                        <div>
                            <dt>Date</dt>
                            <dd id="sumDate"></dd>
                        </div>
                        <div>
                            <dt>Time</dt>
                            <dd id="sumTime"></dd>
                        </div>
                        <div>
                            <dt>Total</dt>
                            <dd id="sumPrice"></dd>
                        </div>
                    </dl>

                    <div class="actions">
                        <button class="btn btn-ghost" type="button" data-back="2">← Back</button>
                        <button class="btn btn-primary" type="submit">Confirm booking</button>
                    </div>
                </section>
            </form>
        @endif
    </div>

    @if (!session('booked'))
        <script>
            (() => {
                const form = document.getElementById('bookingForm');
                const panels = [...document.querySelectorAll('[data-step]')];
                const pills = [...document.querySelectorAll('[data-pill]')];
                const bar = document.getElementById('progressBar');
                const dateInput = document.getElementById('date');
                const slotsBox = document.getElementById('slots');
                const slotMsg = document.getElementById('slotMsg');
                const timeInput = document.getElementById('time');
                const next1 = document.getElementById('toStep2');
                const next2 = document.getElementById('toStep3');
                const slotsUrl = @json(route('booking.slots'));
                const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

                const chosenService = () => form.querySelector('input[name="service_id"]:checked');

                function formatTime(hhmm) {
                    if (!hhmm) return '';
                    const [h, m] = hhmm.split(':').map(Number);
                    return `${((h + 11) % 12) + 1}:${String(m).padStart(2, '0')} ${h < 12 ? 'AM' : 'PM'}`;
                }

                function goto(n) {
                    panels.forEach(p => {
                        const show = Number(p.dataset.step) === n;
                        p.hidden = !show;
                        if (show) { p.classList.remove('enter'); void p.offsetWidth; p.classList.add('enter'); }
                    });
                    pills.forEach(p => {
                        const k = Number(p.dataset.pill);
                        p.classList.toggle('active', k === n);
                        p.classList.toggle('done', k < n);
                    });
                    bar.style.width = ({ 1: 33, 2: 66, 3: 100 })[n] + '%';
                    if (n === 3) fillSummary();
                    form.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
                }

                function fillSummary() {
                    const s = chosenService();
                    const d = new Date(dateInput.value + 'T00:00:00');
                    document.getElementById('sumService').textContent = s ? s.dataset.name : '';
                    document.getElementById('sumDate').textContent = d.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' });
                    document.getElementById('sumTime').textContent = formatTime(timeInput.value);
                    document.getElementById('sumPrice').textContent = s ? s.dataset.price : '';
                }

                function selectSlot(btn) {
                    slotsBox.querySelectorAll('.slot').forEach(x => x.setAttribute('aria-pressed', String(x === btn)));
                    timeInput.value = btn.dataset.time;
                    next2.disabled = false;
                }

                async function loadSlots(preselect = '') {
                    const s = chosenService();
                    slotsBox.innerHTML = '';
                    timeInput.value = '';
                    next2.disabled = true;
                    slotMsg.textContent = '';
                    if (!s || !dateInput.value) return;

                    slotMsg.textContent = 'Loading available times…';
                    try {
                        const url = `${slotsUrl}?service_id=${encodeURIComponent(s.value)}&date=${encodeURIComponent(dateInput.value)}`;
                        const res = await fetch(url, { headers: { Accept: 'application/json' } });
                        if (!res.ok) { slotMsg.textContent = 'Please choose a valid date.'; return; }
                        const data = await res.json();

                        if (data.closed) {
                            slotMsg.textContent = data.reason === 'past'
                                ? 'Please choose today or a future date.'
                                : 'We are closed on this day. Please choose another date.';
                            return;
                        }
                        if (!data.slots.length) {
                            slotMsg.textContent = 'No times left on this day. Please choose another date.';
                            return;
                        }

                        slotMsg.textContent = '';
                        data.slots.forEach((t, i) => {
                            const b = document.createElement('button');
                            b.type = 'button';
                            b.className = 'slot';
                            b.textContent = formatTime(t);
                            b.dataset.time = t;
                            b.style.setProperty('--i', i);
                            b.setAttribute('aria-pressed', 'false');
                            b.addEventListener('click', () => selectSlot(b));
                            slotsBox.appendChild(b);
                            if (t === preselect) selectSlot(b);
                        });
                    } catch (e) {
                        slotMsg.textContent = 'Could not load times. Please try again.';
                    }
                }

                form.querySelectorAll('input[name="service_id"]').forEach(r =>
                    r.addEventListener('change', () => { next1.disabled = false; loadSlots(); }));
                dateInput.addEventListener('change', () => loadSlots());
                next1.addEventListener('click', () => goto(2));
                next2.addEventListener('click', () => goto(3));
                document.querySelectorAll('[data-back]').forEach(b =>
                    b.addEventListener('click', () => goto(Number(b.dataset.back))));

                // Initial state (also handles returning after a validation error).
                next1.disabled = !chosenService();
                if (chosenService() && dateInput.value) loadSlots(timeInput.value);
                goto(Number(form.dataset.initialStep) || 1);
            })();
        </script>
    @endif
</body>

</html>