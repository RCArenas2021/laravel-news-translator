# Laravel News Translator & Lang Manager (IA Edition)

Este proyecto es un portal de noticias sobre Inteligencia Artificial totalmente administrable y multi-idioma, construido sobre la robusta base de **[laravel-es-template](https://github.com/rcarenas/laravel-es-template)**.

## 🛡️ Créditos y Tecnologías

Este proyecto no hubiera sido posible sin las siguientes tecnologías y comunidades:

- **[Laravel 12](https://laravel.com/)**: El framework PHP definitivo. Se eligió por su madurez, su ecosistema de seguridad y su nueva versión que permite un desarrollo ágil y escalable.
- **[laravel-es-template](https://github.com/rcarenas/laravel-es-template)**: Se utilizó como base fundamental por estar totalmente pre-configurado en castellano, ahorrando horas de localización inicial y estandarización de comentarios y stubs.
- **[Filament v3](https://filamentphp.com/)**: El motor del panel administrativo. Elegido por su elegancia, su velocidad de desarrollo de interfaces CRUD y su excelente sistema de plugins.
- **[Spatie Laravel Translatable](https://github.com/spatie/laravel-translatable)**: La elección estándar para manejar traducciones en la base de datos (noticias) mediante columnas JSON de forma eficiente.
- **[Vanilla CSS & Glassmorphism]**: Para el frontend no se usaron frameworks de utilidades, optando por un diseño a medida que demuestra que se pueden lograr estéticas premium con código limpio y moderno.

## 🚀 Características Principales

### 1. Gestión Visual de Traducciones (`lang/*.php`)
A diferencia de otros CMS, este proyecto incluye un módulo para editar los archivos de idioma físicos del sistema (`messages.php`, `auth.php`, etc.) directamente desde el panel administrativo, con una interfaz de pestañas que permite comparar y editar ES, EN y PT simultáneamente.

### 2. Noticias IA Multi-idioma
El recurso de noticias permite redactar cada titular y contenido en múltiples idiomas de forma nativa en la misma pantalla, utilizando el `LocaleSwitcher` de Filament.

### 3. Frontend Adaptativo
Un sitio web de noticias con estética futurista que detecta y persiste el idioma elegido por el usuario, traduciendo tanto los datos de la base de datos como las etiquetas del sistema.

## 🛠️ Instalación Rápida

1. Clona el repositorio.
2. Ejecuta `composer install`.
3. Configura tu `.env` (SQLite por defecto).
4. Ejecuta las migraciones y el seeder:
   ```bash
   php artisan migrate --seed
   ```
5. Accede al admin (`/admin`) con `admin@example.com` / `password`.

---

Desarrollado con ❤️ para la comunidad de código abierto, potenciando el uso de Laravel en español.
# laravel-news-translator
