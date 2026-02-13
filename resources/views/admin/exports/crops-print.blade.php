<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Культуры - печатная версия</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1 { margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; font-size: 12px; }
        th { background: #f2f2f2; }
        @media print { .hide-print { display: none; } }
    </style>
</head>
<body>
    <button class="hide-print" onclick="window.print()">Печать / Сохранить в PDF</button>
    <h1>Культуры</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Тип</th>
                <th>Белок</th>
                <th>Влажность</th>
                <th>Мин. партия</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($crops as $crop)
                <tr>
                    <td>{{ $crop->id }}</td>
                    <td>{{ $crop->name }}</td>
                    <td>{{ $crop->type }}</td>
                    <td>{{ $crop->protein }}</td>
                    <td>{{ $crop->moisture }}</td>
                    <td>{{ $crop->min_batch_tons }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
