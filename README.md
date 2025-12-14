# Payroll Report (Symfony + DDD/CQRS)

This application generates a payroll report for company **XYZ** based on employees, departments and their bonus policies.

It is implemented in **Symfony** with a modular structure, applying light **DDD**, **CQRS for read**, and rich **Value Objects** (Money, Percentage(BPS), YearsWorked, Uuid).

## Features

- **CLI** payroll report: `php bin/console app:payroll:report`
- **HTTP JSON** payroll report: `GET /api/v1/payroll`
- Filtering:
  - by `department`
  - by name prefix (`name`)
  - by surname prefix (`surname`)
- Sorting by any single column:
  - `name`, `surname`, `department`, `base`, `bonus`, `bonus_type`, `total`
  - `asc` / `desc`

---

## Requirements

- PHP >= 8.1
- Composer
- SQLite + `pdo_sqlite` extension enabled
- Symfony CLI

---

## Installation

### 1) Install dependencies

```bash
composer install
```

### 2) Configure database

In `.env`:

```env
DATABASE_URL="sqlite:///%kernel.project_dir%/var/app.db"
```

### 3) Run migrations

```bash
php bin/console doctrine:migrations:migrate
```

---

## Data format

### Money

- Monetary values are stored in **minor units** (integer).
  - 100.00 PLN → `10000`
  - 1100.00 PLN → `110000`

### Percentage

- Percentage is stored in **basis points** (integer) in column `percentage_per_year_bps`.
  - 10% → `1000` bps
  - 2.5% → `250` bps

---

### Departments

```bash
php bin/console doctrine:query:sql "
INSERT INTO departments (id, name, bonus_type, fixed_amount_per_year, percentage_per_year_bps, years_limit, currency) VALUES
  ('550e8400-e29b-41d4-a716-446655440000', 'HR', 'fixed', 10000, NULL, 10, 'PLN'),
  ('6fa459ea-ee8a-3ca4-894e-db77e160355e', 'Customer Service', 'percentage', NULL, 1000, NULL, 'PLN')
"
```

### Employees

Adam (HR, ~15 years, 1000 PLN):

```bash
php bin/console doctrine:query:sql "
INSERT INTO employees (id, department_id, first_name, last_name, hire_date, base_salary_amount, base_salary_currency)
VALUES (
  '9b2e0e70-7f76-4c9f-bf9e-647dc6ae1b11',
  '550e8400-e29b-41d4-a716-446655440000',
  'Adam',
  'Kowalski',
  '2010-01-01',
  100000,
  'PLN'
)
"
```

Ania (Customer Service, ~5 years, 1100 PLN):

```bash
php bin/console doctrine:query:sql "
INSERT INTO employees (id, department_id, first_name, last_name, hire_date, base_salary_amount, base_salary_currency)
VALUES (
  '8f14e45f-ceea-47a2-bb0a-322a4a8a2eb1',
  '6fa459ea-ee8a-3ca4-894e-db77e160355e',
  'Ania',
  'Nowak',
  '2020-12-01',
  110000,
  'PLN'
)
"
```

---

## Usage

### 1) CLI – Payroll report

Run:

```bash
php bin/console app:payroll:report
```

Example output:

```text
+------+----------+------------------+---------+---------+------------+---------+
| Name | Surname  | Department       | Base    | Bonus   | Bonus type | Total   |
+------+----------+------------------+---------+---------+------------+---------+
| Adam | Kowalski | HR               | 1000.00 | 1000.00 | fixed      | 2000.00 |
| Ania | Nowak    | Customer Service | 1100.00 | 671.56  | percentage | 1771.56 |
+------+----------+------------------+---------+---------+------------+---------+
```

#### Filtering & sorting

Sort by total descending:

```bash
php bin/console app:payroll:report --sort-by=total --sort-dir=desc
```

Filter by department:

```bash
php bin/console app:payroll:report --department="HR"
```

Filter by name/surname prefix:

```bash
php bin/console app:payroll:report --name="Ania"
php bin/console app:payroll:report --surname="Kowalski"
```

Available `--sort-by` values:

- `name`
- `surname`
- `department`
- `base`
- `bonus`
- `bonus_type`
- `total`

Available `--sort-dir` values:

- `asc`
- `desc`

---

### 2) HTTP – Payroll report (JSON)

Start server:

```bash
symfony server:start
# or
php -S 127.0.0.1:8000 -t public
```

Endpoint:

```http
GET /api/v1/payroll
```

Example:

```http
GET /api/v1/payroll?department=HR&sort_by=total&sort_dir=desc
```

Query parameters:

- `department` – department name
- `name` – first name prefix
- `surname` – last name prefix
- `sort_by` – one of: `name`, `surname`, `department`, `base`, `bonus`, `bonus_type`, `total`
- `sort_dir` – `asc` or `desc`

Example response:

```json
[
  {
    "name": "Adam",
    "surname": "Kowalski",
    "department": "HR",
    "base": "1000.00",
    "bonus": "1000.00",
    "bonus_type": "fixed",
    "total": "2000.00",
    "currency": "PLN"
  }
]
```

---

## Architecture

Modules:

- `src/Modules/HR` – Employees, Departments, Bonus policies
- `src/Modules/Payroll` – Payroll report generation (read-only)
- `src/Shared` – shared Value Objects (Money, Percentage, Uuid, YearsWorked)

Patterns:

- Light **DDD** (Domain/Application/Infrastructure)
- Read use case implemented with **CQRS-like Query + Handler**
- **Strategy** for bonus policies
- Factories to map Doctrine records to domain objects

---

## Code style & tests

### Code style (ECS)

```bash
vendor/bin/ecs check src tests
vendor/bin/ecs check src tests --fix
```

### Tests (PHPUnit)

```bash
php bin/phpunit
```
