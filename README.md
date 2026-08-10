# TwinTech

A modern full-stack computer inventory, repair, and asset management platform built with React, TypeScript, Tailwind CSS, Laravel, and PostgreSQL.

TwinTech is designed to manage computer assets, hardware information, assignments, repairs, maintenance, users, roles, activity history, and analytics through a RESTful API and modern web interface.

---

## 📌 Features

- 💻 Computer Asset Management
- 🔧 Hardware Inventory
- 🛠️ Repair & Maintenance Management
- 👤 Asset Assignment
- 🔐 Role-Based Access Control (RBAC)
- 📊 Analytics Dashboard
- 📝 Activity Logs
- 🌐 RESTful API
- 🐘 PostgreSQL Database
- 🗄️ pgAdmin Database Management
- 🐳 Dockerized Development Environment

---

## 🧰 Tech Stack

### Frontend

- React
- TypeScript
- Tailwind CSS
- TanStack Router / Start
- Vite
- Bun

### Backend

- Laravel
- PHP 8.3+
- RESTful API
- PostgreSQL
- Laravel Artisan

### Infrastructure

- Docker
- Docker Compose
- PostgreSQL 17
- pgAdmin 4

---

## 📁 Project Structure

```
TwinTech/
│
├── docker/
│   ├── .env                  # Local Docker secrets/config - DO NOT COMMIT
│   ├── .env.example          # Docker environment template
│   ├── .gitignore
│   ├── docker-compose.yml
│   │
│   ├── backend/
│   │   └── Dockerfile
│   │
│   ├── frontend/
│   │   └── Dockerfile
│   │
│   └── postgres/
│       └── init/
│           └── *.sql
│
├── TwinTech_Backend/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── .env
│   ├── .env.example
│   ├── artisan
│   └── composer.json
│
└── TwinTech_Frontend/
    ├── src/
    ├── public/
    ├── .env
    ├── .env.example
    ├── package.json
    └── vite.config.*
```

---

## 🏗️ Backend Architecture

The Laravel backend follows a layered architecture to keep business logic, database access, HTTP handling, and data transformation separated.

**Request flow:**

```
Request
   │
   ▼
Route
   │
   ▼
Middleware
   │
   ▼
Controller
   │
   ▼
Request DTO
   │
   ▼
Service
   │
   ▼
Repository
   │
   ▼
Model
   │
   ▼
PostgreSQL
```

**Response flow:**

```
PostgreSQL
   │
   ▼
Model
   │
   ▼
Repository
   │
   ▼
Service
   │
   ▼
Response DTO
   │
   ▼
Controller
   │
   ▼
JSON Response
```

The backend uses:

- Controllers
- Services
- Repositories
- DTOs (Request & Response)
- Models
- Middleware
- Enums
- Utilities
- Exceptions
- API versioning

Example API structure:

```
/api/v1/auth
/api/v1/users
/api/v1/assets
/api/v1/hardware
/api/v1/repairs
/api/v1/assignments
```

---

## 🐳 Docker Architecture

The development environment uses Docker Compose.

```
                         Browser
                            │
              ┌─────────────┴─────────────┐
              │                           │
              ▼                           ▼
       localhost:3000              localhost:3791
              │                           │
              ▼                           ▼
      ┌───────────────┐          ┌────────────────┐
      │ React / Vite  │          │ Laravel API    │
      │ Frontend      │─────────▶│ Backend        │
      └───────────────┘          └───────┬────────┘
                                         │
                                         │ postgres:5432
                                         ▼
                                ┌──────────────────┐
                                │ PostgreSQL 17    │
                                │ twintech         │
                                └────────┬─────────┘
                                         │
                                         ▼
                                ┌──────────────────┐
                                │ pgAdmin 4        │
                                └──────────────────┘
```

### Port Mapping

| Service    | Host | Container | Purpose                 |
|------------|------|-----------|-------------------------|
| Frontend   | 3000 | 3000      | React / Vite            |
| Backend    | 3791 | 3791      | Laravel API             |
| PostgreSQL | 5433 | 5432      | Database                |
| pgAdmin    | 5050 | 80        | Database administration |

### Important PostgreSQL Port Rule

PostgreSQL is exposed as `5433:5432`.

Therefore:

- **From Windows / host machine:** `localhost:5433`
- **From another Docker container:** `postgres:5432`

Laravel must use:

```env
DB_HOST=postgres
DB_PORT=5432
```

> ⚠️ Do not use `5433` for Laravel-to-PostgreSQL communication.

---

