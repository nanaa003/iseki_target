<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

session(['login_team_id' => 10]);
session(['login_type' => 3]);

$controller = app(App\Http\Controllers\Teams\TeamScoreController::class);
$response = $controller->index();
$html = $response->render();

if (strpos($html, 'value="50.00"') !== false) {
    echo "VALUE 50.00 FOUND IN VIEW\n";
} else {
    echo "VALUE NOT FOUND\n";
    // echo $html;
}
