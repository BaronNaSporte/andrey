<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Заявки - печатная версия</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 12px; vertical-align: top; }
        th { background: #f2f2f2; }
        @media print { .hide-print { display: none; } }
    </style>
</head>
<body>
    <button class="hide-print" onclick="window.print()">Печать / Сохранить в PDF</button>
    <h1>Заявки</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Имя</th>
                <th>Компания</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Статус</th>
                <th>Сообщение</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($leads as $lead)
                <tr>
                    <td>{{ $lead->id }}</td>
                    <td>{{ $lead->name }}</td>
                    <td>{{ $lead->company }}</td>
                    <td>{{ $lead->phone }}</td>
                    <td>{{ $lead->email }}</td>
                    <td>{{ $lead->status }}</td>
                    <td>{{ $lead->message }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
