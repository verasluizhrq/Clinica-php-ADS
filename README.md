# 📋 Sistema de Gestão Médica em PHP

Um projeto educacional de **Programação Orientada a Objetos (POO)** e arquitetura de software em PHP.

---

## 📌 O que é este projeto?

Este é um sistema simples para gerenciar:
- **Médicos** (CRM, nome, especialidade)
- **Pacientes** (CPF, nome, telefones, data de nascimento)
- **Consultas** (médico, paciente, data e valor)

O objetivo é **aprender** como estruturar um projeto PHP profissional usando boas práticas de desenvolvimento focadas em design de código escalável e resiliente.

---

## 🎯 O que você vai aprender

✅ **Programação Orientada a Objetos (POO)**
- Classes, herança e interfaces
- Encapsulamento, atributos privados e métodos de acesso (getters/setters)
- Validações sólidas de negócio no construtor (Ex: cálculo matemático e regex no CPF)

✅ **Padrões de Arquitetura**
- Domain-Driven Design (DDD) - organização rígida do código separada por camadas de domínio.
- Repository Pattern - abstração do uso centralizado de SQL isolando acesso aos dados da regra de negócio.
- Factory Pattern - padronização da criação de conexões seguras por herança compartilhada.

✅ **Banco de Dados**
- Como conectar o motor do PHP ao SQLite usando a biblioteca flexível PDO.
- Operações CRUD completas (Create, Read, Update, Delete) em Médicos e Pacientes.
- Prevenção ativa de Injection via Prepared Statements nas queries.

✅ **Autoloading com Composer**
- O padrão global corporativo PSR-4 e organização automática de diretórios (namespaces).
- Carregamento dinâmico sem necessitar dos clássicos mapeamentos `require_once()`.

---

## 📂 Estrutura do Projeto

```text
PROJETO-01/
│
├── composer.json                    # Configuração do Composer (Autoloader)
├── banco.sqlite                     # Banco de dados SQLite persistente
│
├── index.php                        # Exemplo base: Instanciar objetos estruturais
├── sql.php                          # Criação estrutural (SCHEMA) das tabelas no banco
├── popular-banco.php                # Script automatizado p/ popular o SQLite falsamente
├── inserir-medico.php               # Exemplo: Adicionar médico pontual
├── listar-medicos.php               # Exemplo: Listar médicos em tabela array
├── atualizar-medico.php             # Exemplo: Modificar registro do médico
├── remover-medico.php               # Exemplo: Deletar via exclusão hard delete médico
│
└── src/                             # Código vivo da aplicação roteada pela PSR-4
    │
    ├── Dominio/                     # REGRAS DE NEGÓCIO DO PRODUTO (independente)
    │   ├── Modulos/                 # Entidades e Value Objects (coração do sistema)
    │   │   ├── Medico.php           # Representação modular do Médico
    │   │   ├── Paciente.php         # Representação do Paciente contendo validador strict de CPF
    │   │   └── Consulta.php         # Representação agrupadora estática da Consulta
    │   │
    │   └── Repositorios/            # Contratos (interfaces de promessa estrita)
    │       ├── RepositorioMedicoInterface.php
    │       └── RepositorioPacienteInterface.php
    │
    └── Infraestrutura/              # DETALHES TÉCNICOS (ferramentas e implementações reais)
        ├── Configuracoes/           # Helpers estáticos ou utilitários
        │   └── Telefone.php         # Validador regex de ddd numérico brasileiro
        │
        ├── Persistencia/            # Conexão direta com motores de bancos
        │   └── FabricaConexao.php   # Função de fabricação central das requisições PDO
        │
        └── Repositorios/            # Implementações (Onde a abstração constrói os SQLs)
            ├── RepositorioMedico.php
            └── RepositorioPaciente.php
```

> **💡 Dica:** A separação arquitetônica do projeto busca a clareza; A pasta `Dominio` abriga apenas a essência imutável dos moldes, independente de banco de dados e APIs web. A magia externa acontece na pasta de `Infraestrutura`.

---

## 🔧 Requisitos Corrigidos

- **PHP 8.0+** (com tipagem forte, extensões operantes como: `pdo_sqlite`, `curl`, `mbstring`, `openssl`).
- **Composer** (gerenciador de dependências rodando local como `.phar` ou máquina).
- **SQLite3** (banco de dados leve e portátil ativado em ambiente de testes curtos).

