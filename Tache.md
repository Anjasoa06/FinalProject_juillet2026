
# CLient

# 2. Base de données

Créer les tables nécessaires.

## Client

- [ ] id
- [ ] nom
- [ ] prenom
- [ ] numero_telephone
- [ ] solde
- [ ] created_at
- [ ] updated_at

---

## Transactions

- [ ] id
- [ ] type_operation
- [ ] expediteur_id
- [ ] destinataire_id
- [ ] montant
- [ ] frais
- [ ] montant_total
- [ ] date_transaction

---

# 3. Authentification

## Login automatique

Le client ne crée pas de compte.

Fonctionnement :

- saisir son numéro
- vérifier si le préfixe existe
- si le numéro existe :
    - connexion
- sinon :
    - créer automatiquement le client avec un solde initial de 0 Ar
    - connecter le client

Tâches

- [ ] Interface Login
- [ ] Vérification du numéro
- [ ] Création automatique du client
- [ ] Gestion de la session

---

# 4. Tableau de bord

Créer la page d'accueil du client.

Informations affichées :

- nom
- numéro
- solde actuel

Actions disponibles

- Dépôt
- Retrait
- Transfert
- Historique

Tâches

- [ ] Dashboard
- [ ] Carte du solde
- [ ] Menu de navigation

---

# 5. Consultation du solde

Le client peut consulter son solde à tout moment.

Tâches

- [ ] Affichage du solde
- [ ] Rafraîchissement après chaque opération

---

# 6. Dépôt

Le dépôt est supposé être automatique.

Fonctionnement

Le client saisit :

- montant

Le système :

- ajoute le montant au solde
- enregistre la transaction

Tâches

- [ ] Formulaire dépôt
- [ ] Validation
- [ ] Mise à jour du solde
- [ ] Enregistrement dans l'historique
- [ ] Message de succès

---

# 7. Retrait

Fonctionnement

Le client saisit :

- montant

Le système

- vérifie que le solde est suffisant
- récupère les frais définis par l'opérateur
- débite :
    montant + frais
- enregistre la transaction

Tâches

- [ ] Formulaire retrait
- [ ] Vérification du solde
- [ ] Calcul des frais
- [ ] Mise à jour du solde
- [ ] Historique
- [ ] Gestion des erreurs

---

# 8. Transfert

Fonctionnement

Le client saisit

- numéro destinataire
- montant

Le système

- vérifie que le destinataire existe
- vérifie le solde
- calcule les frais
- débite l'expéditeur
- crédite le destinataire
- enregistre la transaction

Tâches

- [ ] Formulaire transfert
- [ ] Recherche du destinataire
- [ ] Vérification du solde
- [ ] Calcul des frais
- [ ] Débit expéditeur
- [ ] Crédit destinataire
- [ ] Historique
- [ ] Gestion des erreurs

---

# 9. Historique

Afficher toutes les opérations du client.

Informations

- date
- type
- montant
- frais
- destinataire (si transfert)
- expéditeur (si réception)
- solde après opération (optionnel)

Fonctions

- [ ] Liste des transactions
- [ ] Tri par date
- [ ] Pagination

---

# 10. Validation

Toutes les opérations doivent vérifier :

- [ ] montant positif
- [ ] montant numérique
- [ ] numéro valide
- [ ] solde suffisant
- [ ] impossible de transférer à soi-même

---

# 11. Interface utilisateur

- [ ] Layout principal
- [ ] Navbar
- [ ] Messages Flash
- [ ] Responsive
- [ ] Pages d'erreur

---

# 12. Architecture CodeIgniter

## Controllers

- [ ] AuthController
- [ ] DashboardController
- [ ] DepotController
- [ ] RetraitController
- [ ] TransfertController
- [ ] HistoriqueController

---

## Models

- [ ] ClientModel
- [ ] TransactionModel

---

## Views

- [ ] login.php
- [ ] dashboard.php
- [ ] depot.php
- [ ] retrait.php
- [ ] transfert.php
- [ ] historique.php
- [ ] layout.php

---

## Routes

- [ ] /
- [ ] /login
- [ ] /logout
- [ ] /dashboard
- [ ] /depot
- [ ] /retrait
- [ ] /transfert
- [ ] /historique

---

# 13. Tests

- [ ] Connexion avec un nouveau numéro
- [ ] Connexion avec un ancien numéro
- [ ] Dépôt
- [ ] Retrait valide
- [ ] Retrait avec solde insuffisant
- [ ] Transfert valide
- [ ] Transfert vers un numéro inexistant
- [ ] Historique
- [ ] Déconnexion

---

# Dépendance avec le côté opérateur

Le côté client utilisera les données créées par l'opérateur :

- Préfixes autorisés
- Types d'opérations
- Barèmes de frais

Le calcul des frais devra être effectué à partir des barèmes enregistrés par l'opérateur afin que toute modification soit automatiquement prise en compte.

---

# Livrables

- Authentification automatique
- Consultation du solde
- Dépôt
- Retrait
- Transfert
- Historique des transactions
- Interface responsive
- Validation complète des opérations