# 📚 Application Web - Gestion de Bibliothèque Universitaire

## Description
Application web complète pour la gestion d'une bibliothèque universitaire, permettant de gérer les livres, les utilisateurs, les emprunts et les retours.

---

## 🚀 Installation

### Prérequis
- **PHP 7.4+** installé
- **MySQL 5.7+** ou **MariaDB 10.3+**
- Serveur web : **XAMPP**, **WAMP**, **MAMP** ou **Apache**

### Étapes d'installation

#### 1. Copier les fichiers
Placez le dossier `library_app` dans le répertoire de votre serveur web :
- **XAMPP (Windows)** : `C:\xampp\htdocs\library_app`
- **WAMP (Windows)** : `C:\wamp64\www\library_app`
- **MAMP (Mac)** : `/Applications/MAMP/htdocs/library_app`

#### 2. Créer la base de données

**Option A : Via phpMyAdmin**
1. Ouvrez phpMyAdmin : `http://localhost/phpmyadmin`
2. Cliquez sur "Importer"
3. Sélectionnez le fichier `database.sql`
4. Cliquez sur "Exécuter"

**Option B : Via ligne de commande**
```bash
mysql -u root -p < database.sql
```

#### 3. Configurer la connexion

Ouvrez le fichier `config.php` et modifiez si nécessaire :
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'university_library');
```

#### 4. Accéder à l'application

Ouvrez votre navigateur et allez à :
```
http://localhost/library_app
```

---

## 👤 Comptes par défaut

Tous les utilisateurs ont le mot de passe par défaut : **123456** (sauf admin)

| Email | Mot de passe | Type | Nom |
|-------|------|------|-----|
| admin@univ.dz | admin123 | **Admin** | Système Admin |
| ahmed@univ.dz | 123456 | Étudiant | Ahmed Benali |
| sara@univ.dz | 123456 | Étudiant | Sara Zitouni |
| karim@univ.dz | 123456 | Étudiant | Karim Mansouri |
| nadia@univ.dz | 123456 | Étudiant | Nadia Hamdi |
| youssef@univ.dz | 123456 | Étudiant | Youssef Boudiaf |
| amina@univ.dz | 123456 | Enseignant | Amina Hadjadj |
| rachid@univ.dz | 123456 | Enseignant | Rachid Messaoudi |
| leila@univ.dz | 123456 | Enseignant | Leila Bouzid |

**Note:** Les mots de passe sont maintenant hashés avec SHA256 pour plus de sécurité.

---

## 📋 Fonctionnalités

### 🔐 Système de Rôles

L'application dispose maintenant de 3 types de comptes :

#### 👨‍💼 Administrateur
- ✅ Accès complet à toutes les fonctionnalités
- ✅ Gestion des livres (ajouter, modifier, supprimer)
- ✅ Gestion des utilisateurs
- ✅ Gestion complète des emprunts et retards
- ✅ Rapports et statistiques

#### 👨‍🎓 Étudiant / 👨‍🏫 Enseignant
- ✅ Voir tous les livres et leur disponibilité
- ✅ Réserver un livre indisponible
- ✅ Recevoir une notification quand le livre est disponible
- ✅ Emprunter et retourner des livres
- ✅ Consulter leurs emprunts en cours et historiques
- ✅ Gérer leurs réservations
- ✅ Boîte de réception pour les notifications

### 1. Tableau de bord
- Statistiques en temps réel
- Vue d'ensemble des emprunts
- Alertes sur les retards
- Indicateurs clés (KPIs)

### 2. Gestion des Livres
- ✅ Ajouter, modifier, supprimer des livres
- ✅ Recherche et filtres (catégorie, disponibilité)
- ✅ Gestion des exemplaires
- ✅ Association des auteurs
- ✅ Suivi de la disponibilité

### 3. Gestion des Utilisateurs
- ✅ Ajouter des étudiants et enseignants
- ✅ Profils détaillés
- ✅ Recherche et filtres
- ✅ Suivi des emprunts par utilisateur

### 4. Gestion des Emprunts
- ✅ Nouvel emprunt (utilisateur + exemplaire)
- ✅ Retour de livres avec calcul automatique des retards
- ✅ Prolongation d'emprunt (+7 jours)
- ✅ Historique complet
- ✅ Filtres par statut

### 5. Gestion des Retards
- ✅ Liste de tous les retards
- ✅ Retour avec régularisation
- ✅ Statistiques des retards

### 6. Rapports et Requêtes
Les 6 requêtes demandées sont implémentées :
1. Livres disponibles avec auteurs
2. Utilisateurs ayant emprunté
3. Livres Informatique disponibles
4. Livres empruntés par Ahmed en 2025
5. Livres jamais empruntés
6. Utilisateurs avec retards

---

## 🗄️ Structure de la Base de Données

### Tables principales

| Table | Description |
|-------|-------------|
| `Categorie` | Catégories de livres (8 catégories) |
| `Editeur` | Éditeurs de livres (6 éditeurs) |
| `Auteur` | Auteurs (10 auteurs) |
| `Livre` | Livres avec ISBN, titre, année (12 livres) |
| `Livre_Auteur` | Relation many-to-many livres/auteurs |
| `Exemplaire` | Exemplaires physiques (16 exemplaires) |
| `Utilisateur` | Étudiants et enseignants (8 utilisateurs) |
| `Emprunt` | Emprunts en cours et historiques (12 emprunts) |
| `Historique_Emprunt` | Archive des emprunts terminés |

---

## 🎨 Interface Utilisateur

- **Design moderne** avec sidebar de navigation
- **Responsive** : adapté mobile et tablette
- **Modals** pour les formulaires d'ajout/modification
- **Badges colorés** pour les statuts
- **Alertes** pour les notifications
- **Tableaux** avec actions rapides

---

## ⚙️ Configuration

### Paramètres d'emprunt (dans `config.php`)
```php
define('EMPRUNT_DUREE_JOURS', 14);    // Durée : 14 jours
```

### Modification des paramètres
- **Durée d'emprunt** : changer `EMPRUNT_DUREE_JOURS`
- **Base de données** : modifier `DB_HOST`, `DB_USER`, `DB_PASS`

---

## 📁 Structure des Fichiers

```
library_app/
├── assets/
│   ├── css/
│   │   └── style.css          # Styles CSS
│   └── js/
│       └── app.js             # JavaScript
├── includes/
│   ├── Database.php           # Classe de connexion DB
│   ├── Livre.php              # Modèle Livre
│   ├── Utilisateur.php        # Modèle Utilisateur
│   ├── Emprunt.php            # Modèle Emprunt
│   ├── Reservation.php        # Modèle Réservation (NEW)
│   ├── Notification.php       # Modèle Notification (NEW)
│   ├── auth.php               # Vérification auth
│   ├── admin_guard.php        # Protection admin (NEW)
│   ├── header.php             # En-tête HTML
│   └── footer.php             # Pied de page HTML
├── pages/
│   ├── dashboard.php          # Tableau de bord admin
│   ├── livres.php             # Gestion des livres (Admin)
│   ├── utilisateurs.php       # Gestion des utilisateurs (Admin)
│   ├── emprunts.php           # Gestion des emprunts (Admin)
│   ├── retards.php            # Gestion des retards (Admin)
│   ├── rapports.php           # Rapports et requêtes (Admin)
│   ├── user_dashboard.php     # Dashboard étudiant/enseignant (NEW)
│   ├── mes_emprunts.php       # Mes emprunts (NEW)
│   ├── mes_reservations.php   # Mes réservations (NEW)
│   ├── notifications.php      # Notifications (NEW)
│   ├── api.php                # API livres
│   └── api_user.php           # API utilisateurs
├── config.php                 # Configuration
├── database.sql               # Script de création DB
├── migrate_rbac.sql           # Script migration (NEW)
├── index.php                  # Page de connexion
├── register.php               # Page d'inscription (NEW)
└── logout.php                 # Déconnexion
```

---

## 🔒 Sécurité

- **Vérification d'authentification** sur toutes les pages
- **Sessions PHP** pour la gestion des utilisateurs
- **Mots de passe hashés** avec SHA256
- **Requêtes préparées** (PDO) contre les injections SQL
- **Échappement HTML** pour prévenir les attaques XSS
- **Contrôle d'accès basé sur les rôles** (Admin, Étudiant, Enseignant)
- **Protection des pages admin** contre les accès non autorisés

---

## 🛠️ Technologies Utilisées

- **Backend** : PHP 7.4+
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML5, CSS3, JavaScript
- **Icons** : Font Awesome 6.4.0
- **Architecture** : MVC (Modèle-Vue-Contrôleur)

---

## 📊 Données de Démonstration

L'application est livrée avec des données de test :
- **8 catégories** de livres
- **6 éditeurs**
- **10 auteurs**
- **12 livres** avec leurs auteurs
- **16 exemplaires** physiques
- **8 utilisateurs** (5 étudiants, 3 enseignants)
- **12 emprunts** (en cours, retournés, en retard)

---

## 🎯 Utilisation

### Ajouter un livre (Admin uniquement)
1. Cliquer sur "Ajouter un livre"
2. Remplir le formulaire (titre, ISBN, catégorie, éditeur)
3. Cliquer sur "Ajouter"

### Faire un emprunt (Admin uniquement)
1. Aller dans "Emprunts"
2. Cliquer sur "Nouvel emprunt"
3. Sélectionner l'utilisateur et l'exemplaire
4. Confirmer

### Retourner un livre
**Admin:** Dans la liste des emprunts, cliquer sur le bouton vert "Retour"
**Étudiant/Enseignant:** Aller dans "Mes Emprunts" et cliquer "Retourner"

### Réserver un livre (Étudiant/Enseignant)
1. Consulter le catalogue depuis votre tableau de bord
2. Si un livre est indisponible, cliquer sur "Réserver"
3. Vous recevrez une notification quand le livre sera disponible

### Consulter ses notifications
1. Cliquer sur "Notifications" dans le menu
2. Voir toutes vos notifications (réservations disponibles, rappels, etc.)
3. Marquer comme lu ou supprimer

---

## 🔄 Migration depuis une ancienne version

Si vous avez déjà installé la base de données, exécutez le script de migration :

**Option A : Via phpMyAdmin**
1. Ouvrez phpMyAdmin : `http://localhost/phpmyadmin`
2. Sélectionnez la base `university_library`
3. Allez dans l'onglet "SQL"
4. Copiez et exécutez le contenu de `migrate_rbac.sql`

**Option B : Via ligne de commande**
```bash
mysql -u root -p university_library < migrate_rbac.sql
```

---

## 🐛 Résolution de Problèmes

### Erreur de connexion à la base de données
- Vérifier que MySQL est démarré
- Vérifier les identifiants dans `config.php`
- Vérifier que la base `university_library` existe

### Page blanche
- Activer l'affichage des erreurs dans PHP :
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Problème de chargement des CSS/JS
- Vérifier que `APP_URL` dans `config.php` correspond à l'URL réelle
- Exemple : `define('APP_URL', 'http://localhost/library_app');`

---

## 📝 Améliorations Futures

- [ ] Export PDF des rapports
- [ ] Notifications par email pour les retards et réservations
- [ ] Code-barres pour les emprunts
- [ ] API REST complète
- [ ] Statistiques avancées avec graphiques
- [ ] Multi-langue (FR/AR/EN)
- [ ] Système de prêt entre utilisateurs
- [ ] Avis et notes sur les livres

---

## 📄 Licence

Projet éducatif - Université

---

## 👨‍💻 Développement

Développé avec ❤️ pour la gestion de bibliothèque universitaire.
