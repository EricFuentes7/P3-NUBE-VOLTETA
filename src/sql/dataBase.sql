CREATE DATABASE IF NOT EXISTS volteta CHARACTER SET utf8mb4;
USE volteta;
SET NAMES utf8mb4;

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
    marca VARCHAR(150) NOT NULL,
    tipo VARCHAR(150) NOT NULL,
    descripcio VARCHAR(300),
    disponibilitat VARCHAR(100) NOT NULL DEFAULT 'disponible',
    latitud DECIMAL(10,7),
    longitud DECIMAL(10,7),
    data_creacio DATE DEFAULT (CURRENT_DATE)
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
    estat VARCHAR(100) NOT NULL DEFAULT 'pendent',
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
    comentari VARCHAR(200),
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

-- Tarifes
INSERT IGNORE INTO tarifa (id, nom, descripcio, preu, tempsUtilitat) VALUES
(1, '1 hora', 'Ideal per a un recorregut curt', 5, 1),
(2, '1 dia', 'La millor opció per gaudir del dia', 15, 24),
(3, '1 setmana', 'Perfecte per a llargues aventures', 75, 168);