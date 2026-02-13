<section id="contact" class="mx-auto w-full max-w-6xl px-6 pb-24">
    <div class="rounded-[2rem] border border-slate-900/10 bg-white p-10 shadow-xl">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <p class="text-xs uppercase tracking-[0.3em] text-slate-800/70">Контакты</p>
                <h2 class="mt-4 text-3xl font-semibold text-slate-900" style="font-family: 'Playfair Display', serif;">
                    Оставьте заявку, и мы подготовим коммерческое предложение
                </h2>
                <p class="mt-5 text-sm text-slate-600">
                    Форма ниже отправляет заявку напрямую в админ-панель. Там можно менять статусы и выгружать данные в CSV.
                </p>

                @if (session('lead_success'))
                    <div class="mt-4 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('lead_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('leads.store', [], false) }}" class="mt-6 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <div class="sm:col-span-2">
                        <label for="lead_name" class="mb-1 block text-sm font-medium">Имя *</label>
                        <input id="lead_name" name="name" type="text" required value="{{ old('name') }}" class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5">
                    </div>
                    <div>
                        <label for="lead_company" class="mb-1 block text-sm font-medium">Компания</label>
                        <input id="lead_company" name="company" type="text" value="{{ old('company') }}" class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5">
                    </div>
                    <div>
                        <label for="lead_phone" class="mb-1 block text-sm font-medium">Телефон *</label>
                        <input id="lead_phone" name="phone" type="tel" required value="{{ old('phone') }}" class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5" placeholder="+7 (___) ___-__-__">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="lead_email" class="mb-1 block text-sm font-medium">Email</label>
                        <input id="lead_email" name="email" type="email" value="{{ old('email') }}" class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="lead_message" class="mb-1 block text-sm font-medium">Комментарий</label>
                        <textarea id="lead_message" name="message" rows="3" class="w-full rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5">{{ old('message') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-5 py-2.5 text-sm font-semibold text-[#f7f2e8]">
                            Отправить заявку
                        </button>
                    </div>
                </form>
            </div>
            <div class="grid gap-4 text-sm text-slate-700">
                <div class="rounded-2xl bg-slate-50 p-5">
                    <p class="font-semibold text-slate-900">Адрес</p>
                    <p class="mt-2">Ростовская область, Азовский район, пос. Новое Поле</p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-5">
                    <p class="font-semibold text-slate-900">Телефон</p>
                    <p class="mt-2"><a class="text-slate-700" href="tel:+79990000000">+7 (999) 000-00-00</a></p>
                    <p class="mt-1"><a class="text-slate-700" href="tel:+79990000001">+7 (999) 000-00-01</a></p>
                </div>
                <div class="rounded-2xl bg-slate-50 p-5">
                    <p class="font-semibold text-slate-900">Email</p>
                    <p class="mt-2"><a class="text-slate-700" href="mailto:info@zolotopole.ru">info@zolotopole.ru</a></p>
                    <p class="mt-1"><a class="text-slate-700" href="mailto:sales@zolotopole.ru">sales@zolotopole.ru</a></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const phone = document.getElementById('lead_phone');
            if (!phone) return;
            phone.addEventListener('input', () => {
                const digits = phone.value.replace(/\D/g, '').slice(0, 11);
                let result = '+7';
                const core = digits.startsWith('7') ? digits.slice(1) : digits;
                if (core.length > 0) result += ' (' + core.slice(0, 3);
                if (core.length >= 4) result += ') ' + core.slice(3, 6);
                if (core.length >= 7) result += '-' + core.slice(6, 8);
                if (core.length >= 9) result += '-' + core.slice(8, 10);
                phone.value = result;
            });
        })();
    </script>
</section>
