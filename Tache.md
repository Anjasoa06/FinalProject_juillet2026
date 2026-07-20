# TÂCHES - CÔTÉ OPÉRATEUR - Ricardo
## Système Mobile Money - CodeIgniter 4 & SQLite

---

##  INFORMATIONS GÉNÉRALES
- **Projet** : Simulateur Mobile Money
- **Framework** : CodeIgniter 4
- **Base de données** : SQLite
- **Rôle** : Développement côté opérateur
- **Version** : 1.0

---

##  OBJECTIFS OPÉRATEUR

### 1. AUTHENTIFICATION OPÉRATEUR
| Tâche | Description 
|-------|-------------
| 1.1 | Créer le contrôleur `Auth.php` dans `Controllers/operateur/` 
| 1.2 | Créer la vue de connexion `login.php` dans `Views/operateur/` 
| 1.3 | Mettre en place la session opérateur 
| 1.4 | Login avec email et mot de passe (prédéfini) 
| 1.5 | Gérer les erreurs de connexion 

**Détails techniques :**
- Email : `admin@mobilemoney.com`
- Mot de passe : `admin123`
- Stockage en session : `operateur_logged_in`, `operateur_email`
- Redirection vers le dashboard après connexion

---

### 2. DASHBOARD OPÉRATEUR
| Tâche | Description 
|-------|-------------
| 2.1 | Créer le contrôleur `Dashboard.php` 
| 2.2 | Afficher les statistiques (clients, transactions, gains) 
| 2.3 | Créer le menu de navigation 
| 2.4 | Afficher les dernières transactions 

**Statistiques à afficher :**
- Nombre total de clients
- Nombre total de transactions
- Total des gains (frais)
- Solde total des clients

**Actions disponibles :**
- Gérer les préfixes
- Gérer les types d'opérations
- Gérer les barèmes de frais
- Voir les gains
- Gérer les clients

---

### 3. GESTION DES PRÉFIXES
| Tâche | Description 
|-------|-------------
| 3.1 | Créer le contrôleur `Prefixe.php` 
| 3.2 | Créer le modèle `PrefixeModel.php` 
| 3.3 | Lister les préfixes 
| 3.4 | Ajouter un préfixe 
| 3.5 | Supprimer un préfixe 

**Règles métier :**
- Un préfixe est unique (ex: 034)
- Un préfixe ne peut pas être dupliqué
- Les préfixes sont utilisés pour valider les numéros de téléphone
- Les préfixes autorisés par défaut : 032, 033, 034, 037, 038, 076, 077, 078

**Fonctionnalités :**
- Formulaire d'ajout avec validation
- Liste des préfixes avec possibilité de suppression
- Confirmation avant suppression

---

### 4. GESTION DES TYPES D'OPÉRATIONS
| Tâche | Description 
|-------|-------------
| 4.1 | Créer le contrôleur `TypeOperation.php` 
| 4.2 | Créer le modèle `TypeOperationModel.php` 
| 4.3 | Lister les types d'opérations 
| 4.4 | Ajouter un type d'opération 
| 4.5 | Modifier un type d'opération 
| 4.6 | Supprimer un type d'opération 

**Types par défaut :**
- DEPOT - Dépôt
- RETRAIT - Retrait
- TRANSFERT - Transfert

**Fonctionnalités :**
- Formulaire d'ajout (code, libellé, description)
- Liste avec options de modification
- Activation/Désactivation d'un type
- Suppression avec confirmation

---

### 5. GESTION DES BARÈMES DE FRAIS
| Tâche | Description 
|-------|-------------
| 5.1 | Créer le contrôleur `Bareme.php` 
| 5.2 | Créer le modèle `BaremeModel.php` 
| 5.3 | Lister les barèmes par type 
| 5.4 | Ajouter un barème 
| 5.5 | Modifier un barème 
| 5.6 | Supprimer un barème 

**Barèmes par défaut pour RETRAIT :**
| Montant min | Montant max | Taux (%) |
|-------------|-------------|----------|
| 0 | 1000 | 5.00 |
| 1001 | 5000 | 4.00 |
| 5001 | 20000 | 3.00 |
| 20001 | 50000 | 2.00 |
| 50001 | 99999999 | 1.00 |

**Barèmes par défaut pour TRANSFERT :**
| Montant min | Montant max | Taux (%) |
|-------------|-------------|----------|
| 0 | 1000 | 5.00 |
| 1001 | 5000 | 4.00 |
| 5001 | 20000 | 3.00 |
| 20001 | 50000 | 2.00 |
| 50001 | 99999999 | 1.00 |

**Barèmes par défaut pour DEPOT :**
| Montant min | Montant max | Taux (%) |
|-------------|-------------|----------|
| 0 | 99999999 | 0.00 |

**Fonctionnalités :**
- Formulaire d'ajout (type, min, max, taux, frais fixe)
- Liste des barèmes par type
- Modification des barèmes existants
- Suppression avec confirmation

---

### 6. GESTION DES GAINS
| Tâche | Description 
|-------|-------------
| 6.1 | Créer le contrôleur `Gain.php` 
| 6.2 | Afficher les gains par type d'opération 
| 6.3 | Afficher les gains par période 
| 6.4 | Exporter les données (optionnel) 

**Informations affichées :**
- Total des gains générés
- Nombre de transactions par type
- Total des frais par type
- Gains journaliers (30 derniers jours)
- Moyenne des gains par jour

