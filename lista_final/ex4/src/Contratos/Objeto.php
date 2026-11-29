<?php

namespace App\Contratos;

interface Objeto
{
    public function getCodigo(): string;

    public function getDescricao(): string;

    public function getTipo(): string;
}