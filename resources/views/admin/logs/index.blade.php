<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Логи | Админ-панель</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="min-h-screen bg-[#eee7da] text-[#21281f] antialiased">
        <main class="mx-auto w-full max-w-6xl px-6 py-10">
            <section class="rounded-3xl border border-[#d4dac8] bg-[#f3ebdd] p-8 shadow-xl shadow-[#2a3a23]/10">
                <div class="mb-6 flex items-center justify-between">
                    <h1 class="text-3xl font-semibold">Логи действий</h1>
                    <a href="{{ route('admin.dashboard', [], false) }}" class="rounded-xl border border-[#cfd6c3] bg-[#efe6d7] px-4 py-2.5 text-sm font-semibold">В панель</a>
                </div>
                <div class="overflow-x-auto rounded-2xl border border-[#d8dece]">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-[#e8decc]">
                            <tr>
                                <th class="px-4 py-3">Дата</th>
                                <th class="px-4 py-3">Пользователь</th>
                                <th class="px-4 py-3">Действие</th>
                                <th class="px-4 py-3">Сущность</th>
                                <th class="px-4 py-3">IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($logs as $log)
                                <tr class="border-t border-[#d8dece] bg-[#f5eddf]">
                                    <td class="px-4 py-3">{{ $log->created_at?->format('d.m.Y H:i:s') }}</td>
                                    <td class="px-4 py-3">{{ $log->user_id ?: 'system' }}</td>
                                    <td class="px-4 py-3">{{ $log->action }}</td>
                                    <td class="px-4 py-3">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                                    <td class="px-4 py-3">{{ $log->ip_address }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-5">{{ $logs->links() }}</div>
            </section>
        </main>
    </body>
</html>
