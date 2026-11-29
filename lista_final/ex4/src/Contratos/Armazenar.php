<?php

namespace App\Contratos;

interface Armazenar
{
    public function getIdentificacao(): string;

    public function getCapacidade(): int;

    public function getArmazenados(): array;
}