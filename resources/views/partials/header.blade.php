<header class="relative z-20 border-b border-slate-900/10 bg-white/80 backdrop-blur">
    <div class="mx-auto flex w-full max-w-6xl items-center justify-between px-6 py-4" x-data="{ open: false }">
        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-md">
                <span class="text-lg font-semibold">ФХ</span>
            </div>
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Фермерское хозяйство</p>
                <p class="text-lg font-semibold">«Золотое Поле»</p>
            </div>
        </div>

        <nav class="hidden items-center gap-8 text-sm font-semibold md:flex">
            <a class="transition hover:text-slate-600" href="#about">О нас</a>
            <a class="transition hover:text-slate-600" href="#crops">Культуры</a>
            <a class="transition hover:text-slate-600" href="#process">Производство</a>
            <a class="transition hover:text-slate-600" href="#quality">Качество</a>
            <a class="transition hover:text-slate-600" href="#contact">Контакты</a>
        </nav>

        <div class="hidden items-center gap-4 md:flex">
            <a class="text-sm font-semibold text-slate-700" href="tel:+79990000000">+7 (999) 000-00-00</a>
            <a class="rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-md transition hover:bg-slate-800" href="#contact">
                Запросить КП
            </a>
        </div>

        <button
            class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-900/10 bg-white text-slate-900 md:hidden"
            type="button"
            aria-label="Открыть меню"
            @click="open = !open"
        >
            <span class="text-xl">&#9776;</span>
        </button>

        <div
            class="absolute left-0 right-0 top-full mt-0 border-t border-slate-900/10 bg-white px-6 py-6 shadow-lg md:hidden"
            x-cloak
            x-show="open"
            x-transition
        >
            <div class="flex flex-col gap-4 text-sm font-semibold">
                <a class="transition hover:text-slate-600" href="#about" @click="open = false">О нас</a>
                <a class="transition hover:text-slate-600" href="#crops" @click="open = false">Культуры</a>
                <a class="transition hover:text-slate-600" href="#process" @click="open = false">Производство</a>
                <a class="transition hover:text-slate-600" href="#quality" @click="open = false">Качество</a>
                <a class="transition hover:text-slate-600" href="#contact" @click="open = false">Контакты</a>
                <div class="flex flex-col gap-2 pt-2 text-sm font-semibold text-slate-700">
                    <a href="tel:+79990000000">+7 (999) 000-00-00</a>
                    <a href="mailto:info@zolotopole.ru">info@zolotopole.ru</a>
                </div>
                <a class="rounded-full bg-slate-900 px-5 py-2 text-center text-sm font-semibold text-white shadow-md" href="#contact" @click="open = false">
                    Запросить КП
                </a>
            </div>
        </div>
    </div>
</header>
