# 🍽️ Sistema Buscador de Recetas de Comidas y Bebidas

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql&logoColor=white)
![Arquitectura](https://img.shields.io/badge/Arquitectura-MVC-orange)
![Licencia](https://img.shields.io/badge/Licencia-MIT-green)

Aplicación web para **buscar y consultar recetas de comidas y bebidas**. Permite explorar
un catálogo de recetas y filtrarlas de forma rápida. Construida en **PHP** con patrón
**MVC** y base de datos **MySQL** (acceso vía PDO).

## ✨ Características

- **Búsqueda de recetas** — buscador de recetas de comidas y bebidas.
- **Catálogo de recetas** — listado y consulta del detalle de cada receta.
- **Sección "Mis recetas"** — vista dedicada a recetas seleccionadas/guardadas.
- **Arquitectura MVC** — separación clara entre controlador, modelo y vistas.

## 🛠️ Tecnologías

- **Backend:** PHP (patrón MVC sin framework)
- **Base de datos:** MySQL / MariaDB (PDO)
- **Frontend:** HTML, CSS, JavaScript
- **Entorno de desarrollo:** Laragon / Apache

## 📋 Requisitos

- PHP 8.0 o superior
- MySQL 8.x o MariaDB
- Servidor web Apache (o [Laragon](https://laragon.org/))

## 🚀 Instalación y configuración

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/brylop/recetas-app.git
   ```

2. **Crear e importar la base de datos**
   - Crea una base de datos llamada `recetas_db`.
   - Importa el archivo [`bk_recetas.sql`](bk_recetas.sql).

3. **Configurar la conexión**
   - Edita [`config/db.php`](config/db.php) con tus credenciales de MySQL
     (por defecto está configurado para Laragon: usuario `root`, sin contraseña).

4. **Levantar el proyecto**
   - Coloca la carpeta en el directorio web de Laragon/Apache.
   - Accede a `index.php` desde el navegador.

## 📂 Estructura del proyecto

```
recetas_app/
├── config/        # Configuración de conexión a la BD (db.php)
├── controllers/   # RecetaController.php
├── models/        # Receta.php
├── views/         # Vistas (index, mis_recetas, header)
├── public/        # Recursos públicos (css, js, img)
├── index.php      # Punto de entrada
└── bk_recetas.sql # Esquema y datos de ejemplo de la BD
```

## 📸 Capturas

_Próximamente._

## 👤 Autor

**Brayan Lopez** — [github.com/brylop](https://github.com/brylop)

## 📄 Licencia

Distribuido bajo la licencia **MIT**. Consulta el archivo [LICENSE](LICENSE) para más detalles.
