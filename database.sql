CREATE DATABASE IF NOT EXISTS lembretes;

USE lembretes;

CREATE TABLE IF NOT EXISTS pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS lembrete (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pessoa_id INT NOT NULL,
    anotacao TEXT NOT NULL,
    data DATE NOT NULL,
    hora TIME NOT NULL DEFAULT '08:00:00',
    dia_recorrente INT NULL COMMENT 'Dia do mês (1-31) para recorrência',
    frequencia ENUM('unica', 'diaria', 'semanal', 'mensal') DEFAULT 'unica',
    enviado BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pessoa_id) REFERENCES pessoas(id) ON DELETE CASCADE
);

CREATE INDEX idx_data ON lembrete(data);
CREATE INDEX idx_enviado ON lembrete(enviado);
