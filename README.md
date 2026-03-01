# InsightPro - Sistema de Gestión de Encuestas

Sistema web para crear, distribuir y analizar encuestas empresariales mediante códigos QR y reportes en tiempo real.

## Características
- Multiempresa con registro independiente por NIT
- Cuatro tipos de preguntas: texto, única, múltiple y escala 1-5
- Generación automática de códigos QR para compartir encuestas
- Respuestas anónimas sin necesidad de iniciar sesión
- Reportes visuales con estadísticas en tiempo real
- Exportación de datos en formato CSV

## Instalación
```bash
# Clonar repositorio
git clone https://github.com/tu-usuario/insightpro.git
cd insightpro

# Instalar dependencias
composer install

# Configurar entorno
cp .env.example .env
php artisan key:generate

# Configurar base de datos en .env
DB_DATABASE=insightpro
DB_USERNAME=root
DB_PASSWORD=

# Crear base de datos y migrar
php artisan migrate

# Instalar autenticación
composer require laravel/ui
php artisan ui bootstrap --auth

# Iniciar servidor
php artisan serve

Acceder a: http://localhost:8000

Estructura del Proyecto
app/
├── Http/Controllers/
├── Models/
└── Policies/

resources/views/
├── auth/
├── encuestas/
└── reportes/

database/migrations/
Uso Básico

Registrarse y crear empresa

Crear encuesta y agregar preguntas

Generar código QR o enlace para compartir

Recopilar respuestas anónimas

Analizar reportes y exportar datos en CSV

Stack Tecnológico

Laravel 10.x

PHP 8.1+

MySQL 8.0

Blade Templates

QRCode.js

Seguridad

Autenticación con Laravel

Políticas de autorización

Protección CSRF

Validación de datos

Contraseñas encriptadas

Tipos de Análisis

Texto libre: listado de respuestas

Selección única: porcentajes y gráfico de barras

Selección múltiple: conteo por opción

Escala 1-5: promedio calculado

Solución de Problemas
# Limpiar caché
php artisan route:clear
php artisan cache:clear
php artisan config:clear

# Recargar clases
composer dump-autoload


#Autor
Jhanpol Parra Barreto

# Recrear base de datos
php artisan migrate:fresh
