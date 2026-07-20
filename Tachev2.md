# TODO - v2 client

### I. Option inclure les frais de retrait lors de l'envoi
- [x] Ajout d'une option "Inclure les frais" dans le formulaire de retrait
- [x] Calcul des frais selon le bareme de l'operateur
- [x] Si l'option est activee, les frais sont deduits du montant envoye
- [x] Si l'option est desactivee, les frais sont ajoutes au montant total
- [x] Affichage du detail des frais dans le message de confirmation

### II. Envoi multiple vers plusieurs numeros (meme operateur)
- [x] Ajout d'un champ pour saisir plusieurs numeros separes par des virgules
- [x] Division du montant total entre les destinataires
- [x] Verification que tous les numeros sont du meme operateur
- [x] Execution des transferts en boucle
- [x] Gestion des erreurs par destinataire
- [x] Message de confirmation avec le detail des transferts

### III. Fichiers modifies
- [x] app/Controllers/clients/Retrait.php
- [x] app/Views/clients/retrait.php
- [x] app/Controllers/clients/Transfert.php
- [x] app/Views/clients/transfert.php

### IV. Compatibilite
- [x] Les nouvelles fonctionnalites sont compatibles avec la base de donnees existante
- [x] Les transactions sont correctement enregistrees dans l'historique
- [x] Les soldes sont correctement mis a jour