<?php

namespace App\Produtos;

use App\Contratos\Preparavel;

class Sanduiche implements Preparavel
{
    private string $recheio;
    private int $precoCentavos;

    public function __construct(string $recheio, int $precoCentavos)
    {
        if (trim($recheio) === '') {
            throw new \InvalidArgumentException('Informe o recheio.');
        }

        if ($precoCentavos <= 0) {
            throw new \InvalidArgumentException('O preco em centavos deve ser maior que zero.');
        }

        $this->recheio = $recheio;
        $this->precoCentavos = $precoCentavos;
    }

    #[\Override]
    public function getDescricao(): string
    {
        return 'Sanduíche de ' . $this->recheio;
    }

    #[\Override]
    public function getPrecoCentavos(): int
    {
        return $this->precoCentavos;
    }

    #[\Override]
    public function preparar(): string
    {
        return 'Separar o pão, adicionar ' . $this->recheio . ' e montar o sanduíche';
    }
}