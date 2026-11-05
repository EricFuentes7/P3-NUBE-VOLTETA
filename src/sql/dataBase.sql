SET NAMES utf8mb4;

USE jhernandez_p2;

-- 1. USUARI
CREATE TABLE IF NOT EXISTS usuari (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    cognoms VARCHAR(150) NOT NULL,
    nomUsuari VARCHAR(100) NOT NULL UNIQUE,
    correu VARCHAR(200) NOT NULL UNIQUE,
    contrasenya VARCHAR(255) NOT NULL,
    avatar VARCHAR(255),
    rol VARCHAR(100) NOT NULL DEFAULT 'usuari',
    data_creacio DATE DEFAULT (CURRENT_DATE)
);

-- 2. BICICLETA
CREATE TABLE IF NOT EXISTS bicicleta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    marca VARCHAR(150) NOT NULL,
    tipo VARCHAR(150) NOT NULL,
    descripcio VARCHAR(300),
    talla VARCHAR(10),
    color VARCHAR(50),
    preu_hora DECIMAL(10,2) NOT NULL DEFAULT 0,
    imatge VARCHAR(255),
    disponibilitat VARCHAR(100) NOT NULL DEFAULT 'disponible',
    latitud DECIMAL(10,7),
    longitud DECIMAL(10,7),
    data_creacio DATE DEFAULT (CURRENT_DATE),
    CONSTRAINT chk_preu_hora CHECK (preu_hora >= 0)
);

-- 3. TARIFA
CREATE TABLE IF NOT EXISTS tarifa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    descripcio VARCHAR(100),
    preu DECIMAL(10,2) NOT NULL,
    tempsUtilitat DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_preu CHECK (preu >= 0),
    CONSTRAINT chk_temps CHECK (tempsUtilitat > 0)
);

-- 4. RESERVA
CREATE TABLE IF NOT EXISTS reserva (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuari INT NOT NULL,
    id_bici INT NOT NULL,
    id_tarifa INT NOT NULL,
    data_inici DATETIME NOT NULL,
    data_final DATETIME NOT NULL,
    preu_total DECIMAL(10,2) NOT NULL,
    estat VARCHAR(100) NOT NULL DEFAULT 'confirmada',
    CONSTRAINT fk_reserva_usuari
        FOREIGN KEY (id_usuari)
        REFERENCES usuari(id),
    CONSTRAINT fk_reserva_bici
        FOREIGN KEY (id_bici)
        REFERENCES bicicleta(id),
    CONSTRAINT fk_reserva_tarifa
        FOREIGN KEY (id_tarifa)
        REFERENCES tarifa(id),
    CONSTRAINT chk_dates_reserva
        CHECK (data_final > data_inici),
    CONSTRAINT chk_preu_total
        CHECK (preu_total >= 0)
);

-- 5. REPARACIO
CREATE TABLE IF NOT EXISTS reparacio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_bici INT NOT NULL,
    descripcio VARCHAR(300) NOT NULL,
    data_Inici DATETIME NOT NULL,
    data_Final DATETIME,
    estat_actual VARCHAR(100) NOT NULL DEFAULT 'pendent',
    CONSTRAINT fk_reparacio_bici
        FOREIGN KEY (id_bici)
        REFERENCES bicicleta(id),
    CONSTRAINT chk_dates_reparacio
        CHECK (
            data_Final IS NULL
            OR data_Final >= data_Inici
        )
);

-- 6. VALORACIO
CREATE TABLE IF NOT EXISTS valoracio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL UNIQUE,
    puntuacio INT NOT NULL,
    comentari VARCHAR(500),
    estat_comentari VARCHAR(100) DEFAULT 'pendent',
    data_creacio DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_valoracio_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id),
    CONSTRAINT chk_puntuacio
        CHECK (puntuacio BETWEEN 1 AND 5)
);

-- 7. SOLICITUD_CANCEL·LACIO
CREATE TABLE IF NOT EXISTS solicitud_cancelacio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL UNIQUE,
    motiu VARCHAR(300) NOT NULL,
    estat VARCHAR(150) NOT NULL DEFAULT 'pendent',
    data_solicitud DATETIME DEFAULT CURRENT_TIMESTAMP,
    persona_resolta VARCHAR(100),
    data_resolucio DATETIME,
    CONSTRAINT fk_cancelacio_reserva
        FOREIGN KEY (id_reserva)
        REFERENCES reserva(id)
);

-- 8. PUNTS D'INTERES
CREATE TABLE punts_interes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    tipus VARCHAR(50) NOT NULL,
    descripcio TEXT,
    latitud DECIMAL(9,6),
    longitud DECIMAL(9,6)
);

