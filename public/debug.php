<?php

use App\Models\Attendance;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

header('Content-Type: application/json');

$att = Attendance::first();
echo json_encode([
    'count' => Attendance::count(),
    'first_attendance' => $att,
    'db_connection' => DB::connection()->getName(),
    'db_database' => DB::connection()->getDatabaseName(),
]);
