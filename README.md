# Hack News

Site d'actualités cybersécurité construit avec **Laravel 12**, **Livewire 4** (composants single-file) et **Tailwind CSS v4 / Vite**.

## Fonctionnalités

### Public
- `/` : accueil avec articles publiés, recherche en direct et filtre par catégorie.
- `/article/{slug}` : détail d'un article, source, auteur, tags et articles liés.

### Administration (protégée par `is_admin`)
- `/admin/login` : connexion admin (rate limiting, 5 essais).
- `/admin/dashboard` : statistiques et derniers articles.
- `/admin/articles`, `/admin/articles/create`, `/admin/articles/{article}/edit` : gestion des articles (publier/brouillon, image à la une, SEO).
- `/admin/categories`, `/admin/tags`, `/admin/sources` : gestion des taxonomies et sources.
- `POST /admin/logout` : déconnexion.

## Structure principale

| Chemin | Rôle |
| --- | --- |
| `routes/web.php` | Routes publiques et admin |
| `app/Http/Middleware/AdminMiddleware.php` | Protection des routes admin |
| `app/Models/` | `Article`, `Category`, `Tag`, `Source`, `User` |
| `database/migrations/` | Schéma complet de la base de données |
| `database/seeders/DatabaseSeeder.php` | Création du compte admin initial |
| `resources/views/components/` | Composants Livewire 4 (`⚡*.blade.php`) |
| `resources/views/layouts/app.blade.php` | Layout principal |
| `resources/css/app.css`, `resources/js/app.js` | Assets Vite / Tailwind |

> Les fichiers `⚡*.blade.php` sont des composants **Livewire 4 single-file** : la classe PHP et la vue Blade sont dans le même fichier. C'est la convention attendue par `Route::livewire()`.

## Installation

Prérequis : PHP 8.2+, Composer, Node.js / npm, MySQL (ou SQLite).

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Configurer la base dans `.env` :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hack_news
DB_USERNAME=root
DB_PASSWORD=
```

Puis :

```bash
php artisan migrate --seed
php artisan storage:link
npm run build   # ou npm run dev
php artisan serve
```

- Site : http://127.0.0.1:8000
- Admin : http://127.0.0.1:8000/admin/login

**Compte admin créé par le seeder :**
- Email : `admin@hacknews.com`
- Mot de passe : `password`

> ⚠️ Changez ce mot de passe avant toute mise en production. Le fichier `.env` n'est pas versionné (voir `.gitignore`) : ne le partagez pas.

## Base de données

Migrations fournies :
- `users` (dont `is_admin`), `password_reset_tokens`, `sessions`
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`
- `categories`, `sources`, `tags`, `articles`, `article_tag` (pivot)

`SESSION_DRIVER`, `CACHE_STORE` et `QUEUE_CONNECTION` utilisent le driver `database`, d'où les tables système ci-dessus.

## Notes

- Les images uploadées sont stockées dans `storage/app/public/articles` et servies via le lien `public/storage` (`php artisan storage:link`).
- Le projet est fourni sans `vendor/` ni `node_modules/` : pensez à lancer `composer install` et `npm install`.
