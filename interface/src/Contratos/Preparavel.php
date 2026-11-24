<?php

namespace App\Contratos;

interface Preparavel
{
    public function getDescricao(): string;

    public function getPrecoCentavos(): int;

    public function preparar(): string;
}