<?php

namespace App\Veiculos;

use InvalidArgumentException;

class Carro extends Veiculo
{
    private int $quantidadePortas;

    public function __construct(string $codigoIdentificacao, string $modelo, int $quantidadePortas) 
    {
        parent::__construct($codigoIdentificacao, $modelo);
        $this->quantidadePortas = $quantidadePortas;

        if ($this->quantidadePortas < 0) {
            throw new InvalidArgumentException("Quantidade de portas inválida, o carro deve conter uma quantidade de portas positiva.");
        }
    }

    #[\Override]
    public function calcularCobranca(): int
    {
        return 
    }
}