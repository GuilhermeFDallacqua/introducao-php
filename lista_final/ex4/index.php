<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Armazenamento\Armario;
use App\Armazenamento\Documento;
use App\Armazenamento\Eletronico;
use App\Armazenamento\Gaveta;
use App\Armazenamento\Papelaria;

$armario1 = new Armario('A1', 2);
$gaveta1A = new Gaveta('G1-A', 3);
$gaveta1B = new Gaveta('G1-B', 2);
$armario1->adicionarGaveta($gaveta1A);
$armario1->adicionarGaveta($gaveta1B);

$armario2 = new Armario('A2', 3);
$gaveta2A = new Gaveta('G2-A', 3);
$gaveta2B = new Gaveta('G2-B', 1);
$gaveta2C = new Gaveta('G2-C', 2);
$armario2->adicionarGaveta($gaveta2A);
$armario2->adicionarGaveta($gaveta2B);
$armario2->adicionarGaveta($gaveta2C);

$armario3 = new Armario('A3', 2);
$armarios = [$armario1, $armario2, $armario3];

$doc1 = new Documento('dejiwe', 'RG', 'Documento', 'Documento', 'Cleber Machado');
$doc2 = new Documento('mcoweirj', 'Documento pessoal', 'Documento', 'Fatura', 'Roberta');
$eq1 = new Eletronico('kdjewo', 'Placa de solda', 'Eletronico', 123, 10);
$eq2 = new Eletronico('iodejwoi', 'Esp-32', 'Eletronico', 124, 20);
$pap1 = new Papelaria('kjvneoi', 'Papel', 'Papelaria', 'Shein', 12);
$pap2 = new Papelaria('1cknm', 'Tesoura sem ponta', 'Papelaria', 'Dior', 15);

echo '--- Guardando ---' . PHP_EOL;
$gaveta1A->guardarItem($armario1, $doc1);
$gaveta1A->guardarItem($armario1, $eq1);
$gaveta1B->guardarItem($armario1, $pap1);
$gaveta2A->guardarItem($armario2, $doc2);
$gaveta2B->guardarItem($armario2, $eq2);
$gaveta2A->guardarItem($armario2, $pap2);

echo PHP_EOL . '--- Transferência válida (G2-A -> G2-C) ---' . PHP_EOL;
$armario2->transferirItem($pap2, $gaveta2A, $gaveta2C);

echo PHP_EOL . '--- Retirada (DOC-002) ---' . PHP_EOL;
$gaveta2A->retirarItem($armario2->getArmazenados(), $doc2);

echo PHP_EOL . '--- Transferência sem espaço (EQ-001 -> G2-B) ---' . PHP_EOL;
$armario1->transferirItem($eq1, $gaveta1A, $gaveta2B);

echo PHP_EOL . '--- Auditoria ---' . PHP_EOL;
$total = 0;
$qtdDoc = 0;
$qtdEq = 0;
$qtdPap = 0;
$somaValores = 0.0;

foreach ($armarios as $armario) {
    echo 'Armário ' . $armario->getIdentificacao() . PHP_EOL;
    $gavetas = $armario->getArmazenados();

    if ($gavetas === []) {
        echo ' (vazio)' . PHP_EOL;
        continue;
    }

    foreach ($gavetas as $gaveta) {
        echo '  Gaveta ' . $gaveta->getIdentificacao() . PHP_EOL;
        $itens = $gaveta->getArmazenados();

        if ($itens === []) {
            echo '  (vazia)' . PHP_EOL;
            continue;
        }

        $local = 'Armário ' . $armario->getIdentificacao() . ' > Gaveta ' . $gaveta->getIdentificacao();

        foreach ($itens as $item) {
            $total++;
            $tipo = $item->getTipo();

            if ($tipo === 'Documento') {
                $qtdDoc++;
                echo '    [Documento] ' . $item->getCodigo() . ' | ' . $item->getDescricao() . ' | ' . $item->getAssunto() . ' | ' . $item->getResponsavel() . ' | ' . $local . PHP_EOL;
            } elseif ($tipo === 'Eletronico') {
                $qtdEq++;
                $somaValores += $item->getValorPatrimonial();
                $valor = number_format($item->getValorPatrimonial(), 2, ',', '.');
                echo '    [Eletrônico] ' . $item->getCodigo() . ' | ' . $item->getDescricao() . ' | Série: ' . $item->getNumSerie() . ' | R$ ' . $valor . ' | ' . $local . PHP_EOL;
            } elseif ($tipo === 'Papelaria') {
                $qtdPap++;
                $somaValores += $item->getValorUni();
                $valor = number_format($item->getValorUni(), 2, ',', '.');
                echo '    [Papelaria] ' . $item->getCodigo() . ' | ' . $item->getDescricao() . ' | Marca: ' . $item->getMarca() . ' | R$ ' . $valor . ' | ' . $local . PHP_EOL;
            }
        }
    }
}

$somaFmt = number_format($somaValores, 2, ',', '.');
echo PHP_EOL . 'Total de itens: ' . $total . PHP_EOL;
echo 'Documentos: ' . $qtdDoc . ' | Eletrônicos: ' . $qtdEq . ' | Papelaria: ' . $qtdPap . PHP_EOL;
echo 'Soma dos valores: R$ ' . $somaFmt . PHP_EOL;