-- 9. INCIDENCIES
CREATE TABLE IF NOT EXISTS incidencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_reserva INT NOT NULL,
    descripcio VARCHAR(500) NOT NULL,
    estat VARCHAR(30) NOT NULL DEFAULT 'pendent',
    data_creacio DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_reserva) REFERENCES reserva(id)
);


-- Tarifes
INSERT IGNORE INTO tarifa (id, nom, descripcio, preu, tempsUtilitat) VALUES
(1, '1 hora', 'Ideal per a un recorregut curt', 5, 1),
(2, '1 dia', 'La millor opció per gaudir del dia', 15, 24),
(3, '1 setmana', 'Perfecte per a llargues aventures', 75, 168);

-- Usuaris
INSERT IGNORE INTO usuari (id, nom, cognoms, nomUsuari, correu, contrasenya, avatar, rol) VALUES
(1, 'Admin', 'Volteta', 'admin', 'admin@volteta.cat', '$2y$10$310R9MXoiEbpiEJDqvDm6.A7J6n.nTMqnm7ns15lTOor6DdxPupni', NULL, 'admin'),
(2, 'Laura', 'Gómez', 'laura', 'laura@example.com', '$2y$10$310R9MXoiEbpiEJDqvDm6.A7J6n.nTMqnm7ns15lTOor6DdxPupni', NULL, 'usuari'),
(3, 'Marc', 'Soler', 'marc', 'marc@example.com', '$2y$10$310R9MXoiEbpiEJDqvDm6.A7J6n.nTMqnm7ns15lTOor6DdxPupni', NULL, 'usuari');

-- Bicicletes
INSERT IGNORE INTO bicicleta (id, nom, marca, tipo, descripcio, talla, color, preu_hora, imatge, disponibilitat, latitud, longitud) VALUES
(1, 'Bicicleta urbana', 'Orbea', 'Ciutat', 'Bicicleta còmoda i lleugera, ideal per a desplaçaments urbans. Perfecta per a la ciutat.', 'M', 'Verd', 5.00, 'urbana.png', 'disponible', 41.3870000, 2.1700000),
(2, 'Bicicleta elèctrica', 'BH', 'Elèctrica', 'Bicicleta amb pedaleig assistit i bateria de llarga durada. Ideal per a rutes llargues sense esforç.', 'M', 'Negre', 8.00, 'electrica.png', 'disponible', 41.3888000, 2.1860000),
(3, 'Bicicleta de muntanya', 'Scott', 'Muntanya', 'Bicicleta robusta amb suspensió i canvis de marxa per a camins i rutes de muntanya.', 'L', 'Gris', 7.00, 'muntanya.png', 'disponible', 41.4145000, 2.1527000),
(4, 'Bicicleta plegable', 'Brompton', 'Ciutat', 'Bicicleta plegable i compacta, fàcil de transportar en transport públic.', 'Única', 'Groc', 6.00, 'plegable.png', 'disponible', 41.3809000, 2.1894000),
(5, 'Bicicleta urbana clàssica', 'Orbea', 'Ciutat', 'Bicicleta urbana d''estil clàssic amb cistell davanter.', 'S', 'Vermell', 5.00, 'urbana-classica.png', 'llogada', 41.4036000, 2.1744000),
(6, 'Bicicleta elèctrica urbana', 'BH', 'Elèctrica', 'Bicicleta elèctrica per a la ciutat, amb llums integrats.', 'L', 'Blanc', 8.00, 'electrica-urbana.png', 'avariada', 41.3637000, 2.1651000),
(7, 'Bicicleta de muntanya Pro', 'Scott', 'Muntanya', 'Bicicleta de muntanya de gamma alta per a rutes exigents.', 'M', 'Negre', 9.00, 'muntanya-pro.png', 'disponible', 41.4130000, 2.1500000),
(8, 'Bicicleta urbana retro', 'Orbea', 'Ciutat', 'Bicicleta urbana d''estil retro, còmoda i elegant.', 'M', 'Blau', 5.00, 'urbana-retro.png', 'disponible', 41.3850000, 2.1735000);

