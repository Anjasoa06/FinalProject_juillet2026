ALTER TABLE types_operations ADD COLUMN promotion_pourcentage REAL DEFAULT 0;
ALTER TABLE types_operations ADD COLUMN promotion_actif INTEGER DEFAULT 0;

ALTER TABLE transactions ADD COLUMN economie_promotion INTEGER DEFAULT 0;

UPDATE types_operations SET promotion_pourcentage = 10, promotion_actif = 1
where code = 'TRANSFERT';

SELECT id,code,nom,promotion_pourcentage, promotion_actif FROM types_operations;



