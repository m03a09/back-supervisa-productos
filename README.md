# 📦 Sistema de Gestión de Productos - Supervisa
Sistema backend en Laravel para gestionar clientes, productos y pedidos. Incluye API REST para integración con frontend o móviles

🛠 Requerimientos del entorno
PHP: php-7.4.19-nts-Win32-vc15-x64
Laravel: 8.83.29
Base de datos: mysql  Ver 8.0.30 for Win64 on x86_64 (MySQL Community Server - GPL)
Composer: 2.4.1 2022-08-20 11:44:50

📥 Pasos de instalación y ejecución
Clonar el repositorio: git clone https://github.com/m03a09/back-supervisa-productos.git
Instalar dependencias de PHP: composer install

🛠 Creación de la base de datos
Ingresar a mysql bash: mysql -u root -p
Dentro de la consola de mysql: CREATE DATABASE productosSupervisa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
Diagrama de base de datos (aca mismo en el proyecto): docs/Diagrama de Base de Datos.png

▶️ Comandos necesarios
Para iniciar el servidor de desarrollo: php artisan serve
Para ejecutar migraciones: php artisan migrate
Para ejecutar seeders: php artisan db:seed

🧪 Ejemplos de uso de la API 
Url colección de postman (aca mismo en el proyecto): docs/supervisaCollection.postman_collection.json




# #############################################################################################################################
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

# Controladores
php artisan make:controller ClienteController --resource
php artisan make:controller ProductoController --resource
php artisan make:controller PedidoController --resource