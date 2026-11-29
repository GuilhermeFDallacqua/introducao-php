<?php

namespace App\Armazenamento;

use InvalidArgumentException;

class Eletronico extends Item
{
    private int $numSerie;
    private int $valorPatrimonial;

    public function __construct(string $codigo, string $descricao, string $tipo, int $numSerie, int $valorPatrimonial)
    {
        if ($numSerie <= 0) {
            throw new InvalidArgumentException('O número de serie deve ser maior que 0.');
        }

        if ($valorPatrimonial <= 0) {
            throw new InvalidArgumentException('O valor patrimonial deve ser maior que 0.');
        }

        $this->numSerie = $numSerie;
        $this->valorPatrimonial = $valorPatrimonial;
        parent::__construct($codigo, $descricao, $tipo);
    }

    public function getNumSerie(): int
    {
        return $this->numSerie;
    }

    public function getValorPatrimonial(): int
    {
        return $this->valorPatrimonial;
    }
}