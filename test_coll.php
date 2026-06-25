<?php
require __DIR__.'/vendor/autoload.php';

$c = collect([
    '1' => 'String Key 1',
    1 => 'Int Key 1'
]);

var_dump($c->get(1));
var_dump($c->get('1'));

$c2 = collect(['1' => 'String Key 1']);
var_dump($c2->get(1));
var_dump($c2->get('1'));
