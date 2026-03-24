-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS gestao_escolar;
USE gestao_escolar;

-- Tabela de Usuários
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('aluno', 'professor', 'administrador') NOT NULL DEFAULT 'aluno',
    turma VARCHAR(50),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Avisos
CREATE TABLE avisos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    data_publicacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    criado_por INT NOT NULL,
    FOREIGN KEY (criado_por) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabela de Atividades
CREATE TABLE atividades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    prazo DATE NOT NULL,
    turma VARCHAR(50) NOT NULL,
    criada_por INT NOT NULL,
    criada_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (criada_por) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Inserir usuários de teste
INSERT INTO usuarios (nome, email, senha, tipo, turma) VALUES
('Admin User', 'admin@escola.com', '$2y$10$92IXUNpkm1PHmUJqvHCHReODlWA4vVBiHlLwLvBEo7PK0u8Pq3HO.', 'administrador', NULL),
('João Professor', 'joao@escola.com', '$2y$10$92IXUNpkm1PHmUJqvHCHReODlWA4vVBiHlLwLvBEo7PK0u8Pq3HO.', 'professor', NULL),
('Maria Aluna', 'maria@escola.com', '$2y$10$92IXUNpkm1PHmUJqvHCHReODlWA4vVBiHlLwLvBEo7PK0u8Pq3HO.', 'aluno', '9º A'),
('Pedro Aluno', 'pedro@escola.com', '$2y$10$92IXUNpkm1PHmUJqvHCHReODlWA4vVBiHlLwLvBEo7PK0u8Pq3HO.', 'aluno', '9º B');

-- Inserir avisos de teste
INSERT INTO avisos (titulo, descricao, criado_por) VALUES
('Recesso Escolar', 'A escola estará fechada de 20 a 27 de abril para manutenção.', 1),
('Festa de Encerramento', 'Convite para a festa de encerramento do ano letivo. Todos são bem-vindos!', 1);