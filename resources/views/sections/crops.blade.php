<section id="crops" class="mx-auto w-full max-w-6xl px-6 pb-20">
    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <p class="text-xs uppercase tracking-[0.3em] text-slate-500">Культуры</p>
            <h2 class="mt-4 text-3xl font-semibold text-slate-900" style="font-family: 'Playfair Display', serif;">
                Культуры в наличии и под контракт
            </h2>
        </div>
        <p class="max-w-xl text-sm text-slate-600">
            Данные в этом блоке управляются из админ-панели. Вы можете добавлять новые культуры, менять статусы и параметры качества.
        </p>
    </div>

    <div class="mt-10 grid gap-6 lg:grid-cols-2">
        @forelse ($crops as $crop)
            <div class="rounded-3xl border border-slate-900/10 bg-white p-8 shadow-lg">
                <div class="flex items-center gap-4">
                    @if ($crop->image_url)
                        <img src="{{ $crop->image_url }}" alt="{{ $crop->name }}" class="h-14 w-14 rounded-2xl object-cover">
                    @else
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-700">
                            <span class="text-sm font-semibold tracking-[0.2em]">{{ mb_strtoupper(mb_substr($crop->name, 0, 2)) }}</span>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm uppercase tracking-[0.25em] text-slate-500">{{ $crop->name }}</p>
                        <h3 class="text-2xl font-semibold text-slate-900">{{ $crop->type ?: 'Тип не указан' }}</h3>
                    </div>
                </div>
                <p class="mt-5 text-sm text-slate-600">{{ $crop->description ?: 'Описание пока не заполнено.' }}</p>
                <div class="mt-6 grid gap-3 text-sm text-slate-700">
                    <div class="flex items-center justify-between border-b border-slate-900/10 pb-3">
                        <span>Белок</span>
                        <span class="font-semibold">{{ $crop->protein !== null ? $crop->protein.'%' : '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-slate-900/10 pb-3">
                        <span>Влажность</span>
                        <span class="font-semibold">{{ $crop->moisture !== null ? $crop->moisture.'%' : '—' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Мин. партия</span>
                        <span class="font-semibold">{{ $crop->min_batch_tons ? $crop->min_batch_tons.' т' : '—' }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-3xl border border-slate-900/10 bg-white p-8 shadow-lg lg:col-span-2">
                <p class="text-sm text-slate-600">Пока нет активных культур. Добавьте их в админ-панели.</p>
            </div>
        @endforelse
    </div>
</section>
