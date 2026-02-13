<section class="mx-auto w-full max-w-6xl px-6 pb-20">
    <div class="grid gap-8 lg:grid-cols-2">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-slate-500">FAQ</p>
            <h2 class="mt-4 text-3xl font-semibold text-slate-900" style="font-family: 'Playfair Display', serif;">
                Частые вопросы партнеров
            </h2>
            <p class="mt-4 text-sm text-slate-600">
                Если у вас есть дополнительные вопросы, напишите нам — подготовим индивидуальный расчет.
            </p>
        </div>
        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-900/10 bg-white p-5" x-data="{ open: true }">
                <button class="flex w-full items-center justify-between text-left text-sm font-semibold" type="button" @click="open = !open">
                    Какие объемы вы можете поставлять в сезон?
                    <span class="text-slate-600" x-text="open ? '−' : '+'"></span>
                </button>
                <div class="mt-3 text-sm text-slate-600" x-show="open" x-transition>
                    От 300 тонн с возможностью формирования крупных партий до 10 000 тонн в месяц.
                </div>
            </div>
            <div class="rounded-2xl border border-slate-900/10 bg-white p-5" x-data="{ open: false }">
                <button class="flex w-full items-center justify-between text-left text-sm font-semibold" type="button" @click="open = !open">
                    Как обеспечивается качество зерна?
                    <span class="text-slate-600" x-text="open ? '−' : '+'"></span>
                </button>
                <div class="mt-3 text-sm text-slate-600" x-show="open" x-transition>
                    У нас собственная лаборатория и регламент контроля. Выдаем протоколы по ключевым показателям.
                </div>
            </div>
            <div class="rounded-2xl border border-slate-900/10 bg-white p-5" x-data="{ open: false }">
                <button class="flex w-full items-center justify-between text-left text-sm font-semibold" type="button" @click="open = !open">
                    Возможна ли доставка до склада клиента?
                    <span class="text-slate-600" x-text="open ? '−' : '+'"></span>
                </button>
                <div class="mt-3 text-sm text-slate-600" x-show="open" x-transition>
                    Да, работаем с транспортными партнерами и обеспечиваем доставку по согласованному графику.
                </div>
            </div>
        </div>
    </div>
</section>
