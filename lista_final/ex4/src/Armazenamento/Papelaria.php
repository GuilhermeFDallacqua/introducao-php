<?php

namespace App\Armazenamento;

use InvalidArgumentException;

class Papelaria extends Item
{
    private string $marca;
    private float $valorUni;

    public function __construct(string $codigo, string $descricao, string $tipo, string $marca, float $valorUni)
    {
        if (trim($marca) === '') {
            throw new InvalidArgumentException('A marca não deve ser vazia');
        }

        if ($valorUni <= 0) {
            throw new InvalidArgumentException('O valor unitário deve ser maior que 0.');
        }

        $this->marca = $marca;
        $this->valorUni = $valorUni;
        parent::__construct($codigo, $descricao, $tipo);
    }

    public function getMarca(): string
    {
        return $this->marca;
    }

    public function getValorUni(): float
    {
        return $this->valorUni;
    }
}