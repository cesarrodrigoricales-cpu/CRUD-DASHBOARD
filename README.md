# 🚀 Sistema CRUD - CodeIgniter 4

Aplicación web desarrollada con **CodeIgniter 4** para la gestión de **clientes y proveedores**, implementando operaciones CRUD.

---

## 🧩 Tecnologías

- ⚙️ PHP
- 🚀 CodeIgniter 4
- 🗄️ MySQL
- 🎨 Bootstrap
- 🔧 Composer
- 🌐 Git & GitHub

---

## ⚡ Instalación


composer create-project codeigniter4/appstarter ci4_app
cd ci4_app
code .
🗄️ Configuración de Base de Datos

Editar el archivo .env:

database.default.hostname = localhost
database.default.database = nombre_bd
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
▶️ Ejecutar el proyecto
php spark serve

Abrir en el navegador:

http://localhost:8080
🔄 Migraciones
php spark make:migration CreateTable
php spark migrate

Revertir:

php spark migrate:rollback
🌱 Seeders
php spark make:seeder ClientesSeeder
php spark db:seed ClientesSeeder
🔧 Git / GitHub
git init
git add .
git commit -m "Primer commit"

git branch -M main
git remote add origin https://github.com/usuario/repositorio.git
git push -u origin main
📥 Clonar proyecto
git clone https://github.com/usuario/repositorio.git
cd repositorio

composer install
php spark serve
📁 Estructura
app/
├── Controllers/
├── Models/
├── Views/
│   └── Modulos/
│       ├── clientes/
│       └── proveedores/
✨ Funcionalidades
✔ Gestión de clientes
✔ Gestión de proveedores
✔ Crear, listar, editar y eliminar registros

## 💡 Notas
<?= $variable ?> → Renderiza datos directamente
<?php ?> → Permite lógica en PHP

👨‍💻 Autor
Cesar Rodrigo
