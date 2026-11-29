<?php

namespace App\Armazenamento;

class Armario extends Deposito
{
    private array $gavetas = [];

    public function __construct(string $identificacao, int $capacidade)
    {
        parent::__construct($identificacao, $capacidade);
    }

    public function getArmazenados(): array
    {
        return $this->gavetas;
    }

    public function adicionarGaveta(Gaveta $gaveta): bool
    {
        foreach ($this->gavetas as $gavetaExistente) {
            if ($gavetaExistente->getIdentificacao() === $gaveta->getIdentificacao()) {
                echo 'Gaveta com a mesma identificação já adicionada.' . PHP_EOL;
                return false;
            }
        }

        if (count($this->gavetas) >= $this->getCapacidade()) {
            echo 'Capacidade máxima de gavetas atingida.' . PHP_EOL;
            return false;
        }

        $this->gavetas[] = $gaveta;
        return true;
    }

    public function transferirItem(Item $item, Gaveta $gavetaOriginaria, Gaveta $gavetaNova): bool
    {
        if (!in_array($gavetaOriginaria, $this->gavetas, true)) {
            echo 'Gaveta originária inexistente.' . PHP_EOL;
            return false;
        }

        if (!in_array($gavetaNova, $this->gavetas, true)) {
            echo 'Gaveta nova inexistente.' . PHP_EOL;
            return false;
        }

        if (count($gavetaNova->getArmazenados()) >= $gavetaNova->getCapacidade()) {
            echo 'Capacidade máxima da gaveta nova já atingida.' . PHP_EOL;
            return false;
        }

        $itemEncontrado = null;

        foreach ($gavetaOriginaria->getArmazenados() as $itemAtual) {
            if ($itemAtual->getCodigo() === $item->getCodigo()) {
                $itemEncontrado = $itemAtual;
                break;
            }
        }

        if ($itemEncontrado === null) {
            echo 'Item não encontrado na gaveta originária.' . PHP_EOL;
            return false;
        }

        if (!$gavetaOriginaria->removerPorCodigo($itemEncontrado->getCodigo())) {
            echo 'Não foi possível retirar o item da gaveta originária.' . PHP_EOL;
            return false;
        }

        $gavetaNova->guardarItem($this, $itemEncontrado);
        return true;
    }

    public function localizarPorCodio(Item $item): bool
    {
        foreach($this->gavetas as $i) {
            foreach($i->getArmazenados() as $j) {
                if ($j->getCodigo() === $item->getCodigo()) {
                    return true;
                }
            }
        }

        return false;
    }
}