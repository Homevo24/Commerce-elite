# 13. MODÉLISATION DE LA BASE DE DONNÉES

La base de données de CommerceElite est structurée pour répondre aux besoins d’un commerce de détail moderne, avec une forte cohérence relationnelle et une extensibilité pour de futurs modules. Voici une description détaillée :

## Tables principales et champs

### 1. users
- **Champs principaux** : id (PK), name, email (unique), email_verified_at, password, remember_token, timestamps
- **Particularités** : Table centrale, chaque utilisateur possède sa propre boutique et toutes les données sont liées à un user.

### 2. products
- **Champs principaux** : id (PK), user_id (FK), name, sku (unique), description, purchase_price, selling_price, stock_quantity, alert_threshold, unit, category, is_active, timestamps
- **Relations** :
  - Un user possède plusieurs products (user_id)
  - Un product a plusieurs sale_items, stock_alerts, activity_logs, ai_recommendations
- **Particularités** : Gestion du stock, seuil d’alerte, SKU unique, catégories libres.

### 3. sales
- **Champs principaux** : id (PK), user_id (FK), invoice_number (unique), total_amount, profit_amount, paid_amount, payment_status, payment_method, sale_date, notes, timestamps
- **Relations** :
  - Un user possède plusieurs sales
  - Une sale a plusieurs sale_items
- **Particularités** : Gestion multi-méthodes de paiement, suivi du statut de paiement.

### 4. sale_items
- **Champs principaux** : id (PK), sale_id (FK), product_id (FK, nullable), quantity, unit_price, purchase_price, subtotal, timestamps
- **Relations** :
  - Un sale possède plusieurs sale_items
  - Un sale_item appartient à un product
- **Particularités** : Permet de lier plusieurs produits à une vente, gestion du stock en cascade.

### 5. savings
- **Champs principaux** : id (PK), user_id (FK), amount, source, period_type, description, date, timestamps
- **Relations** :
  - Un user possède plusieurs savings
- **Particularités** : Historique des économies, sources multiples (auto, manuel).

### 6. personal_reserves
- **Champs principaux** : id (PK), user_id (FK), amount, source, description, date, timestamps
- **Relations** :
  - Un user possède plusieurs personal_reserves
- **Particularités** : Gestion séparée des réserves personnelles, crédit manuel ou automatique.

### 7. ai_recommendations
- **Champs principaux** : id (PK), user_id (FK), product_id (FK), recommended_quantity, reason, priority, status, generated_at, timestamps
- **Relations** :
  - Un user possède plusieurs ai_recommendations
  - Un product possède plusieurs ai_recommendations
- **Particularités** : Priorisation (urgent, haut, moyen, faible), suivi du statut (pending, ordered, ignored).

### 8. stock_alerts
- **Champs principaux** : id (PK), user_id (FK), product_id (FK), alert_type, is_read, created_at
- **Relations** :
  - Un user possède plusieurs stock_alerts
  - Un product possède plusieurs stock_alerts
- **Particularités** : Alertes automatiques sur seuil de stock, gestion de la lecture.

### 9. notifications
- **Champs principaux** : id (UUID, PK), type, notifiable_id, notifiable_type, data, read_at, timestamps
- **Relations** :
  - Morphable : notifications liées à users ou autres entités
- **Particularités** : Système centralisé, extensible à d’autres modules.

### 10. product_activity_logs
- **Champs principaux** : id (PK), user_id (FK), product_id (FK, nullable), action, meta (json), timestamps
- **Relations** :
  - Un user possède plusieurs product_activity_logs
  - Un product possède plusieurs product_activity_logs
- **Particularités** : Historique détaillé des actions sur chaque produit (création, modification, ajustement de stock, suppression).

## Tables techniques
- password_reset_tokens : gestion des resets de mot de passe
- sessions : gestion des sessions utilisateur
- jobs, job_batches, failed_jobs : gestion des files d’attente
- cache, cache_locks : gestion du cache applicatif

## Synthèse des relations
- Un user possède tous les objets principaux (produits, ventes, économies, réserves, recommandations, alertes, logs)
- Un produit appartient à un user, et relie ventes, alertes, logs, recommandations
- Une vente relie un user à plusieurs produits via sale_items
- Les notifications sont morphables et peuvent concerner plusieurs entités

## Particularités
- Toutes les relations sont en clé étrangère avec suppression en cascade pour garantir l’intégrité.
- Les champs critiques sont indexés (email, sku, invoice_number).
- Les logs et notifications permettent un audit complet des actions et événements.
# 12. ARCHITECTURE GLOBALE DE LA PLATEFORME

La plateforme CommerceElite adopte une architecture monolithique moderne basée sur le framework Laravel (MVC), adaptée pour la gestion d’un commerce de détail avec des modules fortement intégrés. Voici les principaux aspects de cette architecture :

### 1. Modèle-Vue-Contrôleur (MVC)
L’application sépare clairement la logique métier (Modèles Eloquent), la gestion des requêtes (Contrôleurs) et l’affichage (Vues Blade). Cela facilite la maintenance, l’évolution et les tests.

### 2. Backend Laravel
- **Modèles** : Chaque entité métier (produit, vente, utilisateur, etc.) dispose d’un modèle Eloquent, gérant les relations et la persistance.
- **Contrôleurs** : Orchestrent les actions utilisateur, la validation, l’accès aux services et la gestion des réponses.
- **Services** : Les traitements complexes (recommandations IA, gestion de stock, calculs d’épargne) sont isolés dans des services dédiés pour une meilleure réutilisabilité.
- **Migrations & Seeders** : La structure de la base de données est versionnée et automatisée.

### 3. Frontend Blade & TailwindCSS
- **Vues Blade** : Génèrent dynamiquement le HTML côté serveur, avec des composants réutilisables pour les formulaires, tableaux, notifications, etc.
- **TailwindCSS** : Permet un design moderne, responsive et cohérent sur toute la plateforme.
- **Alpine.js** : Ajoute de l’interactivité légère (modales, menus, etc.) sans complexité excessive.

### 4. Communication et API internes
- Les modules communiquent principalement via des appels internes (services, modèles).
- Quelques routes API (statistiques, graphiques) exposent des données en JSON pour le dashboard, consommées en AJAX.

### 5. Sécurité et middleware
- Toutes les routes sensibles sont protégées par des middlewares d’authentification.
- CSRF, validation des entrées et gestion des permissions sont assurées par Laravel.

### 6. Systèmes complémentaires
- **Queue** : File d’attente pour les tâches asynchrones (emails, notifications, génération PDF).
- **Cache** : Optimisation des performances pour les statistiques et données volumineuses.
- **Mailing** : Envoi d’emails transactionnels (Mailtrap en dev, Mailgun/Sendgrid en prod).
- **PDF** : Génération de documents via dompdf.

### 7. Tests automatisés
- Les tests unitaires et fonctionnels couvrent chaque module, garantissant la robustesse de l’ensemble.

### 8. Déploiement
- L’application est conçue pour être déployée sur un hébergement PHP/MySQL classique, avec build frontend via Vite.

Cette architecture permet à la fois rapidité de développement, évolutivité et robustesse, tout en restant accessible à des équipes de taille réduite.
# 11. DESCRIPTION DÉTAILLÉE DES MODULES

# CHARTE GRAPHIQUE ET DESIGN SYSTEM

## Concept visuel

L’interface de CommerceElite adopte un style moderne, épuré et professionnel, pensé pour la clarté et l’accessibilité sur desktop comme sur mobile. L’accent est mis sur la lisibilité, la hiérarchie visuelle et la rapidité d’accès aux fonctionnalités clés. L’utilisation de TailwindCSS permet une grande cohérence graphique et une personnalisation rapide.

## Palette de couleurs

La palette repose sur des tons bleus profonds, du blanc/gris clair pour les fonds, et des touches de couleurs vives pour les éléments interactifs :

- **Bleu foncé principal** : #001233 (fond sidebar, titres)
- **Bleu secondaire** : #0466C8 (boutons, icônes, logo)
- **Bleu clair** : #e9ecef (fonds de contenu)
- **Gris clair** : #f8fafc, #e9ecef (fonds, modales)
- **Gris moyen** : #8899bb (liens inactifs)
- **Rouge d’alerte** : #780000 (états d’erreur, alertes)
- **Indigo** : focus et bordures interactives (focus:ring-indigo-500)
- **Autres** : palette Tailwind pour les états (hover, active, etc.)

Les couleurs sont définies en CSS custom properties dans app.css et utilisées dans toute la plateforme.

## Typographies

- **Police principale** : Poppins (importée via Google Fonts)
- **Police alternative (fallback)** : Figtree (config Tailwind), puis sans-serif
- **Utilisation** :  
  - Titres : Poppins, gras ou semi-gras
  - Textes courants : Poppins, poids normal
  - Boutons/labels : majuscules, tracking large, fort contraste

## Composants UI réutilisables

Le design system repose sur de nombreux composants Blade réutilisables, stylés avec Tailwind et la palette maison :

- **Boutons** :  
  - primary-button (fond bleu foncé, texte blanc, hover/active)
  - secondary-button, danger-button (variantes contextuelles)
- **Inputs & formulaires** :  
  - text-input (bords arrondis, focus indigo)
  - input-label (gris foncé, taille adaptée)
  - input-error (texte rouge, petit)
- **Navigation** :  
  - nav-link (soulignement dynamique, couleur selon l’état actif)
  - sidebar-nav__link (effet fusion, coins concaves, badge d’alerte)
- **Modales** :  
  - modal (fond blanc, overlay gris, responsive, transitions douces)
- **Dropdowns, menus, badges** :  
  - dropdown, dropdown-link, responsive-nav-link
- **Logo** :  
  - SVG personnalisé, carré bleu secondaire, tracé blanc stylisé
- **Alertes & notifications** :  
  - badges, toasts, icônes contextuelles

## Particularités

- **Responsive** : Tous les composants sont adaptés mobile/desktop (flex, grid, breakpoints Tailwind).
- **Accessibilité** : Focus visible, contrastes forts, navigation clavier (modales, boutons).
- **Effets** : Transitions douces sur hover, focus, ouverture de modale.
- **Personnalisation** : Variables CSS pour la sidebar, les rayons, les couleurs principales.

### 1. Gestion des utilisateurs
Permet l’inscription, la connexion, la vérification d’email, la réinitialisation du mot de passe et la gestion du profil utilisateur. L’utilisateur peut modifier ses informations personnelles, son mot de passe, et configurer les paramètres de sa boutique (nom, téléphone, devise, etc.). Sécurité assurée par Laravel Breeze, validation des emails, et middleware d’authentification.

### 2. Gestion des produits
Module central pour la création, modification, suppression et consultation des produits. Chaque produit possède un SKU unique, un prix d’achat, un prix de vente, une quantité en stock, un seuil d’alerte, une unité et une catégorie. L’utilisateur peut rechercher, filtrer et ajuster le stock en temps réel. Les actions sur les produits sont historisées (logs).

### 3. Gestion des ventes (Point de Vente)
Permet d’enregistrer des ventes, d’ajouter plusieurs produits à une vente, de générer des factures PDF, de suivre le statut de paiement (payé, partiel, en attente) et la méthode de paiement (cash, mobile money, carte, crédit). Chaque vente est liée à un utilisateur et à des produits via les éléments de vente (SaleItems).

### 4. Gestion des stocks et alertes
Surveille automatiquement les niveaux de stock. Génère des alertes en cas de stock bas ou rupture. Les alertes sont visibles dans le tableau de bord et via le module de notifications. L’utilisateur peut ajuster le stock manuellement ou via les ventes.

### 5. Gestion de l’épargne et des réserves personnelles
Permet à l’utilisateur de définir un taux d’épargne automatique (sur le profit ou le chiffre d’affaires), une fréquence (quotidienne, hebdo, mensuelle) et de suivre ses économies. Les réserves personnelles peuvent être créditées automatiquement ou manuellement. Un historique détaillé est disponible.

### 6. Recommandations IA (réassort)
Analyse l’historique des ventes et les niveaux de stock pour suggérer automatiquement les quantités à recommander pour chaque produit. Classe les recommandations par priorité (urgent, haut, moyen, faible). L’utilisateur peut valider, ignorer ou marquer comme commandé chaque recommandation. Génération de listes PDF pour le réassort.

### 7. Tableau de bord
Affiche des statistiques clés : ventes, marges, économies, réserves, alertes de stock, recommandations IA. Graphiques dynamiques (chart.js) pour le suivi de l’activité sur différentes périodes. Accès rapide aux modules principaux.

### 8. Notifications
Centralise toutes les notifications importantes : alertes de stock, objectifs d’épargne atteints, réserves créditées, etc. L’utilisateur peut marquer comme lues, supprimer ou consulter l’historique des notifications.

### 9. Génération de documents PDF
Permet de générer et télécharger des factures de vente, des listes de réassort, etc. via le package dompdf. Les documents sont formatés pour impression et archivage.

### 10. Tests automatisés
Chaque module dispose de tests unitaires et fonctionnels pour garantir la fiabilité : création de produits, ventes, recommandations IA, notifications, etc. Les tests utilisent la base de données en mémoire pour simuler des scénarios réels.
# Dossier de Soutenance – CommerceElite

---

## 1bis. ARBORESCENCE DE L’APPLICATION

L’arborescence du projet CommerceElite suit les conventions Laravel, tout en intégrant des dossiers métiers et des personnalisations pour la gestion complète d’un commerce de détail. Voici la structure principale et le rôle de chaque dossier/fichier :

### Racine du projet

- **artisan** : Interface CLI Laravel pour les commandes (migrations, seed, serve, etc.)
- **composer.json** : Dépendances PHP et configuration du projet backend
- **package.json** : Dépendances JS, outils front (Vite, Tailwind, Alpine.js)
- **vite.config.js** : Configuration du build frontend (Vite)
- **tailwind.config.js** : Configuration de TailwindCSS (palette, breakpoints, etc.)
- **README.md** : Documentation rapide du projet
- **phpunit.xml** : Configuration des tests automatisés

### Dossiers principaux

