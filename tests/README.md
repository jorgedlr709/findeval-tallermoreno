# Pruebas de Taller Moreno

## Pruebas unitarias

Se han desarrollado 10 pruebas unitarias mediante PHP para comprobar las funciones de cálculo de tarifas, mano de obra, descuentos y redondeo.

Ejecución:

`php tests/test_tarifas.php`

Resultado: 10 pruebas correctas y 0 fallidas.

## Pruebas de integración

Se han desarrollado 8 pruebas para comprobar la conexión entre PHP y MySQL, la existencia de las tablas, la disponibilidad de registros y la relación entre citas y clientes.

Ejecución:

`sudo -u www-data php tests/test_integracion.php`

Resultado: 8 pruebas correctas y 0 fallidas.

Las pruebas de integración utilizan la aplicación desplegada en /var/www/tallermoreno y requieren que MySQL esté activo y que las credenciales estén configuradas en /etc/tallermoreno/database.php.

Se utiliza www-data para respetar los permisos establecidos durante el bastionado del servidor.
