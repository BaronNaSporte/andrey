<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('db:backup', function () {
    $database = database_path('database.sqlite');
    $backupDir = storage_path('app/backups');

    if (! file_exists($database)) {
        $this->error('Файл базы данных не найден: '.$database);
        return;
    }

    if (! is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }

    $timestamp = now()->format('Ymd_His');
    $target = $backupDir."/database_{$timestamp}.sqlite";
    copy($database, $target);

    $this->info('Резервная копия создана: '.$target);
})->purpose('Create a SQLite backup in storage/app/backups');

Schedule::command('db:backup')->dailyAt('02:00');
