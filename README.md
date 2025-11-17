# datos 
Bachiller: Yusneidi Hidalgo 
C.I: 30.210.451
ING. Sistemas 
05s-2629_D1

#  Sistema de Gestión de Biblioteca (PHP Puro - MVC)

Este es un sistema web básico para la gestión de una pequeña biblioteca, implementado con PHP Orientado a Objetos y una arquitectura Modelo-Vista-Controlador (MVC) simple, utilizando MySQL como base de datos.

## Requisitos Previos

* Servidor Web (Apache, etc.)
* PHP (versión 7.4 o superior)
* MySQL/MariaDB

##  Instalación y Configuración

## analisis de requerimientos funcionales 
1. autenticacion de ususrio Usuario El sistema debe permitir el inicio de sesión (Login) de usuarios registrados con credenciales (usuario/contraseña). Alta

2. Registro de Usuario El sistema debe permitir el registro de nuevos usuarios con un rol predeterminado (e.g., "bibliotecario" o "lector"). Alta

3.  CRUD de Libros El sistema debe permitir Crear, Leer, Actualizar y Eliminar (CRUD) la información de los libros (Título, ISBN, Año, Autor). Alta

4. CRUD de Autores El sistema debe permitir Crear, Leer, Actualizar y Eliminar (CRUD) la información de los autores (Nombre, Nacionalidad). Alta
5. Gestión de Préstamos El sistema debe permitir Registrar un Préstamo (Libro, Usuario, Fecha de Préstamo, Fecha de Devolución esperada). Alta

6. Gestión de Devoluciones El sistema debe permitir Marcar un Préstamo como Devuelto (registrando la fecha real de devolución). Media

7. Visualización de Préstamos El sistema debe mostrar un listado de préstamos activos y el historial de préstamos. Alta

8. Lógica de Negocio - Stock El sistema debe decrementar el stock de un libro al prestarlo e incrementarlo al devolverlo.

