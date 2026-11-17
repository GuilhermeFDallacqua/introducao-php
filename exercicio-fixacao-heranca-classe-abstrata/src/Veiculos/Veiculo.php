<?php

namespace App\Veiculos;

abstract class Veiculo
{
    private string $codigoIdentificacao;
    private string $modelo;

    public function __construct(string $codigoIdentificacao, string $modelo)
    {
        $this->codigoIdentificacao = $codigoIdentificacao;
        $this->modelo = $modelo;
    }

    public function getCodigoIdent(): string
    {
        return $this->codigoIdentificacao;
    }

    public function getModelo(): string
    {
        return $this->modelo;
    }

    abstract protected function calcularCobranca(): int;
}