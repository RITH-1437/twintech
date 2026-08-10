TwinTech

A modern full-stack computer inventory, repair, and asset managementplatform built with React, TypeScript, Tailwind CSS, Laravel, andPostgreSQL.

TwinTech is designed to manage computer assets, hardware information,assignments, repairs, maintenance, users, roles, activity history, andanalytics through a RESTful API and modern web interface.

📌 Features

💻 Computer Asset Management

🔧 Hardware Inventory

🛠️ Repair & Maintenance Management

👤 Asset Assignment

🔐 Role-Based Access Control (RBAC)

📊 Analytics Dashboard

📝 Activity Logs

🌐 RESTful API

🐘 PostgreSQL Database

🗄️ pgAdmin Database Management

🐳 Dockerized Development Environment

🧰 Tech Stack

Frontend

React

TypeScript

Tailwind CSS

TanStack Router / Start

Vite

Bun

Backend

Laravel

PHP 8.3+

RESTful API

PostgreSQL

Laravel Artisan

Infrastructure

Docker

Docker Compose

PostgreSQL 17

pgAdmin 4

📁 Project Structure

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

🏗️ Backend Architecture

The Laravel backend follows a layered architecture to keep businesslogic, database access, HTTP handling, and data transformationseparated.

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

Response flow:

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

The backend is intended to use:

Controllers

Services

Repositories

Repository Contracts

Request DTOs

Response DTOs

Models

Middleware

Enums

Utilities

Exceptions

API versioning

Example API structure:

/api/v1/auth
/api/v1/users
/api/v1/assets
/api/v1/hardware
/api/v1/repairs
/api/v1/assignments

🐳 Docker Architecture

The development environment uses Docker Compose.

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

Port Mapping

Service          Host   Container Purpose

Frontend       3000      3000 React/ViteBackend        3791      3791 Laravel APIPostgreSQL     5433      5432 DatabasepgAdmin        5050        80 Database administration

Important PostgreSQL Port Rule

PostgreSQL is exposed as:

5433:5432

Therefore:

From Windows / host machine:

localhost:5433

From another Docker container:

postgres:5432

Laravel must use:

DB_HOST=postgres
DB_PORT=5432

Do not use 5433 for Laravel-to-PostgreSQL communication.

🚀 Getting Started

1. Prerequisites

Install:

Git

Docker Desktop

Docker Compose

Node.js / Bun if running frontend outside Docker

Composer / PHP if running Laravel outside Docker

Verify Docker:

docker --version
docker compose version

Make sure Docker Desktop is running.

2. Clone the Repository

git clone https://github.com/RITH-1437/twintech.git
cd twintech

If Docker configuration is maintained as a separate repository, clonethat repository according to the repository URL.

3. Configure Docker Environment

Go to the Docker directory:

cd docker

Copy the environment template:

Windows PowerShell

Copy-Item .env.example .env

Linux / macOS

cp .env.example .env

Edit:

docker/.env

Example:

POSTGRES_DB=twintech
POSTGRES_USER=postgres
POSTGRES_PASSWORD=change-this-password

PGADMIN_DEFAULT_EMAIL=admin@twintech.com
PGADMIN_DEFAULT_PASSWORD=change-this-password

Never commit docker/.env to Git. Commit only docker/.env.example.

4. Configure Laravel Environment

Laravel uses its own environment file:

TwinTech_Backend/.env

Create it from the example.

Windows PowerShell

Copy-Item ..\TwinTech_Backend\.env.example ..\TwinTech_Backend\.env

Linux / macOS

cp ../TwinTech_Backend/.env.example ../TwinTech_Backend/.env

For Docker development, the important database configuration is:

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=twintech
DB_USERNAME=postgres
DB_PASSWORD=your-docker-postgres-password

The database credentials must match the PostgreSQL credentialsconfigured for Docker.

Laravel application URL:

APP_URL=http://localhost:3791

Frontend URL:

FRONTEND_URL=http://localhost:3000

5. Configure Frontend Environment

The frontend environment file is:

TwinTech_Frontend/.env

Example:

VITE_API_URL=http://localhost:3791/api

