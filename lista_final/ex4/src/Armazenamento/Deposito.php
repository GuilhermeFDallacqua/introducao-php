<?php

namespace App\Armazenamento;

use App\Contratos\Armazenar;

use InvalidArgumentException;

abstract class Deposito implements Armazenar
{
    private string $identificacao;
    private int $capacidade;

    public function __construct(string $identificacao, int $capacidade)
    {
        if (trim($identificacao) === '') {
            throw new InvalidArgumentException('Identificação de depósito inválido, não deve ser vazio.');
        }

        if ($capacidade <= 0) {
            throw new InvalidArgumentException('Capacidade inválida, deve ser maior que 0.');
        }

        $this->identificacao = $identificacao;
        $this->capacidade = $capacidade;
    }

    public function getIdentificacao(): string
    {
        return $this->identificacao;
    }

    public function getCapacidade(): int
    {
        return $this->capacidade;
    }
}