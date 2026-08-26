CREATE DATABASE IF NOT EXISTS acervo_musical CHARACTER SET utf8 COLLATE utf8_general_ci;
USE acervo_musical;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS favoritos;
DROP TABLE IF EXISTS musicas;
DROP TABLE IF EXISTS albuns;
DROP TABLE IF EXISTS artistas;
DROP TABLE IF EXISTS generos;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE usuarios (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 foto VARCHAR(500) NULL,
 tipo ENUM('usuario','administrador') NOT NULL DEFAULT 'usuario',
 data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_usuarios_email(email)
) ENGINE=InnoDB;

CREATE TABLE generos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE artistas (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(140) NOT NULL,
 foto VARCHAR(500) NULL,
 biografia TEXT NULL,
 pais VARCHAR(100) NULL,
 genero_principal_id INT UNSIGNED NULL,
 data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_artista_genero FOREIGN KEY(genero_principal_id) REFERENCES generos(id) ON DELETE SET NULL,
 INDEX idx_artista_nome(nome)
) ENGINE=InnoDB;

CREATE TABLE albuns (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(160) NOT NULL,
 capa VARCHAR(500) NULL,
 artista_id INT UNSIGNED NOT NULL,
 ano_lancamento SMALLINT UNSIGNED NOT NULL,
 genero_id INT UNSIGNED NOT NULL,
 descricao TEXT NULL,
 formato VARCHAR(40) NULL,
 data_cadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_album_artista FOREIGN KEY(artista_id) REFERENCES artistas(id) ON DELETE RESTRICT,
 CONSTRAINT fk_album_genero FOREIGN KEY(genero_id) REFERENCES generos(id) ON DELETE RESTRICT,
 INDEX idx_album_titulo(titulo), INDEX idx_album_artista(artista_id), INDEX idx_album_genero(genero_id)
) ENGINE=InnoDB;

CREATE TABLE musicas (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(160) NOT NULL,
 artista_id INT UNSIGNED NOT NULL,
 album_id INT UNSIGNED NULL,
 genero_id INT UNSIGNED NOT NULL,
 ano SMALLINT UNSIGNED NULL,
 duracao TIME NULL,
 descricao TEXT NULL,
 capa VARCHAR(500) NULL,
 link VARCHAR(500) NULL,
 data_cadastro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_musica_artista FOREIGN KEY(artista_id) REFERENCES artistas(id) ON DELETE RESTRICT,
 CONSTRAINT fk_musica_album FOREIGN KEY(album_id) REFERENCES albuns(id) ON DELETE SET NULL,
 CONSTRAINT fk_musica_genero FOREIGN KEY(genero_id) REFERENCES generos(id) ON DELETE RESTRICT,
 INDEX idx_musica_titulo(titulo), INDEX idx_musica_artista(artista_id), INDEX idx_musica_album(album_id), INDEX idx_musica_genero(genero_id), INDEX idx_musica_ano(ano)
) ENGINE=InnoDB;

CREATE TABLE favoritos (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id INT UNSIGNED NOT NULL,
 musica_id INT UNSIGNED NOT NULL,
 data_favorito TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_favorito(usuario_id,musica_id),
 CONSTRAINT fk_favorito_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
 CONSTRAINT fk_favorito_musica FOREIGN KEY(musica_id) REFERENCES musicas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO generos(nome) VALUES ('Rock'),('Pop'),('Rap'),('Hip-Hop'),('MPB'),('Samba'),('Jazz'),('Blues'),('Metal'),('Eletrônica');

INSERT INTO artistas(nome,biografia,pais,genero_principal_id) VALUES
('Guns N'' Roses','Banda de hard rock formada em Los Angeles e conhecida por combinar riffs marcantes e baladas de grande alcance.','Estados Unidos',1),
('Pink Floyd','Grupo britânico associado ao rock progressivo e a álbuns conceituais.','Reino Unido',1),
('Michael Jackson','Cantor, compositor e performer de enorme influência na música pop.','Estados Unidos',2),
('Milton Nascimento','Cantor e compositor brasileiro, uma das vozes centrais da MPB.','Brasil',5),
('Chico Buarque','Cantor e compositor brasileiro reconhecido por sua obra musical e literária.','Brasil',5),
('Ice Cube','Rapper, compositor e ator norte-americano associado à história do hip-hop da Costa Oeste.','Estados Unidos',4);

INSERT INTO albuns(titulo,artista_id,ano_lancamento,genero_id,descricao,formato) VALUES
('Appetite for Destruction',1,1987,1,'Álbum de estreia de estúdio do Guns N'' Roses.','Vinil'),
('Use Your Illusion I',1,1991,1,'Primeira parte do projeto duplo Use Your Illusion.','CD'),
('The Dark Side of the Moon',2,1973,1,'Álbum conceitual de grande importância na discografia do Pink Floyd.','Vinil'),
('Thriller',3,1982,2,'Um dos álbuns pop mais conhecidos da história.','Vinil'),
('Clube da Esquina',4,1972,5,'Marco da música brasileira, ligado ao movimento Clube da Esquina.','Vinil'),
('Construção',5,1971,5,'Álbum de Chico Buarque lançado no início da década de 1970.','Vinil'),
('The Predator',6,1992,4,'Terceiro álbum de estúdio de Ice Cube.','CD');

INSERT INTO musicas(titulo,artista_id,album_id,genero_id,ano,duracao,descricao) VALUES
('Sweet Child O'' Mine',1,1,1,1987,'00:05:56','Faixa conhecida pelo riff de guitarra de abertura.'),
('Welcome to the Jungle',1,1,1,1987,'00:04:31','Uma das faixas mais reconhecidas do álbum de estreia.'),
('November Rain',1,2,1,1991,'00:08:57','Balada épica da fase Use Your Illusion.'),
('Time',2,3,1,1973,'00:06:53','Faixa de The Dark Side of the Moon.'),
('Money',2,3,1,1973,'00:06:22','Faixa marcada por métrica e linha de baixo características.'),
('Billie Jean',3,4,2,1982,'00:04:54','Single de Thriller.'),
('Beat It',3,4,2,1982,'00:04:18','Faixa pop rock de Thriller.'),
('Tudo o Que Você Podia Ser',4,5,5,1972,'00:02:56','Faixa de abertura de Clube da Esquina.'),
('Construção',5,6,5,1971,'00:06:24','Canção-título do álbum Construção.'),
('It Was a Good Day',6,7,4,1992,'00:04:20','Faixa de The Predator.');