The browser uses localhost:3791 because the browser is running outsidethe Docker network.

🐘 Start PostgreSQL

From:

docker/

run:

docker compose up -d postgres

Check:

docker compose ps

PostgreSQL should be running and eventually become healthy.

You can verify the database container:

docker inspect twintech-postgres --format "{{.State.Health.Status}}"

Expected:

healthy

🔵 Start Laravel Backend

Start the backend:

docker compose up -d backend

Check logs:

docker compose logs -f backend

Expected Laravel server:

Server running on [http://0.0.0.0:3791]

Open:

http://localhost:3791

🗄️ Database Migration

Check migration status:

docker compose exec backend php artisan migrate:status

Run migrations:

docker compose exec backend php artisan migrate

Generate Laravel application key if this is the first setup:

docker compose exec backend php artisan key:generate

If you change environment configuration, clear Laravel's cachedconfiguration:

docker compose exec backend php artisan config:clear

You can also run:

docker compose exec backend php artisan cache:clear

🗃️ PostgreSQL Initialization SQL

SQL files placed in:

docker/postgres/init/

are executed automatically by the official PostgreSQL image only whenthe database is initialized for the first time.

Example:

docker/
└── postgres/
    └── init/
        └── 001_schema.sql

If PostgreSQL has already been initialized, adding a new SQL file tothis directory will not automatically execute it.

To completely reinitialize the database:

docker compose down -v
docker compose up -d postgres

⚠️ docker compose down -v deletes the PostgreSQL Docker volume andtherefore deletes the database data.

For normal Laravel development, prefer Laravel migrations:

docker compose exec backend php artisan migrate

🖥️ Start pgAdmin

Start pgAdmin:

docker compose up -d pgadmin

Open:

http://localhost:5050

pgAdmin Login

Email:    admin@twintech.com
Password: admin123

These values come from docker/.env.

🔌 Connect pgAdmin to PostgreSQL

After logging into pgAdmin, create a new server.

General

Name: TwinTech PostgreSQL

Connection

Host:       postgres
Port:       5432
Database:   twintech
Username:   postgres
Password:   <POSTGRES_PASSWORD from docker/.env>

Important

Do not use:

localhost:5433

from inside pgAdmin.

pgAdmin is itself running inside Docker, so it connects through theDocker network using:

postgres:5432

🟢 Start Frontend

Start the React frontend:

docker compose up -d frontend

Check:

docker compose ps

Open:

http://localhost:3000

The frontend API URL should be:

VITE_API_URL=http://localhost:3791/api

▶️ Start Everything

After the initial setup has been verified, you can start the completestack with one command:

cd docker
docker compose up -d

Check all services:

docker compose ps

Expected:

NAME                  STATUS
twintech-backend      Up
twintech-frontend     Up
twintech-postgres     Up (healthy)
twintech-pgadmin      Up

🌐 Service URLs

Service       URL

Frontend      http://localhost:3000Backend       http://localhost:3791Backend API   http://localhost:3791/apipgAdmin       http://localhost:5050PostgreSQL    localhost:5433 from host

🔑 Development Credentials

pgAdmin

Email:    admin@twintech.com
Password: admin123

PostgreSQL

Database: twintech
Username: postgres
Password: <value configured in docker/.env>
Host:     localhost
Port:     5433

For pgAdmin-to-PostgreSQL connections, use postgres:5432 instead oflocalhost:5433.

Do not store production credentials in this README. Keep real secretsin .env files that are excluded from Git.

🛠️ Useful Docker Commands

All Compose commands below should be run from:

docker/

Show running services

docker compose ps

Start all services

docker compose up -d

Start PostgreSQL only

docker compose up -d postgres

Start backend only

docker compose up -d backend

Start frontend only

docker compose up -d frontend

Start pgAdmin only

docker compose up -d pgadmin

Stop all services

docker compose stop

This stops containers but keeps them and keeps database volumes.

Stop and remove containers

docker compose down

This removes containers and the Compose network but keeps named volumes.

Stop and delete database volumes

docker compose down -v

⚠️ This deletes the PostgreSQL volume and all database data stored init.

Restart backend

docker compose restart backend

Restart frontend

docker compose restart frontend

View backend logs

docker compose logs -f backend

View frontend logs

docker compose logs -f frontend

View PostgreSQL logs

docker compose logs -f postgres

View all logs

docker compose logs -f

🧑‍💻 Laravel Artisan Commands

Run Artisan commands inside the backend container:

docker compose exec backend php artisan <command>

Examples:

docker compose exec backend php artisan --version

docker compose exec backend php artisan route:list

docker compose exec backend php artisan migrate

docker compose exec backend php artisan migrate:status

docker compose exec backend php artisan migrate:fresh

docker compose exec backend php artisan db:seed

docker compose exec backend php artisan config:clear

docker compose exec backend php artisan cache:clear

🔨 Rebuild Docker Images

After changing a Dockerfile:

docker compose up -d --build

Rebuild only the backend:

docker compose up -d --build backend

Rebuild only the frontend:

docker compose up -d --build frontend

🧹 Docker Cleanup

List containers:

docker ps -a

List images:

docker images

List volumes:

docker volume ls

List networks:

docker network ls

Avoid deleting PostgreSQL volumes unless you intentionally want toreset the database.

🗄️ Database Development Workflow

The recommended database development order is:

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
Middleware
 ↓
Routes
 ↓
API Testing
 ↓
Frontend Integration

The database schema should be designed before implementing the completeAPI.

Current ERD/schema reference:

TwinTech_Backend/ERD.sql

🧪 API Development Workflow

Recommended request flow:

HTTP Request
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

Response:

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

This architecture keeps the backend modular and easier to maintain.

🔐 Environment & Security

Never commit real secrets.

Files that should remain local:

docker/.env
TwinTech_Backend/.env
TwinTech_Frontend/.env

Files that can be committed:

docker/.env.example
TwinTech_Backend/.env.example
TwinTech_Frontend/.env.example

Example .gitignore entries:

.env
.env.*
!.env.example

If a secret is accidentally pushed to a public repository:

Immediately rotate/change the secret.

Remove the secret from the repository.

If necessary, remove it from Git history.

Update all affected services.

🐛 Troubleshooting

Backend cannot connect to PostgreSQL

Check:

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=twintech
DB_USERNAME=postgres
DB_PASSWORD=your-password

Then:

docker compose ps

Make sure PostgreSQL is healthy:

docker inspect twintech-postgres --format "{{.State.Health.Status}}"

Then clear Laravel configuration:

docker compose exec backend php artisan config:clear

PostgreSQL port 5433 is already in use

Check which process is using port 5433.

Alternatively change:

ports:
  - "5434:5432"

Then host applications use:

localhost:5434

but Laravel still uses:

DB_HOST=postgres
DB_PORT=5432

Backend port 3791 is already in use

Change the host/container mapping and Laravel server port consistently,for example:

ports:
  - "3792:3791"

If Laravel remains listening on container port 3791, the host URLbecomes:

http://localhost:3792

Frontend cannot reach the API

Check:

VITE_API_URL=http://localhost:3791/api

Because the frontend code runs in the user's browser, it should uselocalhost:3791, not the Docker service name backend.

Changes to postgres/init/*.sql are not executed

PostgreSQL initialization scripts run only when the database datadirectory is empty.

If you intentionally want to recreate the database:

docker compose down -v
docker compose up -d postgres

For normal application schema changes, use Laravel migrations instead.

📌 Development Checklist

Before starting development:

Docker Desktop is running

docker/.env exists

TwinTech_Backend/.env exists

TwinTech_Frontend/.env exists

PostgreSQL is healthy

Laravel can connect to PostgreSQL

Laravel migrations are ready

pgAdmin can connect to PostgreSQL

Frontend can reach the Laravel API

Start the stack:

cd docker
docker compose up -d

Verify:

docker compose ps

👨‍💻 Development Team

TwinTech

A full-stack platform for computer asset, inventory, repair,maintenance, assignment, and analytics management.

📄 License

This project is intended for development and internal use unless aseparate license is provided.