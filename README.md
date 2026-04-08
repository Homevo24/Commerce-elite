# Architecture de la base de données

## Tables principales

### users
- id (PK)
- name
- email (unique)
- email_verified_at
- password
- remember_token
- shop_name
- phone
- address
- currency (FCFA, EUR, USD)
- savings_rate
- savings_frequency (daily, weekly, monthly)
- savings_base (profit, revenue)
- savings_auto_enabled
- reserve_amount
- reserve_frequency (daily, weekly, monthly)
- monthly_objective
- timestamps

### products
- id (PK)
- user_id (FK → users.id)
- name
- sku (unique)
- description
- purchase_price
- selling_price
- stock_quantity
- alert_threshold
- unit
- category
- is_active
- timestamps

### sales
- id (PK)
- user_id (FK → users.id)
- invoice_number (unique)
- total_amount
- profit_amount
- paid_amount
- payment_status (paid, pending, partial)
- payment_method (cash, mobile_money, card, credit)
- sale_date
- notes
- timestamps

### sale_items
- id (PK)
- sale_id (FK → sales.id)
- product_id (FK → products.id, nullable)
- quantity
- unit_price
- purchase_price
- subtotal
- timestamps

### savings
- id (PK)
- user_id (FK → users.id)
- amount
- source (auto_daily, auto_weekly, auto_monthly, manual)
- period_type (daily, weekly, monthly)
- description
- date
- timestamps

### personal_reserves
- id (PK)
- user_id (FK → users.id)
- amount
- source (auto, manual)
- description
- date
- timestamps

### ai_recommendations
- id (PK)
- user_id (FK → users.id)
- product_id (FK → products.id)
- recommended_quantity
- reason
- priority (urgent, high, medium, low)
- status (pending, ordered, ignored)
- generated_at
- timestamps

### stock_alerts
- id (PK)
- user_id (FK → users.id)
- product_id (FK → products.id)
- alert_type (low_stock, out_of_stock)
- is_read
- created_at

### notifications
- id (UUID, PK)
- type
- notifiable_id
- notifiable_type
- data
- read_at
- timestamps

### product_activity_logs
- id (PK)
- user_id (FK → users.id)
- product_id (FK → products.id, nullable)
- action
- meta (json)
- timestamps

## Tables techniques
- password_reset_tokens
- sessions
- cache
- cache_locks
- jobs
- job_batches
- failed_jobs

---

## Schéma des relations principales

- Un utilisateur (users) possède plusieurs produits, ventes, économies, réserves, recommandations IA, alertes de stock, logs d’activité produit.
- Un produit appartient à un utilisateur, a plusieurs éléments de vente, recommandations IA, alertes de stock, logs d’activité produit.
- Une vente appartient à un utilisateur, a plusieurs éléments de vente.
- Un élément de vente relie une vente à un produit.
- Une économie ou une réserve appartient à un utilisateur.
- Une recommandation IA relie un utilisateur à un produit.
- Une alerte de stock relie un utilisateur à un produit.
- Un log d’activité produit relie un utilisateur à un produit (optionnel).
- Les notifications sont morphables (peuvent concerner users ou autres modèles).

---

## Diagramme simplifié (texte)

users
	├──< products
	├──< sales
	│      └──< sale_items >── products
	├──< savings
	├──< personal_reserves
	├──< ai_recommendations >── products
	├──< stock_alerts >── products
	├──< product_activity_logs >── products

notifications (morph)

---

> Pour un diagramme visuel, utiliser un outil comme dbdiagram.io ou draw.io avec ces relations.
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
