# 📝 PHP Task Manager (MVC)

Sistema de gestión de tareas desarrollado en PHP puro utilizando arquitectura MVC.  
Permite administrar tareas con estados, prioridades y categorías personalizadas.

## 🚀 Características

- CRUD completo de tareas
- Estados de tarea (pendiente, en progreso, completada, etc.)
- Sistema de prioridades
- Gestión de categorías (crear, editar, eliminar)
- Arquitectura MVC
- Protección contra SQL Injection usando Prepared Statements (PDO)
- Manejo de base de datos MySQL

---

## 🏗️ Arquitectura

El proyecto está organizado bajo el patrón MVC:
/assets → Recursos estáticos
/config → Configuración de base de datos
/controllers → Lógica de negocio
/models → Acceso a datos
/views → Interfaz de usuario
index.php → Front controller
database.sql → Script de base de datos

---

## 🛠️ Tecnologías utilizadas

- PHP (Vanilla)
- MySQL
- PDO
- HTML / CSS
- Arquitectura MVC

---

## 🔐 Seguridad

- Uso de Prepared Statements (PDO) para evitar SQL Injection
- Manejo centralizado de conexión a base de datos
- Separación clara entre lógica y presentación

---

## ⚙️ Instalación

1. Clonar el repositorio:

git clone https://github.com/JuanBeracochea/php-task-manager.git


2. Crear base de datos en MySQL.
3. Importar el archivo database.sql.
4. Configurar credenciales en:
/config/database.php


5. Ejecutar en servidor local (XAMPP, Laragon, etc.)

---

## 📚 Objetivo del proyecto

Proyecto académico desarrollado para aplicar:

- Programación orientada a objetos en PHP
- Arquitectura MVC
- Buenas prácticas de seguridad
- Organización profesional de código

---

## 👨‍💻 Autor

Juan Beracochea  
Estudiante de Redes y Desarrollo de Software  
Montevideo, Uruguay
