# TÂCHES - CÔTÉ OPÉRATEUR - Anjasoa
## Système Mobile Money - CodeIgniter 4 & SQLite

---

# VERSION 2.0 - ÉVOLUTIONS CÔTÉ OPÉRATEUR

## INFORMATIONS GÉNÉRALES

- **Projet** : Simulateur Mobile Money
- **Framework** : CodeIgniter 4
- **Base de données** : SQLite
- **Rôle** : Développement côté opérateur
- **Version** : 2.0

---

# OBJECTIFS VERSION 2

Ajout des fonctionnalités permettant à l'opérateur de :

- Gérer les préfixes appartenant à d'autres opérateurs
- Configurer les commissions supplémentaires sur les transferts inter-opérateurs
- Séparer les gains internes et externes
- Visualiser les montants dus à chaque opérateur

---

# 1. GESTION DES PRÉFIXES DES AUTRES OPÉRATEURS

## Objectif

Permettre à un opérateur de configurer les préfixes utilisés par les autres opérateurs afin de reconnaître automatiquement le réseau du destinataire lors d'un transfert.

---

## Tâches

| Tâche | Description |
|-------|-------------|
| 1.1 | Modifier la gestion actuelle des préfixes |
| 1.2 | Ajouter la notion d'opérateur associé à un préfixe |
| 1.3 | Permettre l'ajout de préfixes appartenant aux autres opérateurs |
| 1.4 | Afficher la liste des préfixes par opérateur |
| 1.5 | Modifier un préfixe existant |
| 1.6 | Supprimer un préfixe |

---

## Nouvelle structure des préfixes

Chaque préfixe doit contenir :

| Champ | Description |
|-------|-------------|
| id | Identifiant |
| prefixe | Préfixe téléphone (ex: 032, 031) |
| operateur | Nom de l'opérateur associé |
| statut | Actif / Inactif |
| created_at | Date de création |

---

## Règles métier

- Un même préfixe ne peut pas être enregistré plusieurs fois.
- Un préfixe doit être associé à un opérateur.
- Les préfixes de l'opérateur principal restent prioritaires.
- Les préfixes des autres opérateurs servent uniquement à identifier les transferts externes.

---

## Exemple

| Préfixe | Opérateur |
|---------|-----------|
| 034 | Opérateur actuel |
| 038 | Opérateur actuel |
| 032 | Autre opérateur |
| 037 | Autre opérateur |

---

# 2. CONFIGURATION DES COMMISSIONS INTER-OPÉRATEURS

## Objectif

Permettre à l'opérateur de définir un pourcentage supplémentaire appliqué lorsqu'un transfert est effectué vers un autre opérateur.

---

## Tâches

| Tâche | Description |
|-------|-------------|
| 2.1 | Créer la gestion des commissions inter-opérateurs |
| 2.2 | Créer le modèle `CommissionInterOperateurModel.php` |
| 2.3 | Créer le contrôleur `Commission.php` |
| 2.4 | Ajouter une interface de configuration |
| 2.5 | Modifier une commission existante |
| 2.6 | Supprimer une commission |

---

## Structure commission

| Champ | Description |
|-------|-------------|
| id | Identifiant |
| operateur_source | Opérateur émetteur |
| operateur_destination | Opérateur destinataire |
| pourcentage | Pourcentage supplémentaire |
| statut | Actif/Inactif |

---

## Règles métier

- La commission supplémentaire est appliquée uniquement aux transferts externes.
- Les transferts internes utilisent uniquement le barème classique.
- Le pourcentage doit être supérieur ou égal à 0.
- La modification doit être prise en compte automatiquement côté client.

---

# 3. SITUATION DES GAINS PAR TYPE D'OPÉRATEUR

## Objectif

Modifier la page : afin de séparer les gains internes et les gains provenant des autres opérateurs.

---

## Tâches

| Tâche | Description |
|-------|-------------|
| 3.1 | Modifier la page des gains existante |
| 3.2 | Séparer les transactions internes |
| 3.3 | Séparer les transactions inter-opérateurs |
| 3.4 | Ajouter les filtres par opérateur |
| 3.5 | Mettre à jour les statistiques |

---

## Nouvelle présentation

### Gains opérateur actuel

Afficher :

- Nombre de transactions internes
- Total des frais internes
- Gain total généré
- Répartition par type d'opération

