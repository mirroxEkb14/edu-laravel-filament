# edu-laravel-filament

The project replicates a modern backend setup similar to a real production environment based on **Laravel**, **Filament Admin**, **MySQL**, **Redis**, **Postman**, **Nginx**, and **Docker**.

## 🎥 Demo

> A short demonstration of the app in action: [Watch demo on YouTube](https://youtu.be/y6mNwoIX8sw)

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

> 🧰 **Note:**
> - To remove old DB volumes, use ```docker volume rm edu-laravel-filament_dbdata```
> - To remove all the stored volumes, use ```docker compose down -v```

Clone the repository:
```bash
> git clone https://gitlab.com/vance_7187-group/edu-laravel-filament.git
> cd edu-laravel-filament/
```

Launch Docker containers:
```bash
docker compose up -d --build
```

When the containers are up, it's needed to wait for about 4-5 minutes for the initial script to finish setting things up (it can be directly monitored in Docker Desktop).

Install and run Vite server:
```bash
> cd backend/
> npm install
> npm run build
```

## 👤 Authentication Template

In the Google Account settings, under <b>App passwords</b>, it's needed to create an app password — 16-digit Google generated. After this, the <b>.env</b> file should be updated with the "sender" email that will send registration mails to recipients.

## 📩 Contact
[![LinkedIn Badge](https://img.shields.io/badge/-LinkedIn-0077B5?style=flat-square&logo=linkedin&logoColor=white)](https://www.linkedin.com/in/daniyar-amirov-103467227)[![GitHub Badge](https://img.shields.io/badge/-GitHub-181717?style=flat-square&logo=github&logoColor=white)](https://github.com/mirroxEkb14)
