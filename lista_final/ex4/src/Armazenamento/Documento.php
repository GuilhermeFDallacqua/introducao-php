<?php

namespace App\Armazenamento;

use InvalidArgumentException;

class Documento extends Item
{
    private string $assunto;
    private string $responsavel;

    public function __construct(string $codigo, string $descricao, string $tipo, string $assunto, string $responsavel)
    {
        if (trim($assunto) === '') {
            throw new InvalidArgumentException('O assunto não deve ser vazio.');
        }

        if (trim($responsavel) === '') {
            throw new InvalidArgumentException('O responsavel não deve ser vazio.');
        }

        $this->assunto = $assunto;
        $this->responsavel = $responsavel;
        parent::__construct($codigo, $descricao, $tipo);
    }

    public function getAssunto(): string
    {
        return $this->assunto;
    }

    public function getResponsavel(): string
    {
        return $this->responsavel;
    }
}