---

## 🚀 Como Usar e Testar

### 1️⃣ Inicialização e Instalação

```bash
# Entre na sua pasta gerada do projeto
cd PROJETO-01

# Realize a indexação global das pastas (PSR-4) via config atual
php composer.phar install
# ou
php composer.phar dump-autoload
```

### 2️⃣ Gerar os Schemas no Banco SQLite

```bash
# Execute o arquivo gerador contendo o CREATE TABLE
php sql.php

# (Isso vai popular com tabelas para medicos e pacientes nativamente)
```

### 3️⃣ Injeção Automática de Dados no Banco (Mock Seed)

Foi desenvolvido o script autônomo e validado contendo chamadas aos Repositórios para povoar sua aplicação instantaneamente.
```bash
# Adiciona 3 médicos e 3 pacientes validados pelas interfaces de infraestrutura
php popular-banco.php
```

### 4️⃣ Acessando os Demais Exemplos
```bash
# Executar as demonstrações de POO complexa
php index.php

# Testes de operações CRUD sobre a entidade associada (Medico)
php listar-medicos.php
php inserir-medico.php
php atualizar-medico.php
php remover-medico.php
```

---

## 📚 Conceitos Principais Aplicados

### 🏗️ Domain-Driven Design (DDD)

A aplicação é fragmentada usando design de domínios visando escalabilidade no controle da interface do usuário de ponta a ponta:

**Camada de Domínio** (`src/Dominio/`)
- Contém exclusivas **regras de negócio** reais da regra hospitalar médica.
- A camada bloqueia interrupções SQL PDO dentro do contexto primitivo, apenas fornecem o transporte.
- *Exemplo Exclusivo:* O modelo `Paciente.php` encapsulou um verificador regex acoplado com uma checagem restrita matemática padrão local para os dígitos de CPFs (caso rejeite, aborta a compilação local da rota via lançamento de um Exception).

**Camada de Infraestrutura** (`src/Infraestrutura/`)
- Local destinado a conter toda e qualquer **implementação técnica/tecnológica**.
- *Exemplo Exclusivo:* Uma formatação unificada da array de `$telefones[]`, ao chegar em `RepositorioPaciente.php`, é capturada de seu índice matriz e simplificada limpa para seu armazenamento seguro no limitador do Schema `VARCHAR(11)`.

### 📦 Padrão de Repositório

Desenhado exclusivamente para combater funções caóticas amontoadas, gerando chamadas puras e explícitas:

```php
// ✅ Abstração Polida: A lógica complexa fica escondida na Interface.
$repositorio = new RepositorioPaciente();
$sucesso = $repositorio->inserir($paciente);
```

### 🔐 Segurança Garantida (Prepared Statements)

O código foge categoricamente do engessamento inseguro aplicando _binding_ PDO por padrão natural de sistema.
```php
$stmt = $conexao->prepare("SELECT * FROM medicos WHERE crm = ? LIMIT 1;");
$stmt->execute([$crmSeguro]); 
```

---

## 🛠️ Evoluções Recentes Integradas na Prática

Baseado nos exercícios e escopos didáticos, estas novas integrações compõem as bibliotecas estendidas desta revisão do repositório:

1. **Getters Universais**: Aplicação dos métodos `recuperar...()` permitindo acesso a atributos protegidos em **Paciente** e **Consulta**.
2. **Construtores Flexíveis (`?int $id`)**: Atualização no controle do banco e entidades aceitando valores unânimes de indexadores.
3. **Validação Estrita do Documento no Core:** Lógica complexa de Módulo Mod 11 implementada intrinsecamente gerando o bloqueio primário a strings incorretas.
4. **Infraestrutura Paralela Espelhada:** Início à expansão real da entidade construindo de zero o modelo `RepositorioPacienteInterface` e sua extensão interligada `RepositorioPaciente`. 
5. **Automação Scriptada de Setup:** Construção e integração utilitária ágil de preenchimento (`popular-banco.php`) suportado por lógica auto validadora.
6. **Polimento Semântico (PSR-4):** Adequação geral das chamadas dos arquivos root aos caminhos de hierarquia completos e declarativos do repositório.

## 👨‍💼 Autor Base
**Luiz Lins** - Criador e arquiteto de ensino.
**Email:** luizmagao@gmail.com

---
*Este código possui propósitos e visões acadêmicas/educacionais exclusivas.*
