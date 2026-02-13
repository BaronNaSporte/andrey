<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Заявки | Админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#eee7da] text-[#21281f] antialiased">
        <main class="mx-auto w-full max-w-6xl px-6 py-10">
            <section class="rounded-3xl border border-[#d4dac8] bg-[#f3ebdd] p-8 shadow-xl shadow-[#2a3a23]/10">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-semibold">Заявки</h1>
                        <p class="mt-2 text-sm text-[#5a6654]">Заявки из формы на сайте.</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.dashboard', [], false) }}" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">В панель</a>
                        <a href="{{ route('admin.leads.export', [], false) }}" class="rounded-xl border border-[#3f5f29]/30 bg-[#4f6f34] px-4 py-2.5 text-sm font-semibold text-[#f7f2e8]">Экспорт CSV</a>
                        <a href="{{ route('admin.leads.print', [], false) }}" target="_blank" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">PDF</a>
                    </div>
                </div>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <form class="mt-5 flex items-center gap-2" method="GET" action="{{ route('admin.leads.index', [], false) }}">
                    <select name="status" class="rounded-xl border border-[#cfd6c3] bg-[#f8f3e9] px-4 py-2.5 text-sm">
                        <option value="">Все статусы</option>
                        <option value="new" @selected($status === 'new')>Новые</option>
                        <option value="in_progress" @selected($status === 'in_progress')>В работе</option>
                        <option value="done" @selected($status === 'done')>Закрытые</option>
                    </select>
                    <button type="submit" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">Фильтр</button>
                </form>

                <div class="mt-6 overflow-x-auto rounded-2xl border border-[#d8dece]">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-[#e8decc] text-[#33402b]">
                            <tr>
                                <th class="px-4 py-3">Имя</th>
                                <th class="px-4 py-3">Компания</th>
                                <th class="px-4 py-3">Контакты</th>
                                <th class="px-4 py-3">Сообщение</th>
                                <th class="px-4 py-3">Статус</th>
                                <th class="px-4 py-3 text-right">Действия</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leads as $lead)
                                <tr class="border-t border-[#d8dece] bg-[#f5eddf] align-top">
                                    <td class="px-4 py-3 font-semibold">{{ $lead->name }}</td>
                                    <td class="px-4 py-3">{{ $lead->company ?: '—' }}</td>
                                    <td class="px-4 py-3">
                                        <div>{{ $lead->phone }}</div>
                                        @if ($lead->email)
                                            <div class="text-xs text-[#5a6654]">{{ $lead->email }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 max-w-xs break-words">{{ $lead->message ?: '—' }}</td>
                                    <td class="px-4 py-3">
                                        <form method="POST" action="{{ route('admin.leads.status', $lead, false) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="rounded-lg border border-[#cfd6c3] bg-[#f8f3e9] px-2 py-1 text-xs" onchange="this.form.submit()">
                                                <option value="new" @selected($lead->status === 'new')>Новая</option>
                                                <option value="in_progress" @selected($lead->status === 'in_progress')>В работе</option>
                                                <option value="done" @selected($lead->status === 'done')>Закрыта</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-end">
                                            <form method="POST" action="{{ route('admin.leads.destroy', $lead, false) }}" onsubmit="return confirm('Удалить заявку?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                                    Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                    <td class="px-4 py-6 text-center text-[#5a6654]" colspan="6">Заявок пока нет.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-5">
                    {{ $leads->links() }}
                </div>
            </section>
        </main>
    </body>
</html>
