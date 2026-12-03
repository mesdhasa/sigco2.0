-- =====================================================================
-- SIGCO 2.0 - Migration des DONNEES de production vers la base locale
--
-- Principe : le dump de production (phpMyAdmin, MyISAM, latin1, colonnes
-- d'origine) est charge dans une base de transit `sigco_import_tmp`.
-- La base cible garde SA structure (InnoDB, utf8mb4, index, colonnes et
-- tables ajoutees aux Blocs 02/03) : seules les lignes sont remplacees.
--
-- Usage :
--   CREATE DATABASE sigco_import_tmp CHARACTER SET utf8mb4;
--   mysql sigco_import_tmp < dump_production.sql
--     (les ALTER ... float AUTO_INCREMENT de fin de dump peuvent echouer
--      sous MySQL 8.4 : sans effet, les donnees sont deja chargees)
--   mysql <base_cible> < ce_fichier.sql
--   DROP DATABASE sigco_import_tmp;
--
-- Conserve dans la cible :
--   - tables propres a SIGCO 2.0 : point_of_loading, country_of_unloading,
--     awbl_archive, sigco_journal_securite, sigco_tentative_connexion ;
--   - les comptes de test locaux 90001A / 90002A (absents de la production) ;
--   - les droits a40/a41/a42 (Bloc 03) des groupes Admin / Administrateur ;
--   - les colonnes ajoutees (cree_*, modif_*, mdp_a_changer, localisation...)
--     prennent leur valeur par defaut pour les lignes importees.
-- =====================================================================

SET SESSION sql_mode = 'NO_AUTO_VALUE_ON_ZERO';
SET FOREIGN_KEY_CHECKS = 0;
SET UNIQUE_CHECKS = 0;

DROP PROCEDURE IF EXISTS sigco_copier_donnees;
DELIMITER //
CREATE PROCEDURE sigco_copier_donnees(IN p_table VARCHAR(64))
BEGIN
	DECLARE v_cols TEXT;
	SET SESSION group_concat_max_len = 65535;
	-- Colonnes communes aux deux bases, dans l'ordre de la cible.
	SELECT GROUP_CONCAT(CONCAT('`', c.column_name, '`') ORDER BY c.ordinal_position)
		INTO v_cols
		FROM information_schema.columns c
		JOIN information_schema.columns s
			ON s.table_schema = 'sigco_import_tmp' AND s.table_name = c.table_name AND s.column_name = c.column_name
		WHERE c.table_schema = DATABASE() AND c.table_name = p_table;
	IF v_cols IS NOT NULL THEN
		SET @q = CONCAT('DELETE FROM `', p_table, '`');
		PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;
		SET @q = CONCAT('INSERT INTO `', p_table, '` (', v_cols, ') SELECT ', v_cols, ' FROM sigco_import_tmp.`', p_table, '`');
		PREPARE s FROM @q; EXECUTE s; DEALLOCATE PREPARE s;
	END IF;
END//
DELIMITER ;

-- Comptes de test locaux a remettre apres l'import.
DROP TEMPORARY TABLE IF EXISTS sigco_tmp_comptes;
CREATE TEMPORARY TABLE sigco_tmp_comptes AS
	SELECT * FROM entreprise WHERE identreprise IN ('90001A', '90002A');

-- Droits Bloc 03 accordes localement (les groupes de production ne les ont pas).
DROP TEMPORARY TABLE IF EXISTS sigco_tmp_droits;
CREATE TEMPORARY TABLE sigco_tmp_droits AS
	SELECT idgroupe_user, a40, a41, a42 FROM groupe_user;

START TRANSACTION;
CALL sigco_copier_donnees('awb_by_compagnie');
CALL sigco_copier_donnees('awbl');
CALL sigco_copier_donnees('buil');
CALL sigco_copier_donnees('compaganie');
CALL sigco_copier_donnees('currency');
CALL sigco_copier_donnees('degroupage');
CALL sigco_copier_donnees('description_awb');
CALL sigco_copier_donnees('entreprise');
CALL sigco_copier_donnees('groupe_user');
CALL sigco_copier_donnees('historique_caisse');
CALL sigco_copier_donnees('manifeste');
CALL sigco_copier_donnees('norapport');
CALL sigco_copier_donnees('num');
CALL sigco_copier_donnees('reservation');
CALL sigco_copier_donnees('segment');
CALL sigco_copier_donnees('taux');
CALL sigco_copier_donnees('tbl_charges_codes');
CALL sigco_copier_donnees('tbl_client');
CALL sigco_copier_donnees('tbl_commodity');
CALL sigco_copier_donnees('tbl_entitlement');
CALL sigco_copier_donnees('tbl_facture');
CALL sigco_copier_donnees('tbl_flight');
CALL sigco_copier_donnees('tbl_frais');
CALL sigco_copier_donnees('tbl_other_charges');
CALL sigco_copier_donnees('tbl_pointage');
CALL sigco_copier_donnees('tbl_rate_class');
CALL sigco_copier_donnees('warehouse');
CALL sigco_copier_donnees('warehouse_colis');

INSERT INTO entreprise SELECT * FROM sigco_tmp_comptes
	WHERE identreprise NOT IN (SELECT identreprise FROM (SELECT identreprise FROM entreprise) x);

UPDATE groupe_user g JOIN sigco_tmp_droits d ON d.idgroupe_user = g.idgroupe_user
	SET g.a40 = GREATEST(g.a40, d.a40), g.a41 = GREATEST(g.a41, d.a41), g.a42 = GREATEST(g.a42, d.a42);

-- Bloc 02 : comptes encore sur le mot de passe par defaut "password" -> changement force.
UPDATE entreprise SET mdp_a_changer = 1 WHERE mpasse = '5f4dcc3b5aa765d61d8327deb882cf99';
COMMIT;

DROP TEMPORARY TABLE IF EXISTS sigco_tmp_comptes;
DROP TEMPORARY TABLE IF EXISTS sigco_tmp_droits;
DROP PROCEDURE IF EXISTS sigco_copier_donnees;

SET UNIQUE_CHECKS = 1;
SET FOREIGN_KEY_CHECKS = 1;
