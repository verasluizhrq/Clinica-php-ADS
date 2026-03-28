<?php

namespace Luizlins\Projeto01\Dominio\Modulos;

use DateTimeImmutable;
use InvalidArgumentException;

class Paciente {

    function __construct(
        private ?int $id,
        private string $cpf,
        private string $nome,
        private array $telefone,
        private DateTimeImmutable $dataNascimento
    ) {
        $this->validarCpf($cpf);
    }

    public function recuperarId(): ?int
    {
        return $this->id;
    }

    public function definirId(int $id): void
    {
        $this->id = $id;
    }

    public function recuperarCpf(): string
    {
        return $this->cpf;
    }

    public function recuperarNome(): string
    {
        return strtoupper($this->nome);
    }

    public function recuperarTelefones(): array
    {
        return $this->telefone;
    }

    public function recuperarDataNascimento(): DateTimeImmutable
    {
        return $this->dataNascimento;
    }

    private function validarCpf(string $cpf): void
    {
        $cpf = preg_replace('/[^0-9]/is', '', $cpf);

        if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
            throw new InvalidArgumentException("CPF inválido");
        }

        for ($t = 9; $t < 11; $t++) {
            for ($d = 0, $c = 0; $c < $t; $c++) {
                $d += $cpf[$c] * (($t + 1) - $c);
            }
            $d = ((10 * $d) % 11) % 10;
            if ($cpf[$c] != $d) {
                throw new InvalidArgumentException("CPF inválido");
            }
        }
    }
}