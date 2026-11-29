<?php

namespace App\Armazenamento;

use App\Contratos\Objeto;

use InvalidArgumentException;

abstract class Item implements Objeto
{
    private string $codigo;
    private string $descricao;
    private string $tipo;

    public function __construct(string $codigo, string $descricao, string $tipo)
    {
        if (trim($codigo) === '') {
            throw new InvalidArgumentException('O codigo do item não deve ser vazio.');
        }

        if (trim($descricao) === '') {
            throw new InvalidArgumentException('A descrição do item não deve ser vazia.');
        }

        if (trim($tipo) === '') {
            throw new InvalidArgumentException('Tipo inválido.');
        }

        $this->codigo = $codigo;
        $this->descricao = $descricao;
        $this->tipo = $tipo;
    }

    public function getCodigo(): string
    {
        return $this->codigo;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getTipo(): string
    {
        return $this->tipo;
    }
}