<?php

namespace Luizlins\Projeto01\Infraestrutura\Repositorios;

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Dominio\Repositorios\RepositorioPacienteInterface;
use Luizlins\Projeto01\Infraestrutura\Persistencia\FabricaConexao;
use Luizlins\Projeto01\Infraestrutura\Configuracoes\Telefone;
use DateTimeImmutable;
use PDO;
use PDOStatement;

class RepositorioPaciente implements RepositorioPacienteInterface
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = FabricaConexao::criarConexao();
    }

    public function listar(): array
    {
        $sqlQuery = "SELECT * FROM pacientes;";
        $stmt = $this->conexao->query($sqlQuery);

        return $this->hidratacao($stmt);
    }

    public function inserir(Paciente $paciente): bool
    {
        $inserirQuery = "INSERT INTO pacientes (
            cpf, 
            nome, 
            telefone,
            data_nascimento
        ) VALUES (
            :cpf, 
            :nome, 
            :telefone,
            :data_nascimento
        );";
        $stmt = $this->conexao->prepare($inserirQuery);

        $telefones = $paciente->recuperarTelefones();
        
        $primeiroTelefone = !empty($telefones) ? preg_replace('/\D/', '', $telefones[0]->numero ?? '') : null;

        $sucesso = $stmt->execute([
            ':cpf' => preg_replace('/\D/', '', $paciente->recuperarCpf()),
            ':nome' => $paciente->recuperarNome(),
            ':telefone' => $primeiroTelefone,
            ':data_nascimento' => $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s'),
        ]);

        $paciente->definirId($this->conexao->lastInsertId());

        return $sucesso;
        
    }

    public function deletar(Paciente $paciente): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM pacientes WHERE id = ?;");
        $stmt->bindValue(1, $paciente->recuperarId(), PDO::PARAM_INT);
        return $stmt->execute();
    }
    
    public function atualizar(Paciente $paciente): bool
    {
        $atualizarQuery = "UPDATE pacientes 
                            SET 
                                cpf = :cpf, 
                                nome = :nome, 
                                telefone = :telefone,
                                data_nascimento = :data_nascimento
                            WHERE 
                                id = :id;";
        $stmt = $this->conexao->prepare($atualizarQuery);
        
        $telefones = $paciente->recuperarTelefones();
        $primeiroTelefone = !empty($telefones) ? preg_replace('/\D/', '', $telefones[0]->numero ?? '') : null;

        $stmt->bindValue(':cpf', preg_replace('/\D/', '', $paciente->recuperarCpf()));
        $stmt->bindValue(':nome', $paciente->recuperarNome());
        $stmt->bindValue(':telefone', $primeiroTelefone);
        $stmt->bindValue(':data_nascimento', $paciente->recuperarDataNascimento()->format('Y-m-d H:i:s'));
        $stmt->bindValue(':id', $paciente->recuperarId(), PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function recuperar(Paciente $paciente): bool
    {
        $recuperarQuery = "SELECT * FROM pacientes WHERE id = :id OR cpf = :cpf LIMIT 1;";
        $stmt = $this->conexao->prepare($recuperarQuery);
        
        $stmt->bindValue(':id', $paciente->recuperarId(), PDO::PARAM_INT);
        $stmt->bindValue(':cpf', preg_replace('/\D/', '', $paciente->recuperarCpf()));
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return false;
        }

    
        
        if (!$paciente->recuperarId() && isset($dados['id'])) {
            $paciente->definirId($dados['id']);
        }

        return true;
    }

    private function hidratacao(PDOStatement $stmt): array
    {
        $listaDados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $lista = [];

        foreach($listaDados as $dados) {
            $telefones = [];
            if (!empty($dados['telefone'])) {
                $telefones[] = new Telefone($dados['telefone']);
            }
            
            $lista[] = new Paciente(
                $dados['id'],
                $dados['cpf'],
                $dados['nome'],
                $telefones,
                new DateTimeImmutable($dados['data_nascimento'])
            );
        }

        return $lista;
    }
}
