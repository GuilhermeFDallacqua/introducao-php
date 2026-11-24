<?php

namespace App\Produtos;

use App\Contratos\Preparavel;

abstract class Bebida implements Preparavel
{
    private string $nome;
    private int $precoCentavos;
    private int $volumeMl;

    public function __construct(string $nome, int $precoCentavos, int $volumeMl)
    {
        if (trim($nome) === '') {
            throw new \InvalidArgumentException('O nome da bebida não pode ser vazio');
        }

        if ($precoCentavos <= 0) {
            throw new \InvalidArgumentException('O preço deve ser positivo');
        }

        if ($volumeMl <= 0) {
            throw new \InvalidArgumentException('O volume deve ser positivo');
        }

        $this->nome = $nome;
        $this->precoCentavos = $precoCentavos;
        $this->volumeMl = $volumeMl;

    }

    #[\Override]
    public function getDescricao(): string
    {
        return $this->nome . ' de ' . $this->volumeMl . ' ml';
    }

    #[\Override]
    public function getPrecoCentavos(): int
    {
        return $this->precoCentavos;
    }

    #[\Override]
    final public function preparar(): string
    {
        return 'Aquecer água para ' . $this->getDescricao() . '. ' . $this->executarPreparo();
    }

    abstract protected function executarPreparo(): string;
}