<?php

namespace App;

use App\Contratos\Preparavel;

class Pedido
{
    private array $itens = [];

    public function adicionarItem(Preparavel $item): void
    {
        $this->itens[] = $item;
    }

    public function calcularTotalCentavos(): int
    {
        $total = 0;

        foreach ($this->itens as $item) {
            $total += $item->getPrecoCentavos();
        }

        return $total;
    }

    public function prepararItens(): array
    {
        $mensagens = [];

        foreach ($this->itens as $item) {
            $mensagens[] = $item->getDescricao() . ': ' . $item->preparar();
        }

        return $mensagens;
    }
}