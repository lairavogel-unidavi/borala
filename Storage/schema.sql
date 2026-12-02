CREATE DATABASE IF NOT EXISTS bora_la CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bora_la;

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_completo VARCHAR(150) NOT NULL,
    data_nascimento DATE NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    aceitou_termos_em DATETIME NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE eventos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_criador_id INT UNSIGNED NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    inicio DATETIME NOT NULL,
    fim DATETIME NOT NULL,
    localizacao VARCHAR(150) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    custo DECIMAL(10,2) NOT NULL DEFAULT 0,
    limite_participantes INT UNSIGNED NULL,
    exibir_nome_criador TINYINT(1) NOT NULL DEFAULT 1,
    status ENUM('ativo','cancelado','encerrado') NOT NULL DEFAULT 'ativo',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_evento_usuario FOREIGN KEY (usuario_criador_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE participacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    evento_id INT UNSIGNED NOT NULL,
    status ENUM('confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuario_evento (usuario_id, evento_id),
    CONSTRAINT fk_participacao_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    CONSTRAINT fk_participacao_evento FOREIGN KEY (evento_id) REFERENCES eventos(id)
) ENGINE=InnoDB;

CREATE TABLE historico (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    evento_id INT UNSIGNED NOT NULL,
    acao VARCHAR(50) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historico_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    CONSTRAINT fk_historico_evento FOREIGN KEY (evento_id) REFERENCES eventos(id)
) ENGINE=InnoDB;

CREATE TABLE termos_uso (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    versao VARCHAR(20) NOT NULL,
    texto LONGTEXT NOT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


INSERT INTO termos_uso (versao, texto) VALUES ('1.0', 'O Bora lá é uma ferramenta de divulgação e organização de eventos. O sistema não organiza, fiscaliza ou garante a realização dos eventos. Cada usuário é responsável pelas informações publicadas, por sua conduta e por sua participação nos eventos. O sistema não se responsabiliza por acidentes, danos, fraudes, conflitos, atrasos, cancelamentos, prejuízos ou quaisquer ocorrências relacionadas aos eventos. O usuário declara que verificará as informações diretamente com o organizador e não publicará conteúdo ilegal, enganoso, ofensivo ou discriminatório. Os dados pessoais serão tratados para permitir o funcionamento do sistema, conforme a legislação aplicável.');
