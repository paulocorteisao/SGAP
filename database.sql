CREATE DATABASE IF NOT EXISTS projectos_formacao
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE projectos_formacao;

CREATE TABLE IF NOT EXISTS inscricoes (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    contacto VARCHAR(40) NOT NULL,
    morada VARCHAR(255) NOT NULL DEFAULT '',
    email VARCHAR(254) NOT NULL,
    curso VARCHAR(64) NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS turmas (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(32) NOT NULL,
    curso VARCHAR(120) NOT NULL,
    disciplina VARCHAR(120) NOT NULL,
    sala VARCHAR(80) NOT NULL DEFAULT '',
    estado VARCHAR(20) NOT NULL DEFAULT 'Activa',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_turmas_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS formandos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    turma_id BIGINT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(254) NOT NULL DEFAULT '',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_formandos_turma (turma_id),
    CONSTRAINT fk_formandos_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS horarios_turma (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    turma_id BIGINT UNSIGNED NOT NULL,
    dia_semana TINYINT UNSIGNED NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_horario_turma (turma_id, dia_semana, hora_inicio),
    CONSTRAINT fk_horarios_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS aulas (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    turma_id BIGINT UNSIGNED NOT NULL,
    data_aula DATE NOT NULL,
    hora_inicio TIME NOT NULL,
    hora_fim TIME NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Agendada',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_aula_turma_data (turma_id, data_aula, hora_inicio),
    KEY idx_aulas_data (data_aula),
    CONSTRAINT fk_aulas_turma FOREIGN KEY (turma_id) REFERENCES turmas (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS presencas (
    aula_id BIGINT UNSIGNED NOT NULL,
    formando_id BIGINT UNSIGNED NOT NULL,
    estado VARCHAR(20) NOT NULL,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (aula_id, formando_id),
    CONSTRAINT fk_presencas_aula FOREIGN KEY (aula_id) REFERENCES aulas (id) ON DELETE CASCADE,
    CONSTRAINT fk_presencas_formando FOREIGN KEY (formando_id) REFERENCES formandos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