-- Reserves
INSERT IGNORE INTO reserva (id, id_usuari, id_bici, id_tarifa, data_inici, data_final, preu_total, estat) VALUES
(1, 2, 1, 1, TIMESTAMP(CURRENT_DATE - INTERVAL 10 DAY, '10:00:00'), TIMESTAMP(CURRENT_DATE - INTERVAL 10 DAY, '11:00:00'), 5.00, 'confirmada'),
(2, 2, 2, 2, TIMESTAMP(CURRENT_DATE - INTERVAL 6 DAY, '09:00:00'), TIMESTAMP(CURRENT_DATE - INTERVAL 5 DAY, '09:00:00'), 15.00, 'confirmada'),
(3, 3, 3, 1, TIMESTAMP(CURRENT_DATE - INTERVAL 3 DAY, '16:00:00'), TIMESTAMP(CURRENT_DATE - INTERVAL 3 DAY, '17:00:00'), 5.00, 'confirmada'),
(4, 2, 1, 2, TIMESTAMP(CURRENT_DATE + INTERVAL 3 DAY, '10:00:00'), TIMESTAMP(CURRENT_DATE + INTERVAL 4 DAY, '10:00:00'), 15.00, 'confirmada'),
(5, 3, 4, 1, TIMESTAMP(CURRENT_DATE + INTERVAL 5 DAY, '12:00:00'), TIMESTAMP(CURRENT_DATE + INTERVAL 5 DAY, '13:00:00'), 5.00, 'confirmada'),
(6, 3, 7, 1, TIMESTAMP(CURRENT_DATE + INTERVAL 2 DAY, '11:00:00'), TIMESTAMP(CURRENT_DATE + INTERVAL 2 DAY, '12:00:00'), 5.00, 'cancelada');

-- Reparacions
INSERT IGNORE INTO reparacio (id, id_bici, descripcio, data_Inici, data_Final, estat_actual) VALUES
(1, 6, 'Canvi de la bateria', TIMESTAMP(CURRENT_DATE - INTERVAL 2 DAY, '09:00:00'), NULL, 'en curs'),
(2, 2, 'Revisió de frens', TIMESTAMP(CURRENT_DATE - INTERVAL 20 DAY, '09:00:00'), TIMESTAMP(CURRENT_DATE - INTERVAL 19 DAY, '18:00:00'), 'finalitzada');

-- Valoracions (una validada, una pendent de moderar i una sense comentari)
INSERT IGNORE INTO valoracio (id, id_reserva, puntuacio, comentari, estat_comentari) VALUES
(1, 1, 5, 'Molt bona experiència, la bicicleta estava en perfecte estat.', 'validat'),
(2, 2, 4, 'Servei correcte, però la recollida va trigar una mica.', 'pendent'),
(3, 3, 5, NULL, NULL);

-- Sol·licituds de cancel·lació
INSERT IGNORE INTO solicitud_cancelacio (id, id_reserva, motiu, estat, persona_resolta, data_resolucio) VALUES
(1, 5, 'No podré venir aquell dia.', 'pendent', NULL, NULL),
(2, 6, 'He canviat de plans.', 'acceptada', 'admin', CURRENT_TIMESTAMP);

-- Punts d'interes
INSERT INTO punts_interes
    (nom, tipus, descripcio, latitud, longitud)
VALUES
    ('Teatre-Museu Dalí',
     'Museu',
     'Museu dedicat a Salvador Dalí situat al centre de Figueres.',
     42.268100, 2.959800),

    ('Monestir de Sant Pere de Rodes',
     'Patrimoni històric',
     'Conjunt monàstic situat a la serra de Rodes.',
     42.323000, 3.166600),

    ('Ciutadella de Roses',
     'Patrimoni històric',
     'Recinte arqueològic i monumental que conserva restes de diferents èpoques.',
     42.263400, 3.174000),

    ('Parc Natural dels Aiguamolls de l''Empordà',
     'Espai natural',
     'Espai natural protegit de gran importància per a les aus i els ecosistemes humits.',
     42.225500, 3.095700),

    ('Ruïnes d''Empúries',
     'Jaciment arqueològic',
     'Jaciment arqueològic amb restes de les antigues ciutats grega i romana.',
     42.134800, 3.120600),

    ('Castell de Sant Ferran',
     'Fortificació',
     'Fortalesa militar de grans dimensions construïda al segle XVIII.',
     42.274700, 2.944400),

    ('Cap de Creus',
     'Espai natural',
     'Zona natural del litoral situada a l''extrem oriental de la península Ibèrica.',
     42.319200, 3.315800),

    ('Casa Salvador Dalí',
     'Museu',
     'Casa on Salvador Dalí va viure i treballar durant bona part de la seva vida.',
     42.293300, 3.285000),

    ('Castell de Peralada',
     'Patrimoni històric',
     'Conjunt monumental situat a Peralada.',
     42.307800, 3.011200),

    ('Monestir de Sant Quirze de Colera',
     'Patrimoni històric',
     'Antiga abadia benedictina situada al paratge natural de l''Albera.',
     42.417000, 3.058000);


     CREATE TABLE incidencia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_bici INT NOT NULL,
    id_usuari INT NOT NULL,  
    descripcio TEXT NOT NULL,
    estat ENUM('pendent', 'resolta') DEFAULT 'pendent',
    data_creacio DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_resolucio DATETIME NULL,
    
    FOREIGN KEY (id_bici) REFERENCES bicicleta(id) ON DELETE CASCADE,
    FOREIGN KEY (id_usuari) REFERENCES usuari(id) ON DELETE CASCADE 
);