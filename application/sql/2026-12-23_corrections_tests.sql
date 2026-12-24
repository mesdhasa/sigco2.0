-- =====================================================================
-- SIGCO 2.0 - Corrections suite aux tests (23/12/2026) - migration
--
-- 1. RATTRAPAGE de 2026-12-03_bloc03_complements.sql : sur le serveur de test
--    cette migration n'a ete appliquee qu'en partie (colonnes cree_localisation
--    absentes), d'ou l'erreur 1054 a la creation d'un warehouse, d'un AWB et
--    d'un manifeste Export. Les memes objets sont recrees ici s'ils manquent.
-- 2. Table sigco_historique : historique des modifications (qui, quand, quel
--    champ, ancienne et nouvelle valeur).
--
-- PREALABLE : 2026-11-27_bloc03_fonctionnalites.sql appliquee, sauvegarde verifiee.
-- Idempotent : peut etre rejoue sans erreur. MySQL 8+/9 et MariaDB.
-- Aucune procedure stockee ni DELIMITER : utilisable tel quel dans phpMyAdmin
-- (onglet SQL ou Importer) avec un compte sans le droit CREATE ROUTINE.
--
-- Controle apres execution : php index.php outils verifier_schema
-- =====================================================================

SET SESSION sql_mode = '';

-- ---------------------------------------------------------------------
-- 1. Rattrapage
-- ---------------------------------------------------------------------
SET @q := IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'entreprise' AND column_name = 'localisation') = 0,
	'ALTER TABLE entreprise ADD COLUMN localisation VARCHAR(150) NULL', 'DO 0');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @q := IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'awbl' AND column_name = 'cree_localisation') = 0,
	'ALTER TABLE awbl ADD COLUMN cree_localisation VARCHAR(150) NULL', 'DO 0');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @q := IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'manifeste' AND column_name = 'cree_localisation') = 0,
	'ALTER TABLE manifeste ADD COLUMN cree_localisation VARCHAR(150) NULL', 'DO 0');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @q := IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'warehouse' AND column_name = 'cree_localisation') = 0,
	'ALTER TABLE warehouse ADD COLUMN cree_localisation VARCHAR(150) NULL', 'DO 0');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

SET @q := IF((SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'awbl_archive' AND column_name = 'cree_localisation') = 0,
	'ALTER TABLE awbl_archive ADD COLUMN cree_localisation VARCHAR(150) NULL', 'DO 0');
PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;

CREATE TABLE IF NOT EXISTS country_of_unloading (
	id_pays INT NOT NULL AUTO_INCREMENT,
	code    VARCHAR(10)  NOT NULL,
	nom     VARCHAR(100) NOT NULL,
	statut  TINYINT      NOT NULL DEFAULT 1,
	PRIMARY KEY (id_pays),
	UNIQUE KEY uq_pays_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- IGNORE : un code deja present garde son nom et son statut.
INSERT IGNORE INTO country_of_unloading (code, nom, statut) VALUES
	('USMIA', 'MIAMI', 1),
	('HTPAP', 'PORT-AU-PRINCE', 1),
	('HTCAP', 'CAP-HAITIEN', 1),
	('HTJAC', 'JACMEL', 1),
	('CUHAV', 'LA HAVANE', 1);

UPDATE groupe_user SET a42 = 0 WHERE idgroupe_user NOT IN ('0001', '001001A');
UPDATE groupe_user SET a42 = 1 WHERE idgroupe_user IN ('0001', '001001A');

-- ---------------------------------------------------------------------
-- 2. Historique des modifications (une ligne par champ modifie).
--    type_doc : awb_export, awb_import, manifeste, warehouse, vol_import,
--               facture, utilisateur. action : creation, modification, suppression.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS sigco_historique (
	id_historique BIGINT NOT NULL AUTO_INCREMENT,
	date_action   DATETIME     NOT NULL,
	identreprise  VARCHAR(50)  NULL,
	nom           VARCHAR(120) NULL,
	type_doc      VARCHAR(20)  NOT NULL,
	reference     VARCHAR(60)  NOT NULL,
	id_doc        VARCHAR(50)  NULL,
	action        VARCHAR(20)  NOT NULL,
	champ         VARCHAR(64)  NULL,
	avant         TEXT         NULL,
	apres         TEXT         NULL,
	PRIMARY KEY (id_historique),
	KEY idx_histo_document (type_doc, reference),
	KEY idx_histo_date (date_action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
-- =====================================================================
-- Fin.
-- =====================================================================
