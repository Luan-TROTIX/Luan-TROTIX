CREATE DATABASE IF NOT EXISTS trotix
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE trotix;

CREATE TABLE IF NOT EXISTS clientes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  papel ENUM('aluno', 'admin') NOT NULL DEFAULT 'aluno',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cursos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(120) NOT NULL,
  nivel VARCHAR(50) NOT NULL,
  resumo VARCHAR(255) NOT NULL,
  carga_horaria INT UNSIGNED NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  ordem_exibicao INT NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS matriculas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT UNSIGNED NOT NULL,
  curso_id INT UNSIGNED NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unico_cliente_curso (cliente_id, curso_id),
  CONSTRAINT fk_matriculas_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
  CONSTRAINT fk_matriculas_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS login_tentativas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  sucesso TINYINT(1) NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_email_data (email, criado_em)
);

INSERT INTO clientes (nome, email, senha, papel)
SELECT 'Administrador', 'admin@trotix.com', '$2y$10$53/HM4x4PQ5K0yD0dG2Qf.hiqsSV7.k36Ujsvde4R5pi0yaZ3W8xG', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM clientes WHERE email = 'admin@trotix.com');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Informática Básica', 'Iniciante', 'Aprenda os fundamentos do computador, internet, arquivos e produtividade.', 12, 1, 1
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Informática Básica');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Windows na Prática', 'Iniciante', 'Organize arquivos, use atalhos, personalize o sistema e aumente sua produtividade.', 10, 1, 2
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Windows na Prática');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Pacote Office', 'Iniciante / Intermediário', 'Crie documentos, planilhas e apresentações de forma profissional.', 18, 1, 3
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Pacote Office');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Manutenção de PC', 'Intermediário', 'Diagnóstico, limpeza, drivers, prevenção e boas práticas de suporte.', 14, 1, 4
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Manutenção de PC');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Redes', 'Intermediário', 'Entenda Wi-Fi, roteadores, IP, conexão e noções essenciais de infraestrutura.', 16, 1, 5
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Redes');

INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao)
SELECT 'Introdução à Programação', 'Intermediário / Avançado', 'Lógica, variáveis, condições e estrutura básica para começar do jeito certo.', 20, 1, 6
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE titulo = 'Introdução à Programação');