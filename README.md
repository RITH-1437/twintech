# TwinTech

A modern full-stack computer inventory, repair, and asset management platform built with React, TypeScript, and Tailwind CSS.

## Features

- Computer Asset Management
- Hardware Inventory
- Repair & Maintenance
- Asset Assignment
- Role-Based Access Control
- Analytics Dashboard
- Activity Logs
- RESTful API
- Dockerized Development

## Tech Stack

- **Frontend:** React, TypeScript, Tailwind CSS, TanStack Router/Start
- **Backend:** Laravel (PHP 8.3+), PostgreSQL
- **Infra:** Docker, pgAdmin

## Project Structure

```
TwinTech/
├── docker/                  # Docker setup
│   ├── docker-compose.yml
│   ├── .env.example         # copy to .env (ports, DB & pgAdmin credentials)
│   ├── backend/Dockerfile
│   ├── frontend/Dockerfile
│   └── postgres/init/       # *.sql here auto-runs on first DB start
├── TwinTech_Backend/        # Laravel API
└── TwinTech_Frontend/       # React frontend
```

## Development — Docker

### 1. Clone

```sh
git clone https://github.com/RITH-1437/twintech.git
cd twintech
```

### 2. Environment

```sh
# Docker env (ports, DB/pgAdmin credentials) — used by docker-compose.yml
cp docker/.env.example docker/.env

# Laravel env (backend container)
cp TwinTech_Backend/.env.example TwinTech_Backend/.env
# set DB_PASSWORD in TwinTech_Backend/.env to the same value as POSTGRES_PASSWORD in docker/.env
```

### 3. Start all services

```sh
cd docker
docker compose up -d
```

### 4. Services & ports

| Service    | URL                        | Notes                          |
|------------|----------------------------|--------------------------------|
| Backend    | http://localhost:3791      | Laravel (`php artisan serve`)  |
| Frontend   | http://localhost:3000      | Vite dev server                |
| PostgreSQL | localhost:5433             | db `twintech`, user `postgres` |
| pgAdmin    | http://localhost:5050      | admin@twintech.com / admin123  |

### 5. Useful commands

> Run all commands from the `docker/` folder (where `.env` lives), so compose loads the variables automatically.

```sh
cd docker

# stop services
docker compose down

# stop + delete database volume
docker compose down -v

# view logs
docker compose logs -f backend

# run artisan inside backend container
docker compose exec backend php artisan <command>

# generate APP_KEY (first time)
docker compose exec backend php artisan key:generate
```

> Database schema: `TwinTech_Backend/ERD.sql`. Copy it into `docker/postgres/init/` to auto-load on first start, or run it manually via pgAdmin.

# Start run service in docker 
cd docker

docker compose up -d postgres

docker compose up -d backend

# Run migrations
docker exec -it twintech-backend php artisan migrate:status

docker compose up -d pgadmin

docker compose up -d frontend



docker compose ps

NAME                  STATUS
────────────────────────────────
twintech-postgres     Up
twintech-backend      Up
twintech-pgadmin      Up
twintech-frontend     Up

Frontend:
http://localhost:3000

Backend:
http://localhost:3791

Backend API:
http://localhost:3791/api

pgAdmin:
http://localhost:5050


# Login:

Email:
admin@twintech.com

Password:
admin123

# For the PostgreSQL server connection in pgAdmin:
Host: postgres
Port: 5432
Database: twintech
Username: postgres
Password: twintech2brother


PostgreSQL from Windows:
localhost:5433


# Stop everything:
docker compose down

# Stop everything and delete database data:
docker compose down -v