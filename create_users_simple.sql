DELETE FROM utilisateur WHERE identifiant IN ('admin', 'responsable', 'employe');

INSERT INTO utilisateur (identifiant, roles, mot_de_passe, nom, prenom) VALUES
('admin', '["ROLE_ADMIN"]', '$2y$13$Zp8xfJGFqFz3qN5YvH5rJeK5vK5vK5vK5vK5vK5vK5vK5vK5vK5vKO', 'Administrateur', 'Système'),
('responsable', '["ROLE_RESPONSABLE"]', '$2y$13$Zp8xfJGFqFz3qN5YvH5rJeK5vK5vK5vK5vK5vK5vK5vK5vK5vK5vKO', 'LEBRUN', 'Sophie'),
('employe', '[]', '$2y$13$Zp8xfJGFqFz3qN5YvH5rJeK5vK5vK5vK5vK5vK5vK5vK5vK5vK5vKO', 'ROUSSEL', 'Claire');
