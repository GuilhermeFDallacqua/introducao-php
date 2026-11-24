<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Pedido;
use App\Produtos\Cafe;
use App\Produtos\Cha;
use App\Produtos\Sanduiche;

$cafe = new Cafe('Arábica', 800, 200);
$cha = new Cha('Camomila', 600, 300);
$sanduiche = new Sanduiche('Presunto', 1000);

$pedido = new Pedido();

$pedido->adicionarItem($cafe);
$pedido->adicionarItem($cha);
$pedido->adicionarItem($sanduiche);

echo '=== PREPARO DO PEDIDO ===' . PHP_EOL;

foreach($pedido->prepararItens() as $mensagem) {
    echo $mensagem . PHP_EOL;
    echo PHP_EOL;
}

$totalCentavos = $pedido->calcularTotalCentavos();
$total = number_format($totalCentavos/100, 2, ',', '.');

echo "Total: R$ $total" . PHP_EOL;