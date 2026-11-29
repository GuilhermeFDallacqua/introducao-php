<?php

namespace App\Armazenamento;

class Gaveta extends Deposito
{
    private array $itens = [];

    public function __construct(string $identificacao, int $capacidade)
    {
        parent::__construct($identificacao, $capacidade);
    }

    public function getArmazenados(): array
    {
        return $this->itens;
    }

    public function removerPorCodigo(string $codigo): bool
    {
        foreach ($this->itens as $indice => $itemAtual) {
            if ($itemAtual->getCodigo() === $codigo) {
                unset($this->itens[$indice]);
                $this->itens = array_values($this->itens);
                return true;
            }
        }

        return false;
    }

    public function guardarItem(Armario $armario, Item $item): bool
    {
        if (count($this->itens) >= $this->getCapacidade()) {
            echo 'Capacidade máxima da gaveta já atingida.' . PHP_EOL;
            return false;
        }

        foreach ($armario->getArmazenados() as $i) {
            foreach ($i->getArmazenados() as $j) {
                if ($j->getCodigo() === $item->getCodigo()) {
                    echo 'Item já armazenado em uma gaveta.' . PHP_EOL;
                    return false;
                }
            }
        }

        $this->itens[] = $item;
        return true;
    }

    public function retirarItem(array $armario, Item $item): bool
    {
        foreach ($armario as $gaveta) {
            if ($gaveta->removerPorCodigo($item->getCodigo())) {
                return true;
            }
        }

        echo 'Item não encontrado' . PHP_EOL;
        return false;
    }
}