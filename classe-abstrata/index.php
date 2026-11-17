<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Personagens\Guerreiro;
use App\Personagens\Mago;

$guerreiro = new Guerreiro('Bjorn', 'Machado');
$mago = new Mago('Merlin', 'fogo');

echo $guerreiro->apresentar() . PHP_EOL;
echo $mago->apresentar() . PHP_EOL;

echo PHP_EOL;

echo $guerreiro->atacar() . PHP_EOL;
echo $mago->atacar() . PHP_EOL;

echo PHP_EOL;

echo 'Energia do Bjorn: ' . $guerreiro->getEnergia() . PHP_EOL;
echo 'Energia do Merlin: ' . $mago->getEnergia() . PHP_EOL;