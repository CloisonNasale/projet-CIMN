DELETE FROM utilisateur WHERE identifiant IN ('admin', 'responsable', 'employe');

INSERT INTO utilisateur (identifiant, roles, mot_de_passe, nom, prenom) VALUES
('admin', '["ROLE_ADMIN"]', '$2y$13$y0.SC2729PIPOO5rxUZQEeeJ6NGsbNdkEltubn3Yjc/Yvlc07L53y', 'Administrateur', 'Système'),
('responsable', '["ROLE_RESPONSABLE"]', '$2y$13$y0.SC2729PIPOO5rxUZQEeeJ6NGsbNdkEltubn3Yjc/Yvlc07L53y', 'LEBRUN', 'Sophie'),
('employe', '[]', '$2y$13$y0.SC2729PIPOO5rxUZQEeeJ6NGsbNdkEltubn3Yjc/Yvlc07L53y', 'ROUSSEL', 'Claire');
