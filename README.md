# edu-laravel-filament

The project replicates a modern backend setup similar to a real production environment based on **Laravel**, **Filament Admin**, **MySQL**, **Redis**, **Postman**, **Nginx**, and **Docker**.

## 🛠️ Frameworks & Tools
[![Git Bash Badge](https://img.shields.io/badge/-Git%20Bash-F05032?style=flat-square&logo=git&logoColor=white)](https://git-scm.com/)[![GitHub Badge](https://img.shields.io/badge/-GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/)[![PHP Badge](https://img.shields.io/badge/-PHP-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)[![Laravel Badge](https://img.shields.io/badge/-Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com/)[![Filament Badge](https://img.shields.io/badge/-Filament-1A1A1A?style=flat-square&logo=laravel&logoColor=FF2D20)](https://filamentphp.com/)[![Nginx Badge](https://img.shields.io/badge/-Nginx-009639?style=flat-square&logo=nginx&logoColor=white)](https://nginx.org/)[![MySQL Badge](https://img.shields.io/badge/-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Redis Badge](https://img.shields.io/badge/-Redis-DC382D?style=flat-square&logo=redis&logoColor=white)](https://redis.io/)[![Postman Badge](https://img.shields.io/badge/-Postman-FF6C37?style=flat-square&logo=postman&logoColor=white)](https://www.postman.com/)[![Docker Badge](https://img.shields.io/badge/-Docker-2496ED?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/)[![REST API Badge](https://img.shields.io/badge/-RESTful%20API-02569B?style=flat-square&logo=fastapi&logoColor=white)](https://restfulapi.net/)[![VS Code Badge](https://img.shields.io/badge/-VS%20Code-007ACC?style=flat-square&logo=visualstudiocode&logoColor=white)](https://code.visualstudio.com/)[![Docker Desktop Badge](https://img.shields.io/badge/-Docker%20Desktop-2496ED?style=flat-square&logo=docker&logoColor=white)](https://www.docker.com/products/docker-desktop/)[![Windows Badge](https://img.shields.io/badge/-Windows-0078D6?style=flat-square&logo=windows&logoColor=white)](https://www.microsoft.com/windows)

## 📁 Project Structure

```
edu-laravel-filament/
│
├── backend/
│ └── ...
├── docker/
│ ├── nginx/
│ │ └── default.conf
│ └── php/
│ ├── custom.ini
│ └── entrypoint.sh
│
├── docker-compose.yml
├── Dockerfile
└── README.md
```

## 🚀 Project Startup

### 1. Seeders

Clone the repository:
```bash
git clone https://gitlab.com/vance_7187-group/edu-laravel-filament.git
cd edu-laravel-filament
```

Give the necessary priviliges for <b>entrypoint</b>:
```bash
chmod +x docker/php/entrypoint.sh
```

Create <b>.env</b> in <b>backend</b> and copy-paste the contents of <b>.env.example</b>. To prevent ```env: 'bash\r': No such file or directory```, go to ```entrypoint.sh``` opened in VS Code and in the bottom right corner select <b>CRLF</b> that's needed to be changed to <b>LS</b>.

Launch Docker:
```bash
docker compose up -d --build
```

When the containers are up, it's needed to wait for about 4-5 minutes for the initial script to finish setting things up (it can be directly monitored in Docker Desktop).

Launch the seeders:
```bash
docker compose exec app php artisan db:seed
```

Raise Breeze frontend:
```bash
cd backend
npm install
npm run dev
```

### 2. Initial Creation

> 🧰 **Prerequirements:**
> - [Docker Desktop](https://www.docker.com/products/docker-desktop/) installed and running  
> - [Git Bash](https://git-scm.com/install/windows) or WSL2 terminal  

### 1. Cloning the repository

```bash
git clone https://gitlab.com/vance_7187-group/edu-laravel-filament.git
```

### 2. Making sure the entrypoint script is executable

```bash
chmod +x docker/php/entrypoint.sh
```

#### 2.1. Manual Laravel setup

Without the initial script it's needed to run Laravel setup commands:
```bash
docker compose exec app bash
composer install || composer create-project laravel/laravel .
php artisan key:generate
php artisan migrate
exit
```

### 3. Building and starting the containers

Open Docker Desktop, then run:

```bash
docker compose up -d --build
```

This starts:
- **edu_app** — PHP-FPM with Laravel
- **edu_web** — Nginx on port 8080
- **edu_db** — MySQL (internal port 3306, not exposed)
- **edu_redis** — Redis on port 6379

If everything is correct, the default Laravel welcome page will be at `http://localhost:8080`.

In Docker Desktop, in the Containers section, the **edu-laravel-filament** project will be with four containers.

### 4. Accessing the DB via console

Even though the db container doesn’t expose ports to the host machine, it's still possible to access MySQL directly inside Docker’s internal network:
```bash
docker compose exec db mysql -uapp -papp -h 127.0.0.1
# password: app
```

> 🧩 **Note**: The db service doesn't expose a port in docker-compose.yml, because Laravel and other containers communicate internally over the Docker network. This improves security and avoids port conflicts on Windows.

### 5. Creating Admin User

> **Filament** is installed automatically along with the entrypoint script, thus `http://localhost:8080/admin` is already working.

```bash
docker compose exec app bash
php artisan make:filament-user
# Name: Admin
# Email: admin@example.com
# Password: app
```

### 6. GitLab Repository Setup

GitLab requires a public SSH key to pull/push repositories. It's needed to generate a key:

```bash
ssh-keygen -t ed25519 -C "your_email@example.com"
# Enter to accept default path
eval "$(ssh-agent -s)"
ssh-add ~/.ssh/id_ed25519
```

Copy the public key and add to GitLab → Settings → SSH Keys:
```bash
clip < ~/.ssh/id_ed25519.pub
```

It's possible to test the connection:
```bash
ssh -T git@gitlab.com
```

## ☁️ Resoruce Creation

Enter laravel-filament container:
```bash
docker compose exec app bash
php artisan make:model Article -m
```

Add the following fields to the migration ```./backend/database/migrations/..._create_articles_table.php``` <b>(see the current file's contents)</b>.

Add additional fields to ```app/Models/Article.php``` <b>(see the corresponding file)</b>.

Apply migration and create the resource for Filament:
```bash
php artisan migrate
```

Create CRUD for Article resource:
```bash
php artisan make:filament-resource Article --generate
```

Rewrite ```form``` and ```create``` functions in ```app/Filament/Resources/ArticleResource.php``` <b>(see the corresponding file)</b>.

## 👤 Authentication Template

### 1. Log Verification

Install Laravel Breeze:
```bash
docker compose exec app bash
composer require laravel/breeze --dev
php artisan breeze:install blade
exit
```

Configure the frontend part (Blade template + Tailwind):
```bash
cd backend/
npm install
npm run dev
```

Set the User as "requires verification" by adding ```implements MustVerifyEmail``` in ```User.php```.

Edit ```backend/.env``` <b>(see the code in the file starting with "MAIL_" and "QUEUE_")</b>.

After this, on ```http://localhost:8080``` the "Log in" and "Register" buttons appear. If the admin's already logged in, it'll be "Dashboard" (where the admin can log out).

Confirmation link is sent to ```laravel.log```:
```bash
docker compose exec app tail -n 100 storage/logs/laravel.log
```

The output is HTML-like script containing several links. It's needed to replace ```&amp;``` with ```&``` and follow it:
```bash
http://localhost:8080/verify-email/1/c530c3f4079a09f7804259002307b5e50c656d52?expires=1763566766&amp;signature=d38f4957...
```

After following the modified link, the admin's redirected to ```http://localhost:8080/dashboard``` with a message about successful verification. It's possible to check the ```email_verified_at``` status in the DB:
```bash
docker compose exec db mysql -uapp -papp -h 127.0.0.1
# app
mysql> USE edu_filament;
mysql> SELECT id, name, email, email_verified_at FROM users;
```

### 2. Gmail Verification

In the Google Account settings, under <b>App passwords</b>, it's needed to create an app password — 16-digit Google generated. After this, the <b>.env</b> file must be updated.

## 🧱 Useful Commands

Start, Rebuild, Stop containers, Stop & remove volumes:
```bash
docker compose up -d
docker compose up -d --build
docker compose down
docker compose down -v
```

## 📩 Contact
[![LinkedIn Badge](https://img.shields.io/badge/-LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/daniyar-amirov-103467227)[![GitHub Badge](https://img.shields.io/badge/-GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/mirroxEkb14)