## 🚀 Getting Started

### 1. Prerequisites

Install:

- Git
- Docker Desktop
- Docker Compose
- Node.js / Bun (if running frontend outside Docker)
- Composer / PHP (if running Laravel outside Docker)

Verify Docker:

```sh
docker --version
docker compose version
```

Make sure Docker Desktop is running.

### 2. Clone the Repository

```sh
git clone https://github.com/RITH-1437/twintech.git
cd twintech
```

### 3. Configure Docker Environment

Go to the Docker directory:

```sh
cd docker
```

Copy the environment template:

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux / macOS:**

```sh
cp .env.example .env
```

Edit `docker/.env`:

```env
POSTGRES_DB=twintech
POSTGRES_USER=postgres
POSTGRES_PASSWORD=change-this-password

PGADMIN_DEFAULT_EMAIL=admin@twintech.com
PGADMIN_DEFAULT_PASSWORD=change-this-password
```

> ⚠️ Never commit `docker/.env` to Git. Commit only `docker/.env.example`.

### 4. Configure Laravel Environment

Laravel uses its own environment file: `TwinTech_Backend/.env`

Create it from the example.

**Windows PowerShell:**

```powershell
Copy-Item ..\TwinTech_Backend\.env.example ..\TwinTech_Backend\.env
```

**Linux / macOS:**

```sh
cp ../TwinTech_Backend/.env.example ../TwinTech_Backend/.env
```

For Docker development, the important database configuration is:

```env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=twintech
DB_USERNAME=postgres
DB_PASSWORD=your-docker-postgres-password
```

The database credentials must match the PostgreSQL credentials configured for Docker.

Laravel application URL:

```env
APP_URL=http://localhost:3791
```

Frontend URL:

```env
FRONTEND_URL=http://localhost:3000
```

### 5. Configure Frontend Environment

The frontend environment file is: `TwinTech_Frontend/.env`

Example:

```env
VITE_API_URL=http://localhost:3791/api
```

> The browser uses `localhost:3791` because the browser is running outside the Docker network.

---

## 🐘 Start PostgreSQL

From the `docker/` directory, run:

```sh
docker compose up -d postgres
```

Check:

```sh
docker compose ps
```

PostgreSQL should be running and eventually become healthy.

You can verify the database container:

```sh
docker inspect twintech-postgres --format "{{.State.Health.Status}}"
```

Expected output:

```
healthy
```

---

## 🔵 Start Laravel Backend

Start the backend:

```sh
docker compose up -d backend
```

Check logs:

```sh
docker compose logs -f backend
```

Expected Laravel server:

```
Server running on [http://0.0.0.0:3791]
```

Open: http://localhost:3791

---

## 🗄️ Database Migration

Check migration status:

```sh
docker compose exec backend php artisan migrate:status
```

Run migrations:

```sh
docker compose exec backend php artisan migrate
```

Generate Laravel application key if this is the first setup:

```sh
docker compose exec backend php artisan key:generate
```

If you change environment configuration, clear Laravel's cached configuration:

```sh
docker compose exec backend php artisan config:clear
```

You can also run:

```sh
docker compose exec backend php artisan cache:clear
```

---

## 🗃️ PostgreSQL Initialization SQL

SQL files placed in `docker/postgres/init/` are executed automatically by the official PostgreSQL image only when the database is initialized for the first time.

Example:

```
docker/
└── postgres/
    └── init/
        └── 001_schema.sql
```

If PostgreSQL has already been initialized, adding a new SQL file to this directory will not automatically execute it.

To completely reinitialize the database:

```sh
docker compose down -v
docker compose up -d postgres
```

> ⚠️ `docker compose down -v` deletes the PostgreSQL Docker volume and therefore deletes the database data.

For normal Laravel development, prefer Laravel migrations:

```sh
docker compose exec backend php artisan migrate
```

---

## 🖥️ Start pgAdmin

Start pgAdmin:

```sh
docker compose up -d pgadmin
```

Open: http://localhost:5050

### pgAdmin Login

| Field    | Value              |
|----------|--------------------|
| Email    | admin@twintech.com |
| Password | admin123           |

These values come from `docker/.env`.

---

## 🔌 Connect pgAdmin to PostgreSQL

After logging into pgAdmin, create a new server.

**General:**

- Name: `TwinTech PostgreSQL`

**Connection:**

| Field    | Value                                  |
|----------|----------------------------------------|
| Host     | `postgres`                             |
| Port     | `5432`                                 |
| Database | `twintech`                             |
| Username | `postgres`                             |
| Password | `<POSTGRES_PASSWORD from docker/.env>` |

