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

If everything is correct, the default Laravel welcome page will be at http://localhost:8080.

In Docker Desktop, in the Containers section, the **edu-laravel-filament** project will be with four containers.

### 4. Accessing the DB via console

Even though the db container doesn’t expose ports to the host machine, it's still possible to access MySQL directly inside Docker’s internal network:

```bash
docker compose exec db mysql -uapp -papp -h 127.0.0.1
# password: app
```

> 🧩 **Note**: The db service doesn't expose a port in docker-compose.yml, because Laravel and other containers communicate internally over the Docker network. This improves security and avoids port conflicts on Windows.

### 5. Creating Admin User

> **Filament** is installed automatically along with the entrypoint script, thus http://localhost:8080/admin is already working.

```bash
docker compose exec app bash
php artisan make:filament-user
# Name: Admin
# Email: admin@example.com
# Password: app
```

### 6. Creating Post Resource

```bash
docker compose exec app bash
php artisan make:model Post -m
```

Add the following fields to the migration ```./backend/database/migraiotns/..._create_posts_table.php```:

```bash
$table->string('title');
$table->text('content')->nullable();
$table->boolean('is_published')->default(false);
```

Apply migration and create the resource for Filament:

```bash
php artisan migrate
php artisan make:filament-resource Post
```

New files were added to ```./backend/app/Filament/Resources/PostResource.php```. There, it's possible to modify fields, filters and tables. In the admin panel (```/admin```), a new Posts section with CRUD interface was created.

### 7. GitLab Repository Setup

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

## 🧱 Useful Commands

Start containers:
```bash
docker compose up -d
```
Rebuild containers:
```bash
docker compose up -d --build
```
Stop containers:
```bash
docker compose down
```
Stop & remove volumes:
```bash
docker compose down -v
```

## 📩 Contact
[![LinkedIn Badge](https://img.shields.io/badge/-LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/daniyar-amirov-103467227)[![GitHub Badge](https://img.shields.io/badge/-GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/mirroxEkb14)
