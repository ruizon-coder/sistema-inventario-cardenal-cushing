# Actualización: fotos en los ítems del inventario

Para Laravel 12 / MySQL / Cardenal Cushing. Este ZIP es un parche, no un proyecto Laravel completo.

1. Realizá una copia de seguridad del proyecto y de la base de datos.
2. Copiá las carpetas `app`, `resources` y `database` a la raíz de `C:\xampp\htdocs\cardenal-cushing`, manteniendo la estructura. Revisá diferencias si modificaste esos archivos.
3. En una terminal dentro del proyecto, ejecutá:

   php artisan migrate
   php artisan storage:link
   php artisan optimize:clear

4. Entrá a Inventario > Nuevo ítem / Editar ítem para subir una foto.

**La migración solo agrega `photo_path` a `inventory_items` si no existe.** No borra ítems ni fotos existentes.

**Nota:** Este parche parte de la estructura previamente entregada (`InventoryItem`, `InventoryController`, `inventory.form`, `inventory.index`). No se ha probado contra tu instalación local. La fotografía del ítem es independiente de la fotografía de su ubicación.