**Statistiques :**
- Gains par type d'opération (Dépôt, Retrait, Transfert)
- Nombre d'opérations par type
- Évolution des gains dans le temps
- Top des clients générant le plus de gains (optionnel)

---

### 7. GESTION DES CLIENTS (CÔTÉ OPÉRATEUR)
| Tâche | Description 
|-------|-------------
| 7.1 | Créer le contrôleur `Client.php` 
| 7.2 | Lister tous les clients 
| 7.3 | Voir le détail d'un client 
| 7.4 | Activer/Désactiver un client 
| 7.5 | Voir les transactions d'un client 

**Informations affichées :**
- ID, Nom, Prénom, Numéro de téléphone
- Solde actuel
- Statut (actif/inactif)
- Date de création
- Historique des transactions

**Fonctionnalités :**
- Liste complète des clients avec recherche (optionnel)
- Détail d'un client avec son historique
- Activation/Désactivation d'un client
- Export des données clients (optionnel)

---

### 8. INTERFACE UTILISATEUR
| Tâche | Description 
|-------|-------------
| 8.1 | Utiliser Bootstrap pour le design 
| 8.2 | Créer un layout principal (navbar, sidebar) 
| 8.3 | Rendre l'application responsive 
| 8.4 | Utiliser des messages flash (succès/erreur) 
| 8.5 | Ajouter des icônes FontAwesome 
| 8.6 | Afficher les montants en FCFA 
| 8.7 | Design uniforme pour toutes les pages 

**Éléments d'interface :**
- Navbar avec le nom de l'opérateur connecté
- Sidebar ou menu de navigation
- Cartes pour les statistiques
- Tableaux pour les listes
- Modals pour les formulaires de modification
- Alertes pour les messages flash

---

### 9. SÉCURITÉ & VALIDATIONS
| Tâche | Description 
|-------|-------------
| 9.1 | Vérifier l'authentification avant chaque action 
| 9.2 | Validation des données côté serveur 
| 9.3 | Protection CSRF sur tous les formulaires 
| 9.4 | Échappement des données affichées 
| 9.5 | Gestion des sessions (timeout) 
| 9.6 | Validation des montants (positifs) 
| 9.7 | Validation des prefixes (3 chiffres) 

**Règles de validation :**
- Les montants doivent être positifs
- Les montants min < montants max
- Les taux doivent être >= 0
- Les codes sont en majuscules
- Les prefixes font 3 chiffres

---

### 10. ROUTES OPÉRATEUR
| Tâche | Description 
|-------|-------------
| 10.1 | `/operateur` - Page de connexion 
| 10.2 | `/operateur/login` - Traitement login 
| 10.3 | `/operateur/logout` - Déconnexion 
| 10.4 | `/operateur/dashboard` - Dashboard 
| 10.5 | `/operateur/prefixes` - Gestion prefixes 
| 10.6 | `/operateur/types` - Gestion types d'opérations 
| 10.7 | `/operateur/baremes` - Gestion barèmes 
| 10.8 | `/operateur/gains` - Voir les gains 
| 10.9 | `/operateur/clients` - Gestion clients 

---

# CLIENT - Anjasoa

##  INFORMATIONS GÉNÉRALES
- **Projet** : Simulateur Mobile Money
- **Framework** : CodeIgniter 4
- **Base de données** : SQLite
- **Rôle** : Développement côté client
- **Version** : 1.0

# 2. Base de données

Créer les tables nécessaires.

## Client

- id
- nom
- prenom
- numero_telephone
- solde
- created_at
- updated_at

---

## Transactions

- id
- type_operation
- expediteur_id
- destinataire_id
- montant
- frais
- montant_total
- date_transaction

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

- Interface Login
- Vérification du numéro
- Création automatique du client
- Gestion de la session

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

- Dashboard
- Carte du solde
- Menu de navigation

---

# 5. Consultation du solde

Le client peut consulter son solde à tout moment.

Tâches

- Affichage du solde
- Rafraîchissement après chaque opération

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

- Formulaire dépôt
- Validation
- Mise à jour du solde
- Enregistrement dans l'historique
- Message de succès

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

- Formulaire retrait
- Vérification du solde
- Calcul des frais
- Mise à jour du solde
- Historique
- Gestion des erreurs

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

- Formulaire transfert
- Recherche du destinataire
- Vérification du solde
- Calcul des frais
- Débit expéditeur
- Crédit destinataire
- Historique
- Gestion des erreurs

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

- Liste des transactions
- Tri par date
- Pagination

---

# 10. Validation

Toutes les opérations doivent vérifier :

- montant positif
- montant numérique
- numéro valide
- solde suffisant
- impossible de transférer à soi-même

---

# 11. Interface utilisateur

- Layout principal
- Navbar
- Messages Flash
- Responsive
- Pages d'erreur

---

# 12. Architecture CodeIgniter

## Controllers

- AuthController
- DashboardController
- DepotController
- RetraitController
- TransfertController
- HistoriqueController

---

## Models

- ClientModel
- TransactionModel

---

## Views

- login.php
- dashboard.php
- depot.php
- retrait.php
- transfert.php
- historique.php
- layout.php

---

## Routes

- /
- /login
- /logout
- /dashboard
- /depot
- /retrait
- /transfert
- /historique

---

# 13. Tests

- Connexion avec un nouveau numéro
- Connexion avec un ancien numéro
- Dépôt
- Retrait valide
- Retrait avec solde insuffisant
- Transfert valide
- Transfert vers un numéro inexistant
- Historique
- Déconnexion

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