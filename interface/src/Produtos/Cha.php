<?php

namespace App\Produtos;

class Cha extends Bebida
{
    private string $sabor;

    public function __construct(string $sabor, int $precoCentavos, int $volumeMl)
    {
        if (trim($sabor) === '') {
            throw new \InvalidArgumentException('Informe o sabor do chá');
        }

        parent::__construct('Chá', $precoCentavos, $volumeMl);
        $this->sabor = $sabor;
    }

    #[\Override]
    public function getDescricao(): string
    {
        return parent::getDescricao() . ', sabor ' . $this->sabor;
    }

    #[\Override]
    protected function executarPreparo(): string
    {
        return 'Realizar a infusão e retirar o infusor.';
    }
}