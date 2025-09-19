🛠 Requerimientos del entorno
PHP:
Laravel:
Base de datos: mysql  Ver 8.0.30 for Win64 on x86_64 (MySQL Community Server - GPL)
Composer:

📥 Pasos de instalación y ejecución
Clonar el repositorio:
Instalar dependencias de PHP:
Ejecutar migraciones y seeders: 

🛠 Creación de la base de datos
Ingresar a mysql bash: mysql -u root -p
Dentro de la consola de mysql: CREATE DATABASE productosSupervisa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

▶️ Comandos necesarios
Para iniciar el servidor de desarrollo:
Para ejecutar migraciones: php artisan migrate
Para ejecutar seeders: php artisan db:seed
Otros comandos útiles:

🧪 Ejemplos de uso de la API 
Url colección de postman:

🛠 Comandos ejecutados:
# Migraciones
php artisan make:migration create_clientes_table
php artisan make:migration create_productos_table
php artisan make:migration create_pedidos_table
php artisan make:migration create_pedido_producto_table
php artisan migrate

# Modelos
php artisan make:model Cliente
php artisan make:model Producto
php artisan make:model Pedido

# Factories
php artisan make:factory ClienteFactory
php artisan make:factory ProductoFactory

# Seeders
php artisan make:seeder ClienteSeeder
php artisan make:seeder ProductoSeeder
php artisan make:seeder PedidoSeeder
php artisan db:seed