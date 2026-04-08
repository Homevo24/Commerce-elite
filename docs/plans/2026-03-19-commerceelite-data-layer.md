# CommerceElite Data Layer Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Ajouter les migrations, modeles Eloquent et seeders initiaux de CommerceElite pour la gestion commerciale d'une boutique.

**Architecture:** Le travail est decoupe en trois blocs TDD. D'abord le schema de base de donnees et les contraintes relationnelles, ensuite les modeles et leur logique metier, puis les seeders deterministes relies a l'utilisateur de test. Les tests SQLite en memoire servent de filet de securite.

**Tech Stack:** Laravel, Eloquent ORM, PHPUnit, SQLite in-memory, Breeze/Blade.

---

### Task 1: Schema CommerceElite

**Files:**
- Create: `tests/Feature/CommerceEliteSchemaTest.php`
- Create: `database/migrations/*_add_commerceelite_fields_to_users_table.php`
- Create: `database/migrations/*_create_products_table.php`
- Create: `database/migrations/*_create_sales_table.php`
- Create: `database/migrations/*_create_sale_items_table.php`
- Create: `database/migrations/*_create_savings_table.php`
- Create: `database/migrations/*_create_personal_reserves_table.php`
- Create: `database/migrations/*_create_ai_recommendations_table.php`
- Create: `database/migrations/*_create_stock_alerts_table.php`

**Step 1: Write the failing test**
- Verifier l'existence des nouvelles tables.
- Verifier les colonnes metier ajoutees a `users`.
- Verifier les contraintes clees etrangeres critiques.

**Step 2: Run test to verify it fails**
- Run: `php artisan test tests/Feature/CommerceEliteSchemaTest.php`
- Expected: FAIL car les tables/colonnes n'existent pas encore.

**Step 3: Write minimal implementation**
- Ajouter les 8 migrations demandees avec les bons defaults, enums et comportements `cascade`/`set null`.

**Step 4: Run test to verify it passes**
- Run: `php artisan test tests/Feature/CommerceEliteSchemaTest.php`
- Expected: PASS.

### Task 2: Modeles CommerceElite

**Files:**
- Create: `tests/Unit/CommerceEliteModelsTest.php`
- Modify: `app/Models/User.php`
- Create: `app/Models/Product.php`
- Create: `app/Models/Sale.php`
- Create: `app/Models/SaleItem.php`
- Create: `app/Models/Saving.php`
- Create: `app/Models/PersonalReserve.php`
- Create: `app/Models/AiRecommendation.php`
- Create: `app/Models/StockAlert.php`

**Step 1: Write the failing test**
- Verifier les relations principales.
- Verifier les casts, scopes et l'accessor de marge produit.

**Step 2: Run test to verify it fails**
- Run: `php artisan test tests/Unit/CommerceEliteModelsTest.php`
- Expected: FAIL car les modeles et comportements n'existent pas encore.

**Step 3: Write minimal implementation**
- Ajouter les modeles, `$fillable`, `$casts`, relations et scopes demandes.

**Step 4: Run test to verify it passes**
- Run: `php artisan test tests/Unit/CommerceEliteModelsTest.php`
- Expected: PASS.

### Task 3: Seeders CommerceElite

**Files:**
- Create: `tests/Feature/CommerceEliteSeedersTest.php`
- Create: `database/seeders/UserSeeder.php`
- Create: `database/seeders/ProductSeeder.php`
- Modify: `database/seeders/DatabaseSeeder.php`

**Step 1: Write the failing test**
- Verifier la creation de l'utilisateur de test.
- Verifier la creation de 20 produits lies a cet utilisateur, dont des stocks bas.

**Step 2: Run test to verify it fails**
- Run: `php artisan test tests/Feature/CommerceEliteSeedersTest.php`
- Expected: FAIL car les seeders n'existent pas encore.

**Step 3: Write minimal implementation**
- Ajouter des seeders deterministes et mettre a jour `DatabaseSeeder`.

**Step 4: Run test to verify it passes**
- Run: `php artisan test tests/Feature/CommerceEliteSeedersTest.php`
- Expected: PASS.

### Task 4: Verification finale

**Files:**
- Review: `app/Models/*.php`
- Review: `database/migrations/*.php`
- Review: `database/seeders/*.php`

**Step 1: Run focused tests**
- Run: `php artisan test tests/Feature/CommerceEliteSchemaTest.php tests/Unit/CommerceEliteModelsTest.php tests/Feature/CommerceEliteSeedersTest.php`

**Step 2: Run lints and formatting checks**
- Run: `php artisan test`
- Run: `vendor/bin/pint --test`

**Step 3: Manual handoff**
- Fournir au user les commandes `php artisan migrate:fresh` puis `php artisan db:seed`.