> **Important:** Do not use `localhost:5433` from inside pgAdmin.
> pgAdmin is itself running inside Docker, so it connects through the Docker network using `postgres:5432`.

---

## 🟢 Start Frontend

Start the React frontend:

```sh
docker compose up -d frontend
```

Check:

```sh
docker compose ps
```

Open: http://localhost:3000

---

## ⚙️ Common Docker Commands

> Run all commands from the `docker/` folder.

| Action                     | Command                          |
|----------------------------|----------------------------------|
| Start all services         | `docker compose up -d`           |
| Start PostgreSQL only      | `docker compose up -d postgres`  |
| Start backend only         | `docker compose up -d backend`   |
| Start frontend only        | `docker compose up -d frontend`  |
| Start pgAdmin only         | `docker compose up -d pgadmin`   |
| Stop all services          | `docker compose stop`            |
| Stop and remove containers | `docker compose down`            |
| Stop + delete DB volumes   | `docker compose down -v`         |
| Restart backend            | `docker compose restart backend` |
| Restart frontend           | `docker compose restart frontend`|
| View backend logs          | `docker compose logs -f backend` |
| View frontend logs         | `docker compose logs -f frontend`|
| View PostgreSQL logs       | `docker compose logs -f postgres`|
| View all logs              | `docker compose logs -f`         |
| Verify services            | `docker compose ps`              |

> ⚠️ `docker compose down -v` deletes the PostgreSQL volume and all database data stored in it.

---

## 🧑‍💻 Laravel Artisan Commands

Run Artisan commands inside the backend container:

```sh
docker compose exec backend php artisan <command>
```

Examples:

```sh
docker compose exec backend php artisan --version
docker compose exec backend php artisan route:list
docker compose exec backend php artisan migrate
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan migrate:fresh
docker compose exec backend php artisan db:seed
docker compose exec backend php artisan config:clear
docker compose exec backend php artisan cache:clear
```

---

## 🔨 Rebuild Docker Images

After changing a Dockerfile:

```sh
docker compose up -d --build
```

Rebuild only the backend:

```sh
docker compose up -d --build backend
```

Rebuild only the frontend:

```sh
docker compose up -d --build frontend
```

---

## 🧹 Docker Cleanup

```sh
# List containers
docker ps -a

# List images
docker images

# List volumes
docker volume ls

# List networks
docker network ls
```

> Avoid deleting PostgreSQL volumes unless you intentionally want to reset the database.

---

## 🗄️ Database Development Workflow

The recommended database development order is:

```
ERD
 ↓
PostgreSQL Database Design
 ↓
Laravel Migrations
 ↓
Models & Relationships
 ↓
Repositories
 ↓
DTOs
 ↓
Services
 ↓
Controllers
 ↓
API Routes
 ↓
Tests
```

This architecture keeps the backend modular and easier to maintain.

---

## 🔐 Environment & Security

Never commit real secrets.

**Files that should remain local:**

- `docker/.env`
- `TwinTech_Backend/.env`
- `TwinTech_Frontend/.env`

**Files that can be committed:**

- `docker/.env.example`
- `TwinTech_Backend/.env.example`
- `TwinTech_Frontend/.env.example`

Example `.gitignore` entries:

```gitignore
.env
.env.*
!.env.example
```

If a secret is accidentally pushed to a public repository:

1. Immediately rotate/change the secret.
2. Remove the secret from the repository.
3. If necessary, remove it from Git history.
4. Update all affected services.

---

## 🐛 Troubleshooting

### Backend cannot connect to PostgreSQL

Check:

```env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=twintech
DB_USERNAME=postgres
DB_PASSWORD=your-password
```

Then:

```sh
docker compose ps
```

Make sure PostgreSQL is healthy:

```sh
docker inspect twintech-postgres --format "{{.State.Health.Status}}"
```

Then clear Laravel configuration:

```sh
docker compose exec backend php artisan config:clear
```

### PostgreSQL port 5433 is already in use

Check which process is using port 5433.

Alternatively change:

```yaml
ports:
  - "5434:5432"
```

Then host applications use `localhost:5434`, but Laravel still uses:

```env
DB_HOST=postgres
DB_PORT=5432
```

---

## 👨‍💻 Development Team

**TwinTech**

A full-stack platform for computer asset, inventory, repair, maintenance, assignment, and analytics management.

---

## 📄 License

This project is intended for development and internal use unless a separate license is provided.
