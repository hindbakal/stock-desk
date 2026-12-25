# Stock Desk

[![tests](https://github.com/hindbakal/stock-desk/actions/workflows/tests.yml/badge.svg)](https://github.com/hindbakal/stock-desk/actions/workflows/tests.yml)
![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777bb4)
![Laravel 13](https://img.shields.io/badge/Laravel-13-ff2d20)
![MySQL](https://img.shields.io/badge/MySQL-8.4-4479a1)

Stock Desk is a small inventory and purchasing app for a shop or an office. It shows what is in stock, what it is worth, and what needs to be reordered. Every delivery and every item that leaves is recorded, so the history of each product is always there. The interface is in **English and French**.

*Français plus bas.*

![Dashboard](docs/dashboard-en.png)

## Features

- **Dashboard:** number of products, units in stock, stock value in CAD, and the items at or below their reorder level.
- **Products:** create, edit and delete products, with search by name or SKU and a "to reorder" filter.
- **Stock movements:** record stock in and stock out with a note. Each movement stores the balance after it, and the app refuses to ship more than is in stock.
- **Suppliers:** keep supplier contacts and link them to products.
- **CSV export:** download the stock list, ready to open in Excel (UTF-8 with accents).
- **Bilingual:** English and French, picked from the browser's language or the switch in the header. Amounts follow each language's format ($1,234.50 / 1 234,50 $).

| Products | Product page (French) |
|---|---|
| ![Products](docs/products-en.png) | ![Product page in French](docs/product-fr.png) |

## How it's built

- **Laravel 13** on PHP 8.3, Blade templates and plain CSS (no build step).
- **MySQL** in production, SQLite for a quick local start.
- `App\Services\StockService` records every movement in a database transaction with a row lock, so two people can't push the same item below zero at the same time.
- Validation with Form Requests, translated error messages, and quantities that can only change through movements (never through the product form).
- **18 automated tests** (PHPUnit) covering stock rules, pages, validation, CSV export and both languages.
- **GitHub Actions** runs the tests on SQLite and on MySQL 8.4, plus a code style check with Laravel Pint, on every push.

## Run it locally

Requirements: PHP 8.3 with the `pdo_sqlite` extension, and Composer.

```bash
git clone https://github.com/hindbakal/stock-desk.git
cd stock-desk
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000. The demo data is a small office-supply store in Winnipeg.

To use MySQL instead, set `DB_CONNECTION=mysql` and the `DB_*` values in `.env`, then run `php artisan migrate --seed`.

Run the tests with `php artisan test`.

## Project structure

```
app/Services/StockService.php       stock rules (transaction, row lock, no negative stock)
app/Http/Controllers/               dashboard, products, movements, suppliers, CSV export, language
app/Http/Requests/                  validation rules
app/Http/Middleware/SetLocale.php   picks English or French
database/migrations/                suppliers, products, stock_movements
lang/fr.json, lang/fr/              French interface and validation messages
resources/views/                    Blade templates
tests/                              unit and feature tests
```

---

## En français

Stock Desk est une petite application de gestion des stocks et des achats pour un commerce ou un bureau. Elle montre ce qui est en stock, sa valeur, et ce qu’il faut commander. Chaque entrée et chaque sortie est enregistrée, avec l’historique de chaque produit. L’interface est en **français et en anglais**.

- Tableau de bord : nombre de produits, unités en stock, valeur du stock en dollars canadiens et produits sous le seuil de réapprovisionnement.
- Produits, fournisseurs et mouvements de stock, avec recherche et filtre « à commander ».
- Une sortie ne peut jamais dépasser le stock disponible (transaction et verrouillage de ligne).
- Export CSV, 18 tests automatisés, intégration continue sur SQLite et MySQL.

## Author

**Hind Bakal**, web and mobile application developer · [hindbakal.github.io](https://hindbakal.github.io) · [GitHub](https://github.com/hindbakal) · [LinkedIn](https://www.linkedin.com/in/hind-bakal-42222158)

Licensed under the [MIT License](LICENSE).
