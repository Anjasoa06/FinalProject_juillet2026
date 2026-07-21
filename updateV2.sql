-- ==========================
-- MISE À JOUR VERSION 2.0 - CORRIGÉE
-- BASE ACTUELLE + NOUVELLES FONCTIONNALITÉS + CLIENTS
-- ==========================

PRAGMA foreign_keys = ON;

-- ==========================
-- 1. CRÉATION DE LA TABLE OPÉRATEURS
-- ==========================
CREATE TABLE IF NOT EXISTS operateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom VARCHAR(100) NOT NULL,
    code VARCHAR(10) NOT NULL UNIQUE,
    description TEXT,
    actif BOOLEAN DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- 2. MODIFICATION DE LA TABLE PREFIXES (reconstruction)
-- ==========================
BEGIN TRANSACTION;
CREATE TABLE prefixes_temp AS SELECT * FROM prefixes;
DROP TABLE prefixes;
CREATE TABLE prefixes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    prefixe TEXT NOT NULL UNIQUE,
    operateur_id INTEGER,
    is_other_operator BOOLEAN DEFAULT 0,
    FOREIGN KEY(operateur_id) REFERENCES operateurs(id)
);
INSERT INTO prefixes (id, prefixe, operateur_id, is_other_operator)
SELECT id, prefixe, NULL, 0 FROM prefixes_temp;
DROP TABLE prefixes_temp;
COMMIT;

-- ==========================
-- 3. CRÉATION DE LA TABLE COMMISSIONS INTER-OPÉRATEURS
-- ==========================
CREATE TABLE IF NOT EXISTS commissions_inter_operateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    operateur_source_id INTEGER NOT NULL,
    operateur_destination_id INTEGER NOT NULL,
    pourcentage DECIMAL(5,2) NOT NULL,
    frais_fixe INTEGER DEFAULT 0,
    actif BOOLEAN DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(operateur_source_id) REFERENCES operateurs(id),
    FOREIGN KEY(operateur_destination_id) REFERENCES operateurs(id),
    UNIQUE(operateur_source_id, operateur_destination_id)
);

-- ==========================
-- 4. CRÉATION DE LA TABLE RÈGLEMENTS OPÉRATEURS
-- ==========================
CREATE TABLE IF NOT EXISTS reglements_operateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    operateur_id INTEGER NOT NULL,
    periode_debut DATE NOT NULL,
    periode_fin DATE NOT NULL,
    montant_total_transferts INTEGER NOT NULL,
    commission_totale INTEGER NOT NULL,
    montant_a_payer INTEGER NOT NULL,
    statut VARCHAR(20) DEFAULT 'en_attente',
    date_reglement DATETIME,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(operateur_id) REFERENCES operateurs(id)
);

-- ==========================
-- 5. MODIFICATION DE LA TABLE TRANSACTIONS (reconstruction)
-- ==========================
BEGIN TRANSACTION;
CREATE TABLE transactions_temp AS SELECT * FROM transactions;
DROP TABLE transactions;
CREATE TABLE transactions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reference VARCHAR(50) UNIQUE,
    type_operation_id INTEGER NOT NULL,
    expediteur_id INTEGER,
    destinataire_id INTEGER,
    montant INTEGER NOT NULL,
    frais INTEGER NOT NULL DEFAULT 0,
    montant_total INTEGER NOT NULL,
    solde_avant INTEGER NOT NULL,
    solde_apres INTEGER NOT NULL,
    description TEXT,
    statut VARCHAR(20) DEFAULT 'reussie',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    operateur_destinataire_id INTEGER,
    commission_inter_operateur INTEGER DEFAULT 0,
    est_inter_operateur BOOLEAN DEFAULT 0,
    FOREIGN KEY(type_operation_id) REFERENCES types_operations(id),
    FOREIGN KEY(expediteur_id) REFERENCES clients(id),
    FOREIGN KEY(destinataire_id) REFERENCES clients(id),
    FOREIGN KEY(operateur_destinataire_id) REFERENCES operateurs(id)
);
INSERT INTO transactions (
    id, reference, type_operation_id, expediteur_id, destinataire_id,
    montant, frais, montant_total, solde_avant, solde_apres,
    description, statut, created_at, updated_at
)
SELECT 
    id, reference, type_operation_id, expediteur_id, destinataire_id,
    montant, frais, montant_total, solde_avant, solde_apres,
    description, statut, created_at, updated_at
FROM transactions_temp;
DROP TABLE transactions_temp;
COMMIT;

-- ==========================
-- 6. CRÉATION DES INDEX
-- ==========================
CREATE INDEX IF NOT EXISTS idx_prefixes_operateur_id ON prefixes(operateur_id);
CREATE INDEX IF NOT EXISTS idx_commissions_source ON commissions_inter_operateurs(operateur_source_id);
CREATE INDEX IF NOT EXISTS idx_commissions_destination ON commissions_inter_operateurs(operateur_destination_id);
CREATE INDEX IF NOT EXISTS idx_transactions_operateur_destinataire ON transactions(operateur_destinataire_id);
CREATE INDEX IF NOT EXISTS idx_clients_numero ON clients(numero);

ALTER TABLE transactions ADD COLUMN operateur_destinataire_id INTEGER;
ALTER TABLE transactions ADD COLUMN commission_inter_operateur INTEGER DEFAULT 0;
ALTER TABLE transactions ADD COLUMN est_inter_operateur BOOLEAN DEFAULT 0;

-- ==========================
-- 7. INSERTION DES OPÉRATEURS PAR DÉFAUT
-- ==========================
INSERT OR IGNORE INTO operateurs (nom, code, description, actif) VALUES
('Opérateur Principal', 'OPR', 'Notre opérateur mobile money', 1),
('Orange Money', 'OM', 'Orange Money Madagascar', 1),
('Yas Money', 'YM', 'Yas Money Madagascar', 1);

-- ==========================
-- 8. SUPPRESSION DES ANCIENS PRÉFIXES ET RÉINSERTION CORRECTE
-- ==========================
DELETE FROM prefixes;

-- Opérateur Principal (OPR) - Préfixes 033 et 039
INSERT INTO prefixes (prefixe, operateur_id, is_other_operator) VALUES
('033', (SELECT id FROM operateurs WHERE code = 'OPR'), 0),
('039', (SELECT id FROM operateurs WHERE code = 'OPR'), 0);

-- Orange Money (OM) - Préfixes 032 et 037
INSERT INTO prefixes (prefixe, operateur_id, is_other_operator) VALUES
('032', (SELECT id FROM operateurs WHERE code = 'OM'), 1),
('037', (SELECT id FROM operateurs WHERE code = 'OM'), 1);

-- Yas Money (YM) - Préfixes 034 et 038
INSERT INTO prefixes (prefixe, operateur_id, is_other_operator) VALUES
('034', (SELECT id FROM operateurs WHERE code = 'YM'), 1),
('038', (SELECT id FROM operateurs WHERE code = 'YM'), 1);

-- ==========================
-- 9. COMMISSIONS INTER-OPÉRATEURS (TOUTES LES COMBINAISONS)
-- ==========================

-- 9.1 OPR vers les autres opérateurs
INSERT OR IGNORE INTO commissions_inter_operateurs (operateur_source_id, operateur_destination_id, pourcentage, frais_fixe, actif)
VALUES 
((SELECT id FROM operateurs WHERE code = 'OPR'), (SELECT id FROM operateurs WHERE code = 'OM'), 2.00, 0, 1),
((SELECT id FROM operateurs WHERE code = 'OPR'), (SELECT id FROM operateurs WHERE code = 'YM'), 2.00, 0, 1);

-- 9.2 OM vers les autres opérateurs
-- INSERT OR IGNORE INTO commissions_inter_operateurs (operateur_source_id, operateur_destination_id, pourcentage, frais_fixe, actif)
-- VALUES 
-- ((SELECT id FROM operateurs WHERE code = 'OM'), (SELECT id FROM operateurs WHERE code = 'OPR'), 2.00, 0, 1),
-- ((SELECT id FROM operateurs WHERE code = 'OM'), (SELECT id FROM operateurs WHERE code = 'YM'), 2.00, 0, 1);

-- -- 9.3 YM vers les autres opérateurs
-- INSERT OR IGNORE INTO commissions_inter_operateurs (operateur_source_id, operateur_destination_id, pourcentage, frais_fixe, actif)
-- VALUES 
-- ((SELECT id FROM operateurs WHERE code = 'YM'), (SELECT id FROM operateurs WHERE code = 'OPR'), 2.00, 0, 1),
-- ((SELECT id FROM operateurs WHERE code = 'YM'), (SELECT id FROM operateurs WHERE code = 'OM'), 2.00, 0, 1);

-- ==========================
-- 10. AJOUT DES CLIENTS - OPÉRATEUR PRINCIPAL (OPR)
-- Préfixes OPR: 033, 039
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakoto', 'Jean', '0331234567', 100000, 'actif'),
('Rabe', 'Marie', '0339876543', 150000, 'actif'),
('Randria', 'Paul', '0391111111', 75000, 'actif');

-- ==========================
-- 11. AJOUT DES CLIENTS - ORANGE MONEY (OM)
-- Préfixes OM: 032, 037
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Razafy', 'Jean', '0321234567', 80000, 'actif'),
('Rakotoarisoa', 'Marie', '0371234567', 120000, 'actif');

-- ==========================
-- 12. AJOUT DES CLIENTS - YAS MONEY (YM)
-- Préfixes YM: 034, 038
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakotoson', 'Jean', '0341234567', 70000, 'actif'),
('Randrianasolo', 'Marie', '0381111111', 110000, 'actif');

-- ==========================
-- 13. AJOUT D'UN CLIENT INACTIF POUR TEST
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakotozafy', 'Mamy', '0349999999', 0, 'inactif');

-- ==========================
-- 14. MISE À JOUR DES TRANSACTIONS EXISTANTES
-- ==========================
UPDATE transactions SET est_inter_operateur = 0 WHERE est_inter_operateur IS NULL;

-- ==========================
-- 15. VÉRIFICATION : Liste des préfixes par opérateur
-- ==========================
SELECT 
    p.prefixe,
    o.code as operateur_code,
    CASE WHEN p.is_other_operator = 0 THEN 'Notre opérateur' ELSE 'Autre opérateur' END as type
FROM prefixes p
JOIN operateurs o ON p.operateur_id = o.id
ORDER BY o.code, p.prefixe;

-- ==========================
-- 16. VÉRIFICATION : Commission entre les opérateurs
-- ==========================
SELECT 
    s.code as source,
    d.code as destination,
    c.pourcentage || '%' as commission,
    c.frais_fixe as frais_fixe,
    CASE WHEN c.actif = 1 THEN 'Active' ELSE 'Inactive' END as statut
FROM commissions_inter_operateurs c
JOIN operateurs s ON c.operateur_source_id = s.id
JOIN operateurs d ON c.operateur_destination_id = d.id
ORDER BY s.code, d.code;

