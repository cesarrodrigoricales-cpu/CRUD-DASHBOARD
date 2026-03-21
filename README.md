# ==============================
# 🚀 CODEIGNITER 4 - CRUD APP
# ==============================

# ---------- REQUISITOS ----------
# PHP + extensiones:
# intl | gmp | zip

# ---------- CREAR PROYECTO ----------
composer create-project codeigniter4/appstarter ci4_app
cd ci4_app
code .

# ---------- CONFIGURAR BD ----------
# Editar archivo .env:
# database.default.hostname = localhost
# database.default.database = nombre_bd
# database.default.username = root
# database.default.password =
# database.default.DBDriver = MySQLi

# ---------- EJECUTAR ----------
php spark serve
# URL: http://localhost:8080

# ---------- MIGRACIONES ----------
php spark make:migration CreateClientes
php spark migrate

# rollback (opcional)
php spark migrate:rollback

# ---------- SEEDERS ----------
php spark make:seeder ClientesSeeder
php spark db:seed ClientesSeeder

# ---------- GIT ----------
git init
git add .
git commit -m "init project"

git branch -M main
git remote add origin https://github.com/usuario/repo.git
git push -u origin main

# ---------- CLONAR ----------
git clone https://github.com/usuario/repo.git
cd repo
composer install
php spark serve

# ---------- ESTRUCTURA ----------
# app/
# ├── Controllers/
# ├── Models/
# ├── Views/

# ---------- NOTAS ----------
# <?= $var ?>  -> imprime datos
# <?php ?>     -> lógica PHP

# ==============================
# ✅ FIN
# ==============================
