CREATE DATABASE IF NOT EXISTS escola CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE escola;

CREATE TABLE IF NOT EXISTS turmas (
 id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alunos (
 id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE, turma_id INT NOT NULL,
 situacao_ano ENUM('cursando','recuperacao','aprovado','reprovado') NOT NULL DEFAULT 'cursando',
 observacoes TEXT NULL, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_alunos_turmas FOREIGN KEY (turma_id) REFERENCES turmas(id)
 ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS historico_aluno (
 id INT AUTO_INCREMENT PRIMARY KEY, aluno_id INT NOT NULL,
 tipo ENUM('ocorrencia','falta','suspensao','elogio','observacao') NOT NULL,
 data_evento DATE NOT NULL, descricao TEXT NOT NULL,
 registrado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_historico_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id)
 ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS cursos (
 id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(120) NOT NULL,
 categoria VARCHAR(80) NOT NULL, descricao TEXT NULL,
 dia_semana VARCHAR(30) NOT NULL, horario_inicio TIME NOT NULL,
 horario_fim TIME NOT NULL, vagas INT NOT NULL DEFAULT 20,
 ativo TINYINT(1) NOT NULL DEFAULT 1, criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS inscricoes_cursos (
 id INT AUTO_INCREMENT PRIMARY KEY, curso_id INT NOT NULL, aluno_id INT NOT NULL,
 inscrito_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_inscricao (curso_id, aluno_id),
 CONSTRAINT fk_insc_curso FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE,
 CONSTRAINT fk_insc_aluno FOREIGN KEY (aluno_id) REFERENCES alunos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS fontes (
 id INT AUTO_INCREMENT PRIMARY KEY, titulo VARCHAR(180) NOT NULL,
 url VARCHAR(500) NOT NULL, finalidade VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO turmas (nome) VALUES ('1º Ano A'),('1º Ano B'),('2º Ano A');
INSERT IGNORE INTO alunos (nome,email,turma_id)
 SELECT 'Ana Souza','ana.souza@example.com',id FROM turmas WHERE nome='1º Ano A';
INSERT IGNORE INTO alunos (nome,email,turma_id)
 SELECT 'Bruno Lima','bruno.lima@example.com',id FROM turmas WHERE nome='1º Ano B';

INSERT INTO cursos (nome,categoria,descricao,dia_semana,horario_inicio,horario_fim,vagas) 
SELECT 'Programação para iniciantes','Tecnologia','Lógica e primeiros passos com programação.','Terça-feira','14:00','15:30',20
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE nome='Programação para iniciantes');
INSERT INTO cursos (nome,categoria,descricao,dia_semana,horario_inicio,horario_fim,vagas)
SELECT 'Robótica educacional','Tecnologia','Criação de projetos com robótica.','Quinta-feira','15:00','16:30',18
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE nome='Robótica educacional');
INSERT INTO cursos (nome,categoria,descricao,dia_semana,horario_inicio,horario_fim,vagas)
SELECT 'Oficina de artes','Arte e cultura','Atividades de desenho, pintura e criatividade.','Sexta-feira','13:30','15:00',20
WHERE NOT EXISTS (SELECT 1 FROM cursos WHERE nome='Oficina de artes');
