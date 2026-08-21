<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

header('Content-Type: application/json');

$att = \App\Models\Attendance::first();
echo json_encode([
    'count' => \App\Models\Attendance::count(),
    'first_attendance' => $att,
    'db_connection' => \Illuminate\Support\Facades\DB::connection()->getName(),
    'db_database' => \Illuminate\Support\Facades\DB::connection()->getDatabaseName(),
]);
