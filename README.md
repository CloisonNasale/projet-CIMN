# 🚀 Guide de Démarrage Rapide - Application CIMN

## ⚠️ Problème Actuel

L'application est complète mais ne peut pas se connecter à la base de données car MySQL nécessite une authentification.

## ✅ Solution Simple (1 commande)

Exécutez ce script qui va tout configurer automatiquement :

```bash
./setup_database.sh
```

**Ce script va :**
1. Créer un utilisateur MySQL `cimn_user` avec le mot de passe `cimn_password`
2. Créer la base de données `cimn`
3. Créer toutes les tables nécessaires
4. Insérer les données de test
5. Mettre à jour automatiquement le fichier `.env`

Votre mot de passe sudo sera demandé une seule fois.

## 🎯 Après l'Installation

Une fois le script exécuté avec succès, démarrez le serveur :

```bash
symfony server:start
```

Puis ouvrez votre navigateur à :
```
http://127.0.0.1:8000/mission/
```

## 📋 Que Contient l'Application ?

### Fonctionnalités
- ✅ Liste des missions avec tableau
- ✅ Création de nouvelles missions
- ✅ Modification des missions existantes
- ✅ Suppression de missions
- ✅ Interface verte moderne et responsive

### Données de Test Incluses

**Clients :**
- Entreprise ABC
- Société XYZ
- SARL Martin

**Types de Mission :**
- Audit
- Déclaration fiscale
- Conseil
- Bilan

**États :**
- En cours
- Terminée
- En attente

**Salariés :**
- Sophie LEBRUN
- David CHEVALLIER
- Claire ROUSSEL

**Missions Exemples :**
1. Audit comptable annuel - 5000€
2. Déclaration TVA - 1500€

## 🎨 Aperçu de l'Interface

L'application utilise un thème **vert** avec :
- Couleurs principales : #2d6a4f et #52b788
- Design moderne avec gradients
- Animations au survol
- Formulaires intuitifs
- Tableaux responsive

## 🔧 En Cas de Problème

### Le script échoue

Vérifiez que MySQL est démarré :
```bash
sudo systemctl status mysql
```

Si MySQL n'est pas démarré :
```bash
sudo systemctl start mysql
```

### Erreur de connexion

Vérifiez le fichier `.env` - la ligne DATABASE_URL doit être :
```
DATABASE_URL="mysql://cimn_user:cimn_password@localhost:3306/cimn?serverVersion=8.0&charset=utf8mb4"
```

### Le serveur ne démarre pas

```bash
symfony server:stop
symfony server:start
```

## 📁 Structure du Projet

```
code/
├── setup_database.sh          ← Script d'installation (EXÉCUTEZ CELUI-CI)
├── src/
│   ├── Controller/
│   │   └── MissionController.php
│   ├── Entity/
│   │   ├── Mission.php
│   │   ├── Client.php
│   │   ├── TypeMission.php
│   │   ├── EtatMission.php
│   │   └── Salarie.php
│   └── Form/
│       └── MissionType.php
└── templates/
    ├── base.html.twig         ← Template avec CSS vert
    └── mission/
        ├── index.html.twig
        └── formulaire.html.twig
```

## ✨ Prêt à Utiliser !

Une fois le script exécuté, votre application sera 100% fonctionnelle avec :
- ✅ Base de données configurée
- ✅ Tables créées
- ✅ Données de test insérées
- ✅ Interface verte et moderne
- ✅ CRUD complet pour les missions
