# Gestor de Proyectos para Equipos de Trabajo  

Aplicación web desarrollada en **PHP** y **Bootstrap** para la gestión de proyectos y tareas en equipos de trabajo.  
Permite crear y asignar proyectos, registrar tareas y visualizar el progreso de cada usuario.  

---

## 🚀 Manual de Instalación  

1. **Descargar e instalar XAMPP** desde [https://www.apachefriends.org](https://www.apachefriends.org).  
2. **Clonar o copiar** esta carpeta (`gestor_proyectos`) dentro del directorio `C:\xampp\htdocs\`.  
3. **Abrir el panel de XAMPP** y arrancar los módulos **Apache** y **MySQL**.  
4. **Acceder a** [http://localhost/phpmyadmin](http://localhost/phpmyadmin).  
5. **Crear una nueva base de datos** llamada `gestor_proyectos`.  
6. **Importar el archivo** `gestor_proyectos.sql` en esa base de datos.  
7. **Acceder al proyecto** desde [http://localhost/gestor_proyectos](http://localhost/gestor_proyectos).  
8. **Usuarios y administración:**  
   - Puedes **registrar usuarios** desde el formulario de registro.  
   - O bien **añadir usuarios manualmente** desde **phpMyAdmin** en la tabla `usuarios`.  
   - El archivo `gestor_proyectos.sql` incluye usuarios ya creados, incluyendo un **administrador** listo para usar.  

---

## 📝 Credenciales de ejemplo  

- **Admin:** usuario administrador para gestionar proyectos y usuarios.  
  - *Email:* `admin@admin.com`  
  - *Contraseña:* `admin123`  

(Puedes cambiarlas en phpMyAdmin o crear nuevas).  

---

## 🛠️ Tecnologías utilizadas  

- **PHP 8+**  
- **MySQL / phpMyAdmin**  
- **Bootstrap 5.3**  
- **JavaScript Vanilla**  

---

## 📂 Estructura del Proyecto  

- `/includes` → Archivos de conexión, cabeceras, seguridad.  
- `/css` → Estilos CSS.  
- `/js` → Funciones JavaScript para filtrado de tareas y proyectos.  
- `/gestor_proyectos.sql` → Dump de la base de datos con usuarios de ejemplo.  

---

## 📌 Notas  

- Es un proyecto educativo desarrollado como práctica del ciclo **DAW**.  
- Puede desplegarse fácilmente en cualquier servidor con PHP y MySQL.  
- Se recomienda usar **XAMPP** para pruebas locales.  

---

