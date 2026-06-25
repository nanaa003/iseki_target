<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$teamId = 1;
$categoryId = 1;
$year = 2026;
$month = 1;
$targetVal = 50.5;
$actualVal = 20.2;

App\Models\ScoreTarget::updateOrCreate(
    ['Id_Team' => $teamId, 'Id_Category' => $categoryId, 'Year' => $year, 'Month' => $month],
    ['Target_Value' => $targetVal, 'Actual_Value' => null]
);

App\Models\ScoreImprovement::updateOrCreate(
    ['Id_Team' => $teamId, 'Id_Category' => $categoryId, 'Year' => $year, 'Month' => $month],
    ['Target_Value' => null, 'Actual_Value' => $actualVal]
);

$t = App\Models\ScoreTarget::where('Id_Team', $teamId)->where('Month', $month)->first();
$i = App\Models\ScoreImprovement::where('Id_Team', $teamId)->where('Month', $month)->first();

echo "Target saved: " . ($t->Target_Value ?? 'NULL') . "\n";
echo "Actual saved: " . ($i->Actual_Value ?? 'NULL') . "\n";
