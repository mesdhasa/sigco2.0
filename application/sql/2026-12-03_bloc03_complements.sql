-- =====================================================================
-- SIGCO 2.0 - Bloc 03 (complements demandes le 03/12/2026) - migration
--
-- 1. Country of Unloading geres comme les points de chargement
--    (table country_of_unloading, editable depuis le menu Export).
-- 2. Localisation d'un utilisateur (entreprise.localisation), reprise sur
--    les documents qu'il cree (cree_localisation) et imprimee dans la case
--    "at (place)" de l'AWB.
-- 3. Tracabilite reservee aux administrateurs : droit a42 accorde aux groupes
--    "Admin" (0001) et "Administrateur" (001001A), retire aux autres. Le compte special 001A garde tous les droits.
--
-- PREALABLE : migration 2026-11-27_bloc03_fonctionnalites.sql appliquee,
-- sauvegarde complete verifiee.
-- Idempotent : peut etre rejoue sans erreur.
-- =====================================================================

SET SESSION sql_mode = '';

DROP PROCEDURE IF EXISTS sigco_bloc03_colonne;
DELIMITER //
CREATE PROCEDURE sigco_bloc03_colonne(IN p_table VARCHAR(64), IN p_colonne VARCHAR(64), IN p_definition VARCHAR(255))
BEGIN
	DECLARE n INT;
	SELECT COUNT(*) INTO n FROM information_schema.columns
		WHERE table_schema = DATABASE() AND table_name = p_table AND column_name = p_colonne;
	IF n = 0 THEN
		SET @q = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN `', p_colonne, '` ', p_definition);
		PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;
	END IF;
END//
DELIMITER ;

-- ---------------------------------------------------------------------
-- 1. Country of Unloading.
--    code = valeur enregistree dans manifeste.country_unloading (ex. USMIA).
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS country_of_unloading (
	id_pays INT NOT NULL AUTO_INCREMENT,
	code    VARCHAR(10)  NOT NULL,
	nom     VARCHAR(100) NOT NULL,
	statut  TINYINT      NOT NULL DEFAULT 1,
	PRIMARY KEY (id_pays),
	UNIQUE KEY uq_pays_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Destinations les plus utilisees dans les manifestes existants.
INSERT INTO country_of_unloading (code, nom, statut) VALUES
	('USMIA', 'MIAMI', 1),
	('HTPAP', 'PORT-AU-PRINCE', 1),
	('HTCAP', 'CAP-HAITIEN', 1),
	('HTJAC', 'JACMEL', 1),
	('CUHAV', 'LA HAVANE', 1)
ON DUPLICATE KEY UPDATE nom = VALUES(nom);

-- ---------------------------------------------------------------------
-- 2. Localisation de l'utilisateur et du createur d'un document.
-- ---------------------------------------------------------------------
CALL sigco_bloc03_colonne('entreprise', 'localisation',      "VARCHAR(150) NULL");
CALL sigco_bloc03_colonne('awbl',       'cree_localisation', "VARCHAR(150) NULL");
CALL sigco_bloc03_colonne('manifeste',  'cree_localisation', "VARCHAR(150) NULL");
CALL sigco_bloc03_colonne('warehouse',  'cree_localisation', "VARCHAR(150) NULL");
-- La table d'archives a les memes colonnes que awbl.
CALL sigco_bloc03_colonne('awbl_archive', 'cree_localisation', "VARCHAR(150) NULL");

-- ---------------------------------------------------------------------
-- 3. Tracabilite (a42) : groupes Admin et Administrateur uniquement.
-- ---------------------------------------------------------------------
UPDATE groupe_user SET a42 = 0 WHERE idgroupe_user NOT IN ('0001', '001001A');
UPDATE groupe_user SET a42 = 1 WHERE idgroupe_user IN ('0001', '001001A');

DROP PROCEDURE IF EXISTS sigco_bloc03_colonne;
-- =====================================================================
-- Fin.
-- =====================================================================
