<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Personagens\Personagem;
use App\Personagens\Guerreiro;
use App\Personagens\Mago;

# demonstrar uma aplicação de polimorfismo

function realizarTurno(Personagem $personagem): void
{
    echo $personagem->apresentar() . PHP_EOL;
    echo $personagem->atacar() . PHP_EOL;

    echo 'Energia restante: ' . $personagem->getEnergia() . PHP_EOL;
}

$personagens = [
    new Guerreiro('Thor', 'Martelo'),
    new Mago('Gandalf', 'luz'),
    new Guerreiro('Kratos', 'espada')
];

foreach($personagens as $personagem) {
    realizarTurno($personagem);
}