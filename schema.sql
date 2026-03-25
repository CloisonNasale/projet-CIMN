DROP DATABASE IF EXISTS cimn;
CREATE DATABASE cimn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cimn;

CREATE TABLE client (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE type_mission (
    id_type_mission INT AUTO_INCREMENT PRIMARY KEY,
    libelle_type_mission VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE etat_mission (
    id_etat_mission INT AUTO_INCREMENT PRIMARY KEY,
    libelle_etat_mission VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE salarie (
    id_salarie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(180) NOT NULL UNIQUE,
    roles JSON NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE mission (
    id_mission INT AUTO_INCREMENT PRIMARY KEY,
    date_debut DATE NOT NULL,
    date_fin DATE,
    description TEXT NOT NULL,
    budget DECIMAL(10, 2) NOT NULL,
    id_client INT,
    id_type_mission INT,
    id_etat_mission INT,
    id_salarie INT,
    FOREIGN KEY (id_client) REFERENCES client(id_client),
    FOREIGN KEY (id_type_mission) REFERENCES type_mission(id_type_mission),
    FOREIGN KEY (id_etat_mission) REFERENCES etat_mission(id_etat_mission),
    FOREIGN KEY (id_salarie) REFERENCES salarie(id_salarie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO etat_mission (libelle_etat_mission) VALUES ('En cours');
INSERT INTO etat_mission (libelle_etat_mission) VALUES ('Terminée');
INSERT INTO etat_mission (libelle_etat_mission) VALUES ('En attente');

INSERT INTO type_mission (libelle_type_mission) VALUES ('Audit');
INSERT INTO type_mission (libelle_type_mission) VALUES ('Déclaration fiscale');
INSERT INTO type_mission (libelle_type_mission) VALUES ('Conseil');
INSERT INTO type_mission (libelle_type_mission) VALUES ('Bilan');

INSERT INTO client (nom_client) VALUES ('Entreprise ABC');
INSERT INTO client (nom_client) VALUES ('Société XYZ');
INSERT INTO client (nom_client) VALUES ('SARL Martin');

INSERT INTO salarie (nom, prenom) VALUES ('LEBRUN', 'Sophie');
INSERT INTO salarie (nom, prenom) VALUES ('CHEVALLIER', 'David');
INSERT INTO salarie (nom, prenom) VALUES ('ROUSSEL', 'Claire');

INSERT INTO utilisateur (identifiant, roles, mot_de_passe, nom, prenom) 
VALUES ('admin', '["ROLE_ADMIN"]', '$2y$13$qwertyuiopasdfghjklzxcvbnm1234567890ABCDEFGHIJKLMNOPQRS', 'Admin', 'Système');

INSERT INTO mission (date_debut, date_fin, description, budget, id_client, id_type_mission, id_etat_mission, id_salarie)
VALUES ('2026-01-15', '2026-03-15', 'Audit comptable annuel', 5000.00, 1, 1, 1, 1);

INSERT INTO mission (date_debut, date_fin, description, budget, id_client, id_type_mission, id_etat_mission, id_salarie)
VALUES ('2026-02-01', '2026-02-28', 'Déclaration TVA', 1500.00, 2, 2, 1, 2);
