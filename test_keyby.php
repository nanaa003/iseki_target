<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$targets = App\Models\ScoreTarget::where('Id_Team', 10)->where('Year', 2026)->get()->keyBy('Month');
var_dump($targets->toArray());
var_dump($targets->get(2)->Target_Value ?? null);
