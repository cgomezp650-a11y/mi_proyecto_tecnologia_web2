El siguiente Proyecto fue elaborado en:
Laravel 13
Y como Framework de administración:
Filament 3.0
Para el uso de base de datos:
MySql mediante Xampp




17/12/2026
Se ha instalado el framework de administración Filament en su versión 3.0, como siguiente paso se ha creado la base de datos en MySql conectado desde XAMPP a Laravel, creada la base de datos se prosiguio a la craeción de los Resource y los Modelos de cada elemento de la base de datos, una vez creado esto se paaso a la generación de los CRUD y las vistas para poder crear, editar, eliminar o ver cada elemento que se vaya creando.
Filaent tiene ya integrado un panel de login en el cual si la base de datos esta vacio y necesitan ingresar al sistema, como primero les enviara a la pagina principal que por defecto es 127.0.0.1 pero solo al aumentar el /admin a esa direccion ya accedden al login.
Ahora si quieren crear un usuario de administracion para probar la pagina deben usar el comando:
php artisan make:filament-user
Este comando les pedira Nombre, Dirección email y la contraseña, esas credenciales serviran para poder acceder al Sistema y probar los diferentes apartados.