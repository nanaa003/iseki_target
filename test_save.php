<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$req = new \Illuminate\Http\Request();
$req->merge([
    'category_id' => 1,
    'months' => [
        2 => ['target' => '50', 'actual' => '60']
    ]
]);

session(['login_team_id' => 10]);

$controller = app(App\Http\Controllers\Teams\TeamScoreController::class);
try {
    $controller->store($req);
    echo "STORE SUCCESS\n";
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