Types :

- Dépôt
- Retrait
- Transfert interne


---

### Gains provenant des autres opérateurs

Afficher :

- Nombre de transferts externes
- Frais supplémentaires générés
- Commission gagnée
- Répartition par opérateur destinataire

---

## Exemple affichage

| Type | Nombre | Frais générés |
|------|--------|---------------|
| Transfert interne | 120 | 50 000 Ar |
| Transfert vers Opérateur B | 40 | 20 000 Ar |
| Transfert vers Opérateur C | 25 | 12 000 Ar |

---

# 4. SITUATION DES MONTANTS À ENVOYER AUX AUTRES OPÉRATEURS

## Objectif

Créer une page permettant de connaître les montants à reverser aux autres opérateurs suite aux transactions inter-opérateurs.

---

## Tâches

| Tâche | Description |
|-------|-------------|
| 4.1 | Créer la page de situation des montants opérateurs |
| 4.2 | Calculer les montants par opérateur |
| 4.3 | Afficher le détail des transactions concernées |
| 4.4 | Ajouter un filtre par période |
| 4.5 | Ajouter un statut de règlement |

---

## Informations affichées

Pour chaque opérateur :

- Nom de l'opérateur
- Nombre de transferts effectués
- Montant total transféré
- Commission générée
- Montant à envoyer
- Statut du paiement

---

## Exemple

| Opérateur | Montant transféré | Commission | Montant à envoyer |
|-----------|------------------|------------|-------------------|
| Opérateur B | 500 000 Ar | 10 000 Ar | 490 000 Ar |
| Opérateur C | 300 000 Ar | 6 000 Ar | 294 000 Ar |
 
---

# 5. MODIFICATION BASE DE DONNÉES

## Nouvelles tables nécessaires

---

## Table `operateurs`

| Champ | Type |
|-------|------|
| id | INTEGER |
| nom | VARCHAR |
| statut | INTEGER |
| created_at | DATETIME |

---

## Table `prefixes`

Modification :

Ajouter :

| Champ | Type |
|-------|------|
| operateur_id | INTEGER |

---

## Table `commissions_inter_operateurs`

Créer :

| Champ | Type |
|-------|------|
| id | INTEGER |
| operateur_source_id | INTEGER |
| operateur_destination_id | INTEGER |
| pourcentage | DECIMAL |
| statut | INTEGER |

---

## Table `reglements_operateurs`

Créer :

| Champ | Type |
|-------|------|
| id | INTEGER |
| operateur_id | INTEGER |
| montant | DECIMAL |
| statut | VARCHAR |
| date_reglement | DATETIME |

---

# 6. MODIFICATION CALCUL DES FRAIS

## Objectif

Adapter le calcul des frais côté client.

---

## Nouvelle logique

Lors d'un transfert :

1. Identifier le préfixe du destinataire.
2. Trouver son opérateur.
3. Vérifier si l'opérateur est différent.
4. Appliquer :
    - frais normal
    - commission inter-opérateur

---


# 7. INTERFACE UTILISATEUR VERSION 2

Ajouter au menu opérateur :

- Gestion des préfixes externes
- Gestion des commissions
- Situation des gains
- Montants à envoyer aux opérateurs

---

# 8. ROUTES VERSION 2

Ajouter :

| Route | Fonction |
|-------|----------|
| `/operateur/operateurs` | Gestion opérateurs |
| `/operateur/prefixes` | Gestion préfixes |
| `/operateur/commissions` | Gestion commissions |
| `/operateur/gains` | Situation des gains |
| `/operateur/reglements` | Montants à envoyer |

---

# 9. TESTS VERSION 2

Tester :

- Ajout d'un préfixe externe
- Détection automatique de l'opérateur destinataire
- Transfert interne sans commission supplémentaire
- Transfert externe avec commission
- Calcul correct des gains
- Affichage séparé des gains
- Calcul des montants à reverser
- Modification d'une commission
- Suppression d'un opérateur

---

# LIVRABLES VERSION 2

- Gestion des préfixes multi-opérateurs
- Gestion des commissions inter-opérateurs
- Séparation gains internes / externes
- Tableau des montants à envoyer aux opérateurs
- Mise à jour automatique du calcul des frais côté client
- Interface opérateur complète version 2

# TODO - v2 client Ricardo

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