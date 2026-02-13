<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('meta_title', config('app.name', 'Фермерское хозяйство'))</title>
        <meta name="description" content="@yield('meta_description', env('APP_DESCRIPTION', 'Производство и поставка зерновых культур с контролем качества и прозрачной логистикой.'))">
        <meta property="og:title" content="@yield('meta_title', config('app.name', 'Фермерское хозяйство'))">
        <meta property="og:description" content="@yield('meta_description', env('APP_DESCRIPTION', 'Производство и поставка зерновых культур с контролем качества и прозрачной логистикой.'))">
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url()->current() }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=space+grotesk:400,500,600,700&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=cormorant+garamond:500,600,700&display=swap" rel="stylesheet" />

        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Space Grotesk', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                            display: ['Cormorant Garamond', 'ui-serif', 'Georgia', 'serif'],
                        },
                    },
                },
            }
        </script>
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @if (env('YANDEX_METRIKA_ID'))
            <script>
                (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
                m[i].l=1*new Date();for (var j=0;j<document.scripts.length;j++) {if (document.scripts[j].src===r) { return; }}
                k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
                (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");
                ym({{ env('YANDEX_METRIKA_ID') }}, "init", { clickmap:true, trackLinks:true, accurateTrackBounce:true });
            </script>
        @endif

        <style>
            [x-cloak] { display: none !important; }

            :root {
                --bg: #f4f0e6;
                --bg-soft: #f3ecdf;
                --ink: #21271f;
                --muted: #5f6b5b;
                --line: #cfd6c5;
                --brand: #4f6f34;
                --brand-strong: #3d5927;
                --card: #f2ebde;
            }

            body {
                color: var(--ink) !important;
                background:
                    radial-gradient(circle at 8% 15%, rgba(79, 111, 52, 0.2), transparent 40%),
                    radial-gradient(circle at 90% 18%, rgba(196, 154, 73, 0.18), transparent 38%),
                    linear-gradient(180deg, #f9f5eb 0%, #f1ebdf 55%, #ece4d7 100%) !important;
                font-family: 'Space Grotesk', sans-serif !important;
            }

            body::before {
                content: '';
                position: fixed;
                inset: 0;
                pointer-events: none;
                z-index: 1;
                opacity: 0.08;
                background-image:
                    linear-gradient(45deg, rgba(0, 0, 0, 0.28) 25%, transparent 25%),
                    linear-gradient(-45deg, rgba(0, 0, 0, 0.28) 25%, transparent 25%);
                background-size: 4px 4px;
            }

            .relative.overflow-hidden {
                position: relative;
                z-index: 2;
            }

            header {
                position: sticky;
                top: 0;
                border-color: #d6ddcb !important;
                background: rgba(250, 246, 238, 0.9) !important;
                backdrop-filter: blur(14px);
            }

            footer {
                border-color: #d9dfd0 !important;
                background: rgba(253, 249, 240, 0.88) !important;
            }

            section {
                position: relative;
            }

            section .rounded-2xl,
            section .rounded-3xl,
            section .rounded-\[2rem\] {
                border-color: #d8dece !important;
                background: linear-gradient(180deg, rgba(246, 238, 223, 0.96), rgba(236, 228, 210, 0.94)) !important;
                box-shadow: 0 20px 45px -30px rgba(41, 53, 35, 0.5) !important;
            }

            h1, h2 {
                color: #1b2618 !important;
                letter-spacing: -0.02em;
                font-family: 'Cormorant Garamond', serif !important;
            }

            h3 {
                color: #24311f !important;
            }

            p {
                color: #5d6758 !important;
            }

            .text-slate-500,
            .text-slate-600,
            .text-slate-700 {
                color: var(--muted) !important;
            }

            .text-slate-900,
            .text-slate-800,
            .text-slate-800\/70,
            .text-slate-700\/70 {
                color: var(--ink) !important;
            }

            a.rounded-full.bg-slate-900,
            .bg-slate-900 {
                background: linear-gradient(120deg, var(--brand), var(--brand-strong)) !important;
                color: #f7f2e8 !important;
                border: 1px solid rgba(49, 70, 31, 0.28);
            }

            .border-slate-900\/10,
            .border-slate-900\/20,
            .border-slate-900\/40 {
                border-color: var(--line) !important;
            }

            .bg-white,
            .bg-white\/80,
            .bg-white\/60,
            .bg-slate-50,
            .bg-slate-100 {
                background-color: var(--card) !important;
            }

            main section {
                animation: rise-in 0.8s ease both;
            }

            main section:nth-of-type(2) { animation-delay: 0.07s; }
            main section:nth-of-type(3) { animation-delay: 0.11s; }
            main section:nth-of-type(4) { animation-delay: 0.16s; }
            main section:nth-of-type(5) { animation-delay: 0.22s; }
            main section:nth-of-type(6) { animation-delay: 0.28s; }

            @keyframes rise-in {
                from {
                    opacity: 0;
                    transform: translateY(16px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 768px) {
                h1 {
                    line-height: 1.02 !important;
                }

                section .rounded-\[2rem\] {
                    border-radius: 1.4rem !important;
                }
            }
        </style>
    </head>
    <body class="bg-[#f3f1ec] font-sans text-slate-900 antialiased">
        <div class="relative overflow-hidden">
            <div class="pointer-events-none absolute -top-40 right-0 h-96 w-96 rounded-full bg-[#efe9df] blur-3xl"></div>

            @include('partials.header')

            <main class="relative z-10">
                @yield('content')
            </main>

            @include('partials.footer')
        </div>
    </body>
</html>
