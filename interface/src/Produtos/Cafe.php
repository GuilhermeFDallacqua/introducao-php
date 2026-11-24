<?php

namespace App\Produtos;

class Cafe extends Bebida
{
    private string $tipoGrao;

    public function __construct(string $tipoGrao, int $precoCentavos, int $volumeMl)
    {
        if (trim($tipoGrao) === '') {
            throw new \InvalidArgumentException('Informe o tipo de grão');
        }

        parent::__construct('Café', $precoCentavos, $volumeMl);
        $this->tipoGrao = $tipoGrao;
    }

    #[\Override]
    public function getDescricao(): string
    {
        return parent::getDescricao() . ', com grãos ' . $this->tipoGrao;
    }

    #[\Override]
    protected function executarPreparo(): string
    {
        return ' Moer os grãos e realizar a extração';
    }
}