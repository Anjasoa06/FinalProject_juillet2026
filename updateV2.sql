-- ==========================
-- MISE À JOUR VERSION 2.0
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
    FOREIGN KEY(operateur_destination_id) REFERENCES operateurs(id)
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

-- ==========================
-- 7. INSERTION DES OPÉRATEURS PAR DÉFAUT
-- ==========================
INSERT OR IGNORE INTO operateurs (nom, code, description, actif) VALUES
('Opérateur Principal', 'OPR', 'Notre opérateur mobile money', 1),
('Orange Money', 'OM', 'Orange Money Madagascar', 1),
('Yas Money', 'YM', 'Yas Money Madagascar', 1);

-- ==========================
-- 8. MISE À JOUR DES PRÉFIXES EXISTANTS
-- ==========================
UPDATE prefixes SET operateur_id = (SELECT id FROM operateurs WHERE code = 'OPR'), is_other_operator = 0 WHERE prefixe IN ('033', '039');
UPDATE prefixes SET operateur_id = (SELECT id FROM operateurs WHERE code = 'OM'), is_other_operator = 1 WHERE prefixe IN ('032', '037');
UPDATE prefixes SET operateur_id = (SELECT id FROM operateurs WHERE code = 'YM'), is_other_operator = 1 WHERE prefixe IN ('034', '038');

-- ==========================
-- 9. AJOUT DES PRÉFIXES POUR LES OPÉRATEURS
-- ==========================
INSERT OR IGNORE INTO prefixes (prefixe, operateur_id, is_other_operator) VALUES
('033', (SELECT id FROM operateurs WHERE code = 'OPR'), 0),
('039', (SELECT id FROM operateurs WHERE code = 'OPR'), 0),
('032', (SELECT id FROM operateurs WHERE code = 'OM'), 1),
('037', (SELECT id FROM operateurs WHERE code = 'OM'), 1),
('034', (SELECT id FROM operateurs WHERE code = 'YM'), 1),
('038', (SELECT id FROM operateurs WHERE code = 'YM'), 1);

-- ==========================
-- 10. COMMISSIONS PAR DÉFAUT
-- ==========================
INSERT OR IGNORE INTO commissions_inter_operateurs (operateur_source_id, operateur_destination_id, pourcentage, frais_fixe, actif)
VALUES 
((SELECT id FROM operateurs WHERE code = 'OPR'), (SELECT id FROM operateurs WHERE code = 'OM'), 2.00, 0, 1),
((SELECT id FROM operateurs WHERE code = 'OPR'), (SELECT id FROM operateurs WHERE code = 'YM'), 2.00, 0, 1);

-- ==========================
-- 11. AJOUT DES CLIENTS - OPÉRATEUR PRINCIPAL (OPR)
-- Préfixes OPR: 033, 034, 039
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakoto', 'Jean', '0391234567', 100000, 'actif'),
('Rabe', 'Marie', '0399876543', 150000, 'actif'),
('Randria', 'Paul', '0391111111', 75000, 'actif');

-- ==========================
-- 12. AJOUT DES CLIENTS - ORANGE MONEY (OM)
-- Préfixes OM: 032, 037
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Razafy', 'Jean', '0321234567', 80000, 'actif'),
('Rakotoarisoa', 'Marie', '0371234567', 120000, 'actif');

-- ==========================
-- 13. AJOUT DES CLIENTS - YAS MONEY (YM)
-- Préfixes YM: 038
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakotoson', 'Jean', '0381234567', 70000, 'actif'),
('Randrianasolo', 'Marie', '0381111111', 110000, 'actif');


-- ==========================
-- 14. AJOUT D'UN CLIENT INACTIF POUR TEST
-- ==========================
INSERT OR IGNORE INTO clients (nom, prenom, numero, solde, statut) VALUES
('Rakotozafy', 'Mamy', '0349999999', 0, 'inactif');

-- ==========================
-- 15. MISE À JOUR DES TRANSACTIONS EXISTANTES
-- ==========================
UPDATE transactions SET est_inter_operateur = 0 WHERE est_inter_operateur IS NULL;

