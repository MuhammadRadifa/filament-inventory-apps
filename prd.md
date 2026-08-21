# PRD — Product & Customer Management (Laravel + Filament Technical Test)

## 1. Overview
A simple internal application for managing **Product** and **Customer** data, built with Laravel and Filament. This PRD translates the technical test brief into a structured set of requirements to guide implementation.

- **Stack:** Laravel, Filament, Livewire, Alpine.js, MySQL/MariaDB
- **Target level:** Junior–Middle
- **Scope:** Single Filament admin panel covering Product and Customer resources, one Livewire widget, one Alpine.js interaction, and a simple business-logic action.

## 2. Goals
- Provide CRUD management for Products and Customers via Filament Resources.
- Demonstrate correct use of Eloquent (migrations, models, seeders).
- Demonstrate Filament table features: search, filters, sorting, custom formatting.
- Demonstrate a Livewire component that reads live aggregate data from the database.
- Demonstrate a simple Alpine.js UI toggle (no AJAX).
- Demonstrate simple business-rule enforcement via a Filament action.

## 3. Non-Goals
- No authentication/authorization design beyond Filament defaults.
- No API layer (REST/GraphQL) — Filament panel only.
- No payment, invoicing, or order-management features.
- Category/Product relation is a **bonus**, not required scope.

## 4. Data Model

### 4.1 Product
| Field | Type | Rules |
|---|---|---|
| id | bigint | PK |
| code | string | required, unique |
| name | string | required |
| price | decimal | required, numeric |
| stock | integer | required, integer, min 0 |
| is_active | boolean | default true/false |
| timestamps | — | created_at, updated_at |

### 4.2 Customer
| Field | Type | Rules |
|---|---|---|
| id | bigint | PK |
| code | string | required, unique |
| name | string | required |
| phone | string | nullable |
| address | text | nullable |
| is_active | boolean | |
| timestamps | — | created_at, updated_at |

### 4.3 Seeders
- Minimum 10 Product records.
- Minimum 5 Customer records.

## 5. Feature Requirements

### 5.1 Product Resource (Filament)
**Table columns:** Code, Name, Price (formatted as `Rp`, not `IDR`), Stock, Status, Created At.

**Table behavior:**
- Search by Code and Name.
- Filter by Status (Active/Inactive).
- Filter for products with `stock = 0`.
- Sortable by Name and Price.

**Form fields:**
- Code — required, unique.
- Name — required.
- Price — required, numeric.
- Stock — required, integer, min 0.
- Is Active — boolean toggle.

**Action — "Deactivate":**
- If `stock > 0`: block the action and show message *"Product masih memiliki stock. Product tidak dapat dinonaktifkan."*
- If `stock = 0`: set `is_active = false` and show success message *"Product berhasil dinonaktifkan."*

### 5.2 Customer Resource (Filament)
**Form fields:** Code, Name, Phone, Address, Is Active.

**Table columns:** Code, Name, Phone, Status.

**Table behavior:**
- Search by Code and Name.
- Filter by Status (Active/Inactive).

### 5.3 Livewire — Product Stock Widget
Displays, computed live from the database (no hardcoded values):
- Total Product
- Total Stock (sum)
- Stock Habis (count of products with stock = 0)

Includes a **Refresh** button that re-queries and updates the displayed values.

### 5.4 Alpine.js — Show/Hide Stock Info
On the Product page, a **"Show Stock Information"** button toggles visibility of a block showing Total Stock and Stock Habis.
- Click once → reveal (if hidden).
- Click again → hide (if visible).
- Pure client-side toggle — no AJAX call.

## 6. Bonus Scope (Optional)
- `Category` table: `id`, `name`.
- Relation: one Category has many Products (`1—*`).
- Add a Category **Select** field to the Product Resource form.

## 7. Short-Answer Questions
Part of the deliverable is a written Q&A (see README) covering:
1. `Model::get()` vs `Model::first()`
2. Purpose of `php artisan migrate`
3. Purpose of Eloquent Relationships (with example)
4. Purpose of Livewire in a Laravel app
5. Purpose of Alpine.js
6. Purpose of Git branches
7. First thing to check when seeing `SQLSTATE[HY000] [1045] Access denied for user`

## 8. Acceptance Criteria Checklist
- [ ] Migrations for `products` and `customers` created and run cleanly
- [ ] Models with correct `$fillable`/casts (`is_active` → boolean, `price` → decimal)
- [ ] Seeders produce ≥10 products, ≥5 customers
- [ ] Product Resource: list columns, search, filters (status + stock=0), sorting all functional
- [ ] Product form validation matches rules above; Price column renders as `Rp`
- [ ] Customer Resource: list columns, search, status filter all functional
- [ ] Livewire "Product Stock" component pulls live DB aggregates + Refresh button works
- [ ] Alpine.js show/hide toggle works without AJAX
- [ ] "Deactivate" action enforces stock=0 rule with correct messages
- [ ] Short-answer questions answered in README
- [ ] (Bonus) Category model/migration + Product belongsTo Category + Select field in form

## 9. Time Budget
Test duration: 60–90 minutes. Candidates are not required to finish every section — prioritize code quality and structure over completeness.