- **app/** : Code métier Laravel
  - **Models/** : Modèles Eloquent (User, Product, Sale, etc.)
  - **Http/**
    - **Controllers/** : Contrôleurs RESTful pour chaque module (produits, ventes, dashboard, auth…)
    - **Requests/** : FormRequests pour la validation centralisée des données
  - **Notifications/** : Notifications système (alertes, réserves créditées, etc.)
  - **Observers/** : Observateurs d’événements sur les modèles (logs, alertes)
  - **Providers/** : Fournisseurs de services Laravel (boot, config)
  - **Services/** : Logique métier avancée (IA, gestion de stock, calculs d’épargne)
  - **View/Components/** : Composants Blade réutilisables (UI)

- **bootstrap/** : Initialisation de l’application (chargement, cache)

- **config/** : Fichiers de configuration (app, auth, mail, queue, etc.)

- **database/**
  - **migrations/** : Scripts de création/modification des tables
  - **seeders/** : Données de démo
  - **factories/** : Génération de données fictives pour les tests

- **public/** : Racine web (index.php, assets compilés, images)

- **resources/**
  - **views/** : Vues Blade (auth, dashboard, produits, ventes, etc.)
  - **css/** : Feuilles de style (app.css, variables CSS)
  - **js/** : Scripts front (Alpine.js, interactions)

- **routes/** : Définition des routes web, API, console

- **storage/** : Fichiers générés (logs, cache, uploads, sessions)

- **tests/** : Tests unitaires et fonctionnels (Feature, Unit)

- **vendor/** : Dépendances PHP installées par Composer

### Détails complémentaires

- **app/Services/** : Contient la logique métier avancée, par exemple :
  - **AiRecommendationService.php** : Génération des recommandations IA pour le réassort
  - **SavingsService.php** : Calculs d’épargne automatique
  - **StockService.php** : Gestion des seuils de stock et alertes
  - **ProductActivityLogger.php** : Historique des actions sur les produits

- **app/Observers/** : Permet de déclencher des actions automatiques lors de la création/modification/suppression d’entités (ex : log d’activité, génération d’alertes)

- **resources/views/components/** : Composants UI Blade réutilisables (boutons, inputs, modales, navigation, logo SVG)

- **resources/css/app.css** : Définition des variables CSS (couleurs, rayons, etc.), surcharge de Tailwind

- **routes/web.php** : Routes principales de l’application (pages, modules)
- **routes/auth.php** : Routes d’authentification (login, register, reset, etc.)
- **routes/console.php** : Commandes artisan personnalisées

- **database/migrations/** : Chaque fichier correspond à une table ou une évolution du schéma (users, products, sales, etc.)

- **tests/Feature/** : Tests fonctionnels simulant des scénarios réels (création de produit, vente, notification…)
- **tests/Unit/** : Tests unitaires sur les services, modèles, helpers

Cette organisation garantit la maintenabilité, la clarté et la séparation des responsabilités, tout en facilitant l’ajout de nouveaux modules ou fonctionnalités.

## 1. PRÉSENTATION GÉNÉRALE DU PROJET

- **Nom exact du projet** : CommerceElite
- **Description générale** :  
  CommerceElite est une application web de gestion de commerce de détail, permettant aux commerçants de gérer leurs produits, ventes, stocks, épargne, réserves personnelles, et de bénéficier de recommandations intelligentes pour le réassort.
- **Problématique résolue** :  
  Les petits commerçants manquent d’outils simples pour suivre leurs ventes, anticiper les ruptures de stock, optimiser leur trésorerie et automatiser leur gestion quotidienne. CommerceElite centralise ces besoins dans une interface unique, ergonomique et adaptée au contexte africain.
- **Public cible / utilisateurs finaux** :  
  Commerçants de détail, gérants de boutiques, TPE/PME, auto-entrepreneurs, principalement en Afrique francophone.

---

## 2. STACK TECHNIQUE

- **Langages utilisés** :  
  - PHP (backend)
  - JavaScript (frontend)
  - HTML/CSS (Blade, TailwindCSS)
- **Frameworks et versions** :  
  - Laravel 12.x (backend, composer.json)
  - Vite 7.x (build frontend, package.json)
  - TailwindCSS 3.x (UI)
  - Alpine.js 3.x (JS réactif)
- **Bibliothèques/packages notables** :  
  - barryvdh/laravel-dompdf (génération PDF)
  - chart.js (statistiques et graphiques)
  - laravel/breeze (authentification)
- **Base de données** :  
  - MySQL (configurée dans .env : DB_CONNECTION=mysql)
  - Configuration locale : hôte 127.0.0.1, base commerce_elite_db, utilisateur root
- **Systèmes complémentaires** :  
  - File d’attente : Laravel Queue (QUEUE_CONNECTION=database)
  - Cache : Laravel Cache (CACHE_STORE=database)
  - Mailing : SMTP (Mailtrap en dev, configurable pour Mailgun/Sendgrid en prod)
  - Stockage de session : base de données

---

## 3. ARCHITECTURE ET ORGANISATION DU CODE

- **Architecture** :  
  - Monolithique, MVC Laravel (Modèle-Vue-Contrôleur)
- **Structure des dossiers principaux** :
  - `app/Models/` : Modèles Eloquent (User, Product, Sale, etc.)
  - `app/Http/Controllers/` : Contrôleurs métier (produits, ventes, dashboard, auth…)
  - `app/Services/` : Services métiers (recommandations IA, gestion de stock…)
  - `resources/views/` : Vues Blade (auth, dashboard, produits, ventes…)
  - `routes/` : Définition des routes web et auth
  - `database/migrations/` : Migrations de schéma
  - `database/seeders/` : Seeders pour données de démo
  - `tests/` : Tests unitaires et fonctionnels
- **Organisation front-end** :
  - Vues Blade modulaires (par dossier : products, sales, dashboard, etc.)
  - Composants réutilisables dans `resources/views/components/`
  - Assets CSS/JS gérés par Vite et TailwindCSS
- **Organisation back-end** :
  - Contrôleurs RESTful, services métiers, modèles Eloquent
  - Séparation claire des responsabilités
- **Séparation API / front** :
  - Principalement SSR (Server Side Rendering) via Blade
  - Quelques routes API pour dashboard/statistiques (consommées en AJAX)

---

## 4. FONCTIONNALITÉS CLÉS

- **Modules & fonctionnalités** :
  - Gestion des utilisateurs (auth, profil, sécurité)
  - Gestion des produits (CRUD, recherche, ajustement de stock, alertes)
  - Gestion des ventes (POS, factures PDF, suivi des paiements)
  - Gestion de l’épargne et des réserves personnelles (automatique/manuelle)
  - Recommandations IA pour le réassort (analyse des ventes, suggestions)
  - Tableau de bord (statistiques, graphiques, alertes)
  - Notifications (alertes stock, objectifs atteints, etc.)
- **Fonctionnalités complexes/innovantes** :
  - Génération automatique de recommandations de réassort via un service IA
  - Génération de factures PDF
  - Graphiques dynamiques (chart.js)
- **Fonctionnalité IA/recommandation** :
  - Oui, module AiRecommendationService : analyse l’historique des ventes, détecte les besoins de réassort, priorise les urgences, propose des quantités à commander.
- **Authentification** :
  - Laravel Breeze (sessions, email verification, reset password)
  - Rôles simples (utilisateur unique, pas de multi-rôles avancés)
- **Tableau de bord** :
  - Statistiques de ventes, épargne, réserves, alertes, graphiques
- **Notifications** :
  - Système centralisé, notifications morphables (stock, épargne, objectifs…)

---

## 5. BASE DE DONNÉES

- **Modèles Eloquent & relations** :
  - User : hasMany Products, Sales, Savings, PersonalReserves, AiRecommendations, StockAlerts, ProductActivityLogs
  - Product : belongsTo User, hasMany SaleItems, StockAlerts, ActivityLogs, AiRecommendations
  - Sale : belongsTo User, hasMany SaleItems
  - SaleItem : belongsTo Sale, Product
  - Saving : belongsTo User
  - PersonalReserve : belongsTo User
  - AiRecommendation : belongsTo User, Product
  - StockAlert : belongsTo User, Product
  - ProductActivityLog : belongsTo User, Product
- **Migrations** :
  - Tables : users, products, sales, sale_items, savings, personal_reserves, ai_recommendations, stock_alerts, notifications, product_activity_logs, jobs, cache, sessions, etc.
- **Seeders/factories** :
  - Factories : UserFactory
  - Seeders : ProductSeeder, UserSeeder, DatabaseSeeder (données de démo)
- **Contraintes de sécurité** :
  - Validation des données (form requests, contrôleurs)
  - Champs cachés (password, remember_token)
  - Pas de soft deletes natifs (à ajouter si besoin)

---

## 6. SÉCURITÉ

- **Authentification** :
  - Sessions Laravel, vérification email, reset password
- **Rôles/permissions** :
  - Non implémenté (utilisateur unique, pas de gestion multi-rôles)
- **Mesures de sécurité** :
  - CSRF natif Laravel
  - Validation des entrées (formulaires, requêtes)
  - Hashage des mots de passe
  - Middleware d’authentification sur toutes les routes sensibles

---

## 7. TESTS ET DÉPLOIEMENT

- **Tests** :
  - Tests unitaires (tests/Unit/) : modèles, services
  - Tests fonctionnels (tests/Feature/) : AiRecommendation, Dashboard, Produits, Ventes, Auth, Notifications, etc.
- **Configuration déploiement** :
  - Pas de Dockerfile ou Procfile détecté
  - Déploiement cible : hébergement PHP/MySQL classique (compatible mutualisé ou VPS)
- **Environnement cible** :
  - Serveur Linux/Windows avec PHP 8.2+, MySQL, Node.js pour build front

---

## 8. PROBLÈMES RENCONTRÉS / DIFFICULTÉS

- **TODO/FIXME** :
  - Pas de TODO/FIXME détecté dans les fichiers principaux
- **Parties incomplètes** :
  - Pas de modules manifestement incomplets, mais la gestion avancée des rôles/permissions pourrait être ajoutée
- **Complexité** :
  - Génération des recommandations IA (analyse ventes, priorisation)
  - Génération PDF
  - Synchronisation stats/dashboard en temps réel

---

## 9. ÉVOLUTIONS FUTURES

- **Branches git/features** :
  - Non analysable ici (pas d’accès au git log)
- **Roadmap/README** :
  - README présent, pas de CHANGELOG ni de roadmap détaillée
- **Fonctionnalités manquantes** :
  - Gestion multi-utilisateurs/équipes
  - Gestion avancée des rôles/permissions
  - API publique ou mobile
  - Soft deletes, logs d’audit avancés

---

## 10. ÉLÉMENTS POUR LA SOUTENANCE

- **Résumé pour le jury** :  
  CommerceElite est une application web de gestion de commerce de détail, pensée pour les commerçants africains. Elle centralise la gestion des produits, ventes, stocks, épargne et propose des recommandations intelligentes pour optimiser le réassort. L’interface est moderne, adaptée au mobile, et intègre des outils d’automatisation pour simplifier la vie du commerçant.
- **Valeur ajoutée principale** :  
  Automatisation de la gestion commerciale et recommandations IA pour le réassort, adaptées au contexte local.
- **3 points techniques à mettre en avant** :
  1. Génération automatique de recommandations de réassort (IA métier)
  2. Génération de factures PDF et reporting graphique
  3. Architecture modulaire, tests unitaires/fonctionnels exhaustifs

---
