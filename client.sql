PRAGMA foreign_keys = ON;

-- ==========================
-- SUPPRIMER LES TABLES EXISTANTES
-- ==========================
DROP TABLE IF EXISTS sessions;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS baremes_frais;
DROP TABLE IF EXISTS types_operations;
DROP TABLE IF EXISTS prefixes;
DROP TABLE IF EXISTS clients;

-- ==========================
-- TABLE DES CLIENTS
-- ==========================
CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT,
    prenom TEXT,
    numero TEXT NOT NULL UNIQUE,
    solde INTEGER NOT NULL DEFAULT 0,
    statut TEXT DEFAULT 'actif',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- PREFIXES VALIDES
-- ==========================
CREATE TABLE prefixes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    prefixe TEXT NOT NULL UNIQUE
);

-- ==========================
-- TYPES D'OPERATIONS
-- ==========================
CREATE TABLE types_operations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT NOT NULL UNIQUE,
    libelle TEXT NOT NULL UNIQUE,
    description TEXT,
    actif INTEGER NOT NULL DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- BAREMES DES FRAIS
-- ==========================
CREATE TABLE baremes_frais (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    type_operation_id INTEGER NOT NULL,
    montant_min INTEGER NOT NULL,
    montant_max INTEGER NOT NULL,
    taux_pourcentage DECIMAL(5,2) NOT NULL,
    frais_fixe INTEGER NOT NULL DEFAULT 0,
    actif INTEGER NOT NULL DEFAULT 1,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(type_operation_id) REFERENCES types_operations(id) ON DELETE CASCADE
);

-- ==========================
-- TRANSACTIONS
-- ==========================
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
    FOREIGN KEY(type_operation_id) REFERENCES types_operations(id),
    FOREIGN KEY(expediteur_id) REFERENCES clients(id),
    FOREIGN KEY(destinataire_id) REFERENCES clients(id)
);

-- ==========================
-- TABLE SESSIONS (pour CodeIgniter)
-- ==========================
CREATE TABLE sessions (
    id VARCHAR(128) NOT NULL PRIMARY KEY,
    ip_address VARCHAR(45) NOT NULL,
    timestamp INTEGER DEFAULT 0 NOT NULL,
    data BLOB NOT NULL
);

-- ==========================
-- INDEX POUR LES PERFORMANCES
-- ==========================
CREATE INDEX idx_sessions_timestamp ON sessions(timestamp);
CREATE INDEX idx_transactions_expediteur ON transactions(expediteur_id);
CREATE INDEX idx_transactions_destinataire ON transactions(destinataire_id);
CREATE INDEX idx_transactions_created ON transactions(created_at DESC);
CREATE INDEX idx_transactions_reference ON transactions(reference);
CREATE INDEX idx_clients_numero ON clients(numero);

-- ==========================
-- DONNEES DE BASE
-- ==========================

-- Prefixes
INSERT INTO prefixes(prefixe) VALUES
('032'),
('033'),
('034'),
('037'),
('038');


-- Types d'operations
INSERT INTO types_operations(code, libelle, description) VALUES
('DEPOT', 'Depot', 'Operation de depot d argent'),
('RETRAIT', 'Retrait', 'Operation de retrait d argent'),
('TRANSFERT', 'Transfert', 'Operation de transfert d argent');

-- ==========================
-- BAREMES RETRAIT
-- ==========================
INSERT INTO baremes_frais(type_operation_id, montant_min, montant_max, taux_pourcentage, frais_fixe)
SELECT 
    (SELECT id FROM types_operations WHERE code = 'RETRAIT'),
    0, 1000, 5.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'RETRAIT'),
    1001, 5000, 4.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'RETRAIT'),
    5001, 20000, 3.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'RETRAIT'),
    20001, 50000, 2.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'RETRAIT'),
    50001, 99999999, 1.00, 0;

-- ==========================
-- BAREMES TRANSFERT
-- ==========================
INSERT INTO baremes_frais(type_operation_id, montant_min, montant_max, taux_pourcentage, frais_fixe)
SELECT 
    (SELECT id FROM types_operations WHERE code = 'TRANSFERT'),
    0, 1000, 5.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'TRANSFERT'),
    1001, 5000, 4.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'TRANSFERT'),
    5001, 20000, 3.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'TRANSFERT'),
    20001, 50000, 2.00, 0
UNION ALL SELECT 
    (SELECT id FROM types_operations WHERE code = 'TRANSFERT'),
    50001, 99999999, 1.00, 0;

-- ==========================
-- BAREMES DEPOT (sans frais)
-- ==========================
INSERT INTO baremes_frais(type_operation_id, montant_min, montant_max, taux_pourcentage, frais_fixe)
SELECT 
    (SELECT id FROM types_operations WHERE code = 'DEPOT'),
    0, 99999999, 0.00, 0;

ALTER TABLE clients ADD COLUMN pourcentage_epargne INTEGER DEFAULT 0;

CREATE TABLE epargnes(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    solde INTEGER DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(client_id) REFERENCES clients(id) ON DELETE CASCADE
 );

 CREATE TABLE transactions_epargne(
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL,
    type VARCHAR(20) NOT NULL,
    montant INTEGER ,
    solde_avant INTEGER,
    solde_apres INTEGER,
    description TEXT,
    transaction_origine_id INTEGER,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY(transaction_origine_id) REFERENCES transactions(id)

 );

 CREATE INDEX idx_epargnes_client_id ON epargnes(client_id);
 CREATE INDEX idx_transactions_epargnes_client ON transactions_epargne(client_id);

INSERT OR IGNORE INTO epargnes (client_id, solde)
SELECT id, 0 FROM clients;

UPDATE clients SET pourcentage_epargne = 10 WHERE pourcentage_epargne IS NULL;