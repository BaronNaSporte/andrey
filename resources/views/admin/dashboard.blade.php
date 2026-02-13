<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#eee7da] text-[#21281f] antialiased">
        <main class="mx-auto w-full max-w-6xl px-6 py-10">
            <section class="rounded-3xl border border-[#d4dac8] bg-[#f3ebdd] p-8 shadow-xl shadow-[#2a3a23]/10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-semibold">Админ-панель</h1>
                        <p class="mt-2 text-sm text-[#5a6654]">Управление контентом и заявками.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout', [], false) }}">
                        @csrf
                        <button type="submit" class="rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-4 py-2.5 text-sm font-semibold text-[#f7f2e8]">
                            Выйти
                        </button>
                    </form>
                </div>

                <div class="mt-8 grid gap-4 md:grid-cols-3">
                    <article class="rounded-2xl border border-[#d8dece] bg-[#efe6d7] p-5">
                        <p class="text-sm text-[#5f6a59]">Культуры</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $cropsCount }}</p>
                        <a href="{{ route('admin.crops.index', [], false) }}" class="mt-3 inline-block text-sm font-semibold text-[#3f5f29]">Открыть</a>
                    </article>
                    <article class="rounded-2xl border border-[#d8dece] bg-[#efe6d7] p-5">
                        <p class="text-sm text-[#5f6a59]">Новые заявки</p>
                        <p class="mt-2 text-3xl font-semibold">{{ $newLeadsCount }}</p>
                        <a href="{{ route('admin.leads.index', [], false) }}" class="mt-3 inline-block text-sm font-semibold text-[#3f5f29]">Открыть</a>
                    </article>
                    <article class="rounded-2xl border border-[#d8dece] bg-[#efe6d7] p-5">
                        <p class="text-sm text-[#5f6a59]">Экспорт</p>
                        <div class="mt-3 flex gap-2">
                            <a href="{{ route('admin.crops.export', [], false) }}" class="rounded-lg border border-[#cfd6c3] bg-[#f6efe3] px-3 py-2 text-xs font-semibold">CSV культур</a>
                            <a href="{{ route('admin.leads.export', [], false) }}" class="rounded-lg border border-[#cfd6c3] bg-[#f6efe3] px-3 py-2 text-xs font-semibold">CSV заявок</a>
                            <a href="{{ route('admin.crops.print', [], false) }}" target="_blank" class="rounded-lg border border-[#cfd6c3] bg-[#f6efe3] px-3 py-2 text-xs font-semibold">PDF культур</a>
                            <a href="{{ route('admin.leads.print', [], false) }}" target="_blank" class="rounded-lg border border-[#cfd6c3] bg-[#f6efe3] px-3 py-2 text-xs font-semibold">PDF заявок</a>
                        </div>
                        <a href="{{ route('admin.logs.index', [], false) }}" class="mt-3 inline-block text-sm font-semibold text-[#3f5f29]">Логи действий</a>
                    </article>
                </div>

                <div class="mt-8">
                    <h2 class="text-xl font-semibold">Последние заявки</h2>
                    <div class="mt-3 overflow-x-auto rounded-2xl border border-[#d8dece]">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-[#e8decc]">
                                <tr>
                                    <th class="px-4 py-3">Имя</th>
                                    <th class="px-4 py-3">Телефон</th>
                                    <th class="px-4 py-3">Статус</th>
                                    <th class="px-4 py-3">Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentLeads as $lead)
                                    <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                        <td class="px-4 py-3">{{ $lead->name }}</td>
                                        <td class="px-4 py-3">{{ $lead->phone }}</td>
                                        <td class="px-4 py-3">{{ $lead->status }}</td>
                                        <td class="px-4 py-3">{{ $lead->created_at?->format('d.m.Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                        <td class="px-4 py-5 text-center text-[#5f6a59]" colspan="4">Заявок пока нет.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </body>
</html>
