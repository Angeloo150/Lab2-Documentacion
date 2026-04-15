# Laboratorio #2 – Implementación de Login en Laravel (MVC)

##  Introducción

Este laboratorio consiste en la implementación de un sistema de autenticación (registro, login y logout) utilizando el framework Laravel, aplicando el patrón de arquitectura Modelo-Vista-Controlador (MVC).

Laravel organiza el desarrollo en:

- Modelos (Models): manejan la interacción con la base de datos.
- Vistas (Views): interfaz gráfica que ve el usuario.
- Controladores (Controllers): contienen la lógica del sistema.
- Rutas (Routes): definen el acceso a las funcionalidades.

El objetivo del laboratorio fue comprender la estructura MVC e implementar un sistema de login funcional con Laravel.

---

##  Requisitos Previos

- PHP 8 o superior  
- Composer actualizado  
- Laravel Installer o Composer Create-Project  
- Servidor local (WAMP / XAMPP / Laragon)  
- MySQL o MariaDB  
- Visual Studio Code  
- Node.js y NPM  

---

##  Instalación del Proyecto

composer create-project laravel/laravel lablaravellog3
cd lablaravellog3 
php artisan serve  

---

##  Autenticación (Login)

composer require laravel/breeze --dev  
php artisan breeze:install  
npm install  
npm run dev  
php artisan migrate  

---

##  Limpieza de Cache y Comandos Artisan

php artisan config:clear  
php artisan cache:clear  
php artisan route:clear  
php artisan view:clear  
php artisan optimize:clear  

---

##  Base de Datos

DB_DATABASE=nombre_bd  
DB_USERNAME=root  
DB_PASSWORD=

php artisan migrate  

---

##  Estructura MVC

- app/Models → modelos de datos  
- app/Http/Controllers → lógica del sistema  
- resources/views → vistas  
- routes/web.php → rutas  

---

##  Resultados del Laboratorio

###  Login
 Aquí va la imagen del login funcionando  
![Login](images/Login.png)

---

###  Registro
 Aquí va la imagen del registro  
![Registro](images/Register.png)

---

###  Dashboard
Aquí va la imagen del dashboard  
![Dashboard](images/Dashboard.png)

---

##   Dificultades y Soluciones

###  Longitud del campo email

Problema: el campo email en la base de datos era muy corto.  
Solución: se modificó la migración aumentando el tamaño del campo.

---

###  Problemas con PHP

Problema: versión de PHP antigua no compatible con Laravel.  
Solución: actualización de PHP y configuración de Composer.

---

###  Problemas con Composer

Problema: errores en instalación de dependencias.  
Solución: reinstalación y corrección del entorno.

---

###  Problemas con migraciones / tablas

Problema: algunas tablas no se generaban correctamente.  
Solución: uso de comandos de Artisan como migrate y refresh para corregir estructura.

---

###  Problemas con npm install

Evidencia del error:

![Error npm](images/npmError.png)
Problema: error al instalar dependencias de Node.js.

Solución: se ajustó la configuración del sistema utilizando:

Set-ExecutionPolicy RemoteSigned

Luego se ejecutó:

npm run dev

---

##  Referencias

- https://laravel.com/docs  
- Con los archivos que la profesora proporciono
- Videos
---

##  Fecha de Ejecución

14 de abril de 2026  

---

##  Información del Estudiante

Este laboratorio ha sido desarrollado por el estudiante de la Universidad Tecnológica de Panamá:

Nombre: Angelo García  
Correo: angelo.garcia@utp.ac.pa  
Curso: Desarrollo de software VII  
Instructor: Ing. Irina Fong  