ALTER TABLE salarie ADD COLUMN est_responsable BOOLEAN DEFAULT 0;

UPDATE salarie SET est_responsable = 1 WHERE id_salarie IN (1, 2);

CREATE TABLE IF NOT EXISTS affectation (
    id_affectation INT AUTO_INCREMENT PRIMARY KEY,
    id_mission INT NOT NULL,
    id_salarie INT NOT NULL,
    date_affectation DATETIME DEFAULT CURRENT_TIMESTAMP,
    heures_prevues DECIMAL(5, 2),
    FOREIGN KEY (id_mission) REFERENCES mission(id_mission) ON DELETE CASCADE,
    FOREIGN KEY (id_salarie) REFERENCES salarie(id_salarie) ON DELETE CASCADE,
    UNIQUE KEY unique_affectation (id_mission, id_salarie)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
