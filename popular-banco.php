<?php

require_once "./vendor/autoload.php";

use Luizlins\Projeto01\Dominio\Modulos\Medico;
use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioMedico;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

echo "Populando banco com dados fictícios...\n";


$repoMedico = new RepositorioMedico();
$repoPaciente = new RepositorioPaciente();


$medicosData = [
    ["CRM/CE 12345", "DR. Rafael Almeida Costa", "Cardiologista"],
    ["CRM/SP 67890", "DRA. Juliana Martins Ribeiro", "Pediatra"],
    ["CRM/RJ 54321", "DR. Felipe Andrade Sousa ", "Neurologista"]
];

foreach ($medicosData as $m) {
    $medico = new Medico(null, $m[0], $m[1], $m[2]);
    $repoMedico->inserir($medico);
    echo "Médico(a) {$medico->recuperarNome()} adicionado com sucesso. (ID: {$medico->recuperarId()})\n";
}


$cpf_1 = '01234567890'; 

$cpfs_validos = [
    '68256585498', 
    '39030924870',
    '41759257672'
];

$pacientesData = [
    [$cpfs_validos[0], "João Victor", "11987654152", "1990-01-05"],
    [$cpfs_validos[1], "Maria Vitória", "21912345652", "1980-02-10"],
    [$cpfs_validos[2], "Francisco Daniel", "31965432131", "2000-08-20"]
];

foreach ($pacientesData as $p) {
    try {
        $telefone = new Telefone($p[2]);
        $dataNascimento = new \DateTimeImmutable($p[3]);

        $paciente = new Paciente(null, $p[0], $p[1], [$telefone], $dataNascimento);
        $repoPaciente->inserir($paciente);
        
        echo "Paciente {$paciente->recuperarNome()} adicionado com sucesso. (ID: {$paciente->recuperarId()})\n";
    } catch (\Exception $e) {
        echo "Aviso ao adicionar paciente ({$p[1]}): " . $e->getMessage() . "\n";
    }
}

echo "Dados populados com sucesso!\n";
