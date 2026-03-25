#!/bin/bash

echo "=== Configuration de la base de données CIMN ==="
echo ""
echo "Ce script va créer un utilisateur MySQL et la base de données."
echo "Votre mot de passe sudo sera demandé."
echo ""

sudo mysql <<EOF
CREATE USER IF NOT EXISTS 'cimn_user'@'localhost' IDENTIFIED BY 'cimn_password';
CREATE DATABASE IF NOT EXISTS cimn CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON cimn.* TO 'cimn_user'@'localhost';
FLUSH PRIVILEGES;
USE cimn;

CREATE TABLE IF NOT EXISTS client (
    id_client INT AUTO_INCREMENT PRIMARY KEY,
    nom_client VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS type_mission (
    id_type_mission INT AUTO_INCREMENT PRIMARY KEY,
    libelle_type_mission VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS etat_mission (
    id_etat_mission INT AUTO_INCREMENT PRIMARY KEY,
    libelle_etat_mission VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS salarie (
    id_salarie INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    identifiant VARCHAR(180) NOT NULL UNIQUE,
    roles JSON NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS mission (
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

INSERT IGNORE INTO etat_mission (id_etat_mission, libelle_etat_mission) VALUES (1, 'En cours');
INSERT IGNORE INTO etat_mission (id_etat_mission, libelle_etat_mission) VALUES (2, 'Terminée');
INSERT IGNORE INTO etat_mission (id_etat_mission, libelle_etat_mission) VALUES (3, 'En attente');

INSERT IGNORE INTO type_mission (id_type_mission, libelle_type_mission) VALUES (1, 'Audit');
INSERT IGNORE INTO type_mission (id_type_mission, libelle_type_mission) VALUES (2, 'Déclaration fiscale');
INSERT IGNORE INTO type_mission (id_type_mission, libelle_type_mission) VALUES (3, 'Conseil');
INSERT IGNORE INTO type_mission (id_type_mission, libelle_type_mission) VALUES (4, 'Bilan');

INSERT IGNORE INTO client (id_client, nom_client) VALUES (1, 'Entreprise ABC');
INSERT IGNORE INTO client (id_client, nom_client) VALUES (2, 'Société XYZ');
INSERT IGNORE INTO client (id_client, nom_client) VALUES (3, 'SARL Martin');

INSERT IGNORE INTO salarie (id_salarie, nom, prenom) VALUES (1, 'LEBRUN', 'Sophie');
INSERT IGNORE INTO salarie (id_salarie, nom, prenom) VALUES (2, 'CHEVALLIER', 'David');
INSERT IGNORE INTO salarie (id_salarie, nom, prenom) VALUES (3, 'ROUSSEL', 'Claire');

INSERT IGNORE INTO utilisateur (id_utilisateur, identifiant, roles, mot_de_passe, nom, prenom) 
VALUES (1, 'admin', '["ROLE_ADMIN"]', '\$2y\$13\$qwertyuiopasdfghjklzxcvbnm1234567890ABCDEFGHIJKLMNOPQRS', 'Admin', 'Système');

INSERT IGNORE INTO mission (id_mission, date_debut, date_fin, description, budget, id_client, id_type_mission, id_etat_mission, id_salarie)
VALUES (1, '2026-01-15', '2026-03-15', 'Audit comptable annuel', 5000.00, 1, 1, 1, 1);

INSERT IGNORE INTO mission (id_mission, date_debut, date_fin, description, budget, id_client, id_type_mission, id_etat_mission, id_salarie)
VALUES (2, '2026-02-01', '2026-02-28', 'Déclaration TVA', 1500.00, 2, 2, 1, 2);
EOF

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ Base de données créée avec succès!"
    echo ""
    echo "Mise à jour du fichier .env..."
    
    sed -i 's|DATABASE_URL=.*|DATABASE_URL="mysql://cimn_user:cimn_password@localhost:3306/cimn?serverVersion=8.0\&charset=utf8mb4"|' .env
    
    echo "✅ Configuration terminée!"
    echo ""
    echo "Vous pouvez maintenant démarrer le serveur avec:"
    echo "  symfony server:start"
    echo ""
    echo "Puis accéder à l'application sur:"
    echo "  http://127.0.0.1:8000/mission/"
else
    echo ""
    echo "❌ Erreur lors de la création de la base de données"
    echo "Vérifiez que MySQL est démarré: sudo systemctl status mysql"
fi
