# Informe de auditoría de seguridad — Taller Moreno

Autor: Jorge de la Rosa Núñez

## 1. Alcance de la auditoría

Se realiza una revisión del código fuente de la aplicación
Taller Moreno, identificando problemas de seguridad,
valorando su impacto y aplicando medidas correctivas.

## 2. Metodología

La auditoría se realiza mediante la revisión estática
del código fuente y la comprobación de las correcciones
en un entorno de laboratorio controlado.

## 3. Hallazgos de seguridad
### 3.1. Exposición de errores internos de PHP

**Archivo:** db.php  
**Líneas afectadas:** 10-12.  
**Clasificación:** CWE-209.  
**Gravedad estimada:** Media.

**Descripción:**  
Durante la revisión del código he detectado que la aplicación activa la visualización de errores de PHP mediante `ini_set('display_errors', 1)`, aunque esta opción se encuentra deshabilitada en la configuración del servidor.

**Origen (source):** errores generados durante la ejecución de PHP.

**Destino (sink):** respuesta HTTP enviada al usuario.

**Flujo:** generación de un error interno, procesamiento por PHP y posible visualización en el navegador.

**Evidencia:** revisión estática de las líneas 11 y 12 del archivo db.php.

**Impacto:** posible exposición de rutas internas, detalles de implementación y mensajes de error de la aplicación.

**Corrección propuesta:** eliminar la activación de la visualización de errores y mantener su registro en el servidor.

**Verificación:** consultar los resultados del apartado 4.
### 3.2. Inyección SQL en el formulario de autenticación

**Archivo:** login.php  
**Líneas afectadas:** 12-15.  
**Clasificación:** CWE-89.  
**Gravedad estimada:** Alta.

**Descripción:** Durante la revisión del formulario de autenticación he observado que el correo electrónico introducido por el usuario se incorpora directamente a una consulta SQL sin utilizar consultas preparadas.

**Origen (source):** parámetro email recibido mediante POST.

**Destino (sink):** función mysqli_query().

**Flujo:** formulario de autenticación, recepción de datos, construcción de la consulta SQL y ejecución en MySQL.

**Evidencia:** concatenación directa de datos proporcionados por el usuario en la consulta de la línea 14.

**Impacto:** posible alteración de la consulta de autenticación y acceso no autorizado.

**Corrección propuesta:** utilizar consultas preparadas y parámetros vinculados.

**Verificación:** consultar los resultados del apartado 4.

### 3.3. Fijación de sesión

**Archivo:** login.php  
**Líneas afectadas:** 5-8 y 16-20.  
**Clasificación:** CWE-384.  
**Gravedad estimada:** Alta.

**Descripción:** La aplicación permite recibir un identificador de sesión mediante un parámetro GET. Además, no regenera dicho identificador después de una autenticación correcta.

**Origen (source):** parámetro sid recibido mediante GET.

**Destino (sink):** función session_id().

**Flujo:** recepción del identificador, asignación a la sesión e inicio de sesión.

**Evidencia:** utilización de un identificador proporcionado externamente y ausencia de regeneración tras la autenticación.

**Impacto:** posible compromiso de las sesiones de los usuarios.

**Corrección propuesta:** eliminar la asignación externa del identificador y regenerarlo después de una autenticación correcta.

**Verificación:** consultar los resultados del apartado 4.

### 3.4. Almacenamiento inseguro de contraseñas

**Archivo:** login.php  
**Línea afectada:** 13.  
**Clasificación:** CWE-916.  
**Gravedad estimada:** Alta.

**Descripción:** La aplicación utiliza MD5 para procesar las contraseñas durante la autenticación. Este algoritmo no resulta adecuado para almacenar contraseñas de forma segura.

**Origen (source):** contraseña recibida mediante POST.

**Destino (sink):** función md5() y consulta de autenticación.

**Flujo:** recepción de la contraseña, cálculo del hash MD5 y comparación con el valor almacenado en la base de datos.

**Impacto:** menor resistencia frente a intentos de recuperación de contraseñas si se compromete la base de datos.

**Corrección propuesta:** utilizar password_hash() y password_verify(), adaptando el almacenamiento de las contraseñas.

**Verificación:** consultar los resultados del apartado 4.
### 3.5. Inyección SQL en la gestión de citas

**Archivo:** panel.php  
**Líneas afectadas:** 13-23.  
**Clasificación:** CWE-89.  
**Gravedad estimada:** Alta.

**Descripción:** He detectado que las operaciones de actualización de estados y observaciones incorporan directamente los datos recibidos desde los formularios a las consultas SQL.

**Origen (source):** parámetros cita_id, estado, nota_id y nota recibidos mediante POST.

**Destino (sink):** función mysqli_query().

**Flujo:** formulario, recepción de parámetros, construcción de la consulta y ejecución en MySQL.

**Evidencia:** consultas SQL de las líneas 16 y 23.

**Impacto:** posible modificación no autorizada de los registros de la base de datos.

**Corrección propuesta:** utilizar consultas preparadas y validar los datos recibidos.

**Verificación:** consultar los resultados del apartado 4.

### 3.6. Cross-Site Scripting almacenado

**Archivo:** panel.php  
**Líneas afectadas:** 20-23 y 45.  
**Clasificación:** CWE-79.  
**Gravedad estimada:** Alta.

**Descripción:** Las observaciones introducidas por los usuarios se almacenan en la base de datos y posteriormente se muestran en el navegador sin aplicar una codificación HTML adecuada.

**Origen (source):** parámetro nota recibido mediante POST.

**Destino (sink):** impresión de las observaciones mediante echo.

**Flujo:** formulario, almacenamiento en MySQL, recuperación del registro y visualización en el navegador.

**Impacto:** posible ejecución de contenido no autorizado en el navegador de los usuarios.

**Corrección propuesta:** utilizar htmlspecialchars() al mostrar los datos.

**Verificación:** consultar los resultados del apartado 4.

### 3.7. Ausencia de protección CSRF

**Archivo:** panel.php  
**Líneas afectadas:** 13-24 y 51-62.  
**Clasificación:** CWE-352.  
**Gravedad estimada:** Media.

**Descripción:** Los formularios que modifican las citas y sus observaciones no incorporan tokens de protección CSRF.

**Origen (source):** peticiones POST.

**Destino (sink):** operaciones de actualización de la base de datos.

**Flujo:** recepción de la petición y modificación de registros sin comprobar un token asociado a la sesión.

**Impacto:** posibilidad de realizar modificaciones involuntarias utilizando una sesión autenticada.

**Corrección propuesta:** generar y validar tokens CSRF asociados a la sesión del usuario.

**Verificación:** consultar los resultados del apartado 4.
### 3.8. Acceso a archivos mediante Path Traversal

**Archivo:** presupuesto.php  
**Líneas afectadas:** 5-6.  
**Clasificación:** CWE-22.  
**Gravedad estimada:** Alta.

**Descripción:** He detectado que el nombre del archivo recibido mediante GET se incorpora directamente a la ruta utilizada para leer los presupuestos, sin comprobar que pertenece al directorio autorizado.

**Origen (source):** parámetro f recibido mediante GET.

**Destino (sink):** función readfile().

**Flujo:** recepción del nombre del archivo, construcción de la ruta y lectura de su contenido.

**Impacto:** posible exposición de archivos internos accesibles por el servidor web.

**Corrección propuesta:** validar el nombre, la extensión y la ubicación real del archivo antes de permitir su lectura.

**Verificación:** consultar los resultados del apartado 4.

### 3.9. Ausencia de comprobación de sesión

**Archivo:** presupuesto.php  
**Líneas afectadas:** 1-6.  
**Clasificación:** CWE-862.  
**Gravedad estimada:** Media.

**Descripción:** El archivo permite consultar presupuestos sin comprobar previamente que el usuario ha iniciado sesión en la aplicación.

**Impacto:** posible acceso a presupuestos sin superar la autenticación propia de Taller Moreno, aunque existe una barrera adicional mediante Apache.

**Corrección propuesta:** iniciar la sesión y comprobar la autenticación del usuario antes de permitir el acceso.

**Verificación:** consultar los resultados del apartado 4.
### 3.10. Subida de archivos sin validación

**Archivo:** subir.php  
**Líneas afectadas:** 11-13.  
**Clasificación:** CWE-434.  
**Gravedad estimada:** Alta.

**Descripción:** He comprobado que la aplicación permite guardar archivos sin verificar su tipo real, extensión o tamaño. El atributo accept del formulario no constituye una validación de seguridad en el servidor.

**Origen (source):** variable $_FILES['foto'].

**Destino (sink):** función move_uploaded_file().

**Flujo:** recepción del archivo mediante el formulario y almacenamiento directo en el servidor.

**Impacto:** almacenamiento de archivos no autorizados y posible consumo excesivo de recursos.

**Corrección:** comprobar el tipo MIME real, limitar el tamaño y permitir únicamente formatos de imagen autorizados.

**Verificación:** consultar los resultados del apartado 4.

### 3.11. Nombre de archivo controlado por el usuario

**Archivo:** subir.php  
**Línea afectada:** 12.  
**Clasificación:** CWE-73.  
**Gravedad estimada:** Alta.

**Descripción:** El nombre original del archivo se utiliza directamente para construir su ruta de almacenamiento.

**Origen (source):** $_FILES['foto']['name'].

**Destino (sink):** función move_uploaded_file().

**Impacto:** posible sobrescritura de archivos y pérdida de control sobre los nombres almacenados.

**Corrección:** generar nombres aleatorios desde el servidor y asignar la extensión según el tipo MIME comprobado.

**Verificación:** consultar los resultados del apartado 4.

### 3.12. Ausencia de protección CSRF

**Archivo:** subir.php  
**Clasificación:** CWE-352.  
**Gravedad estimada:** Media.

**Descripción:** El formulario no incorpora ningún mecanismo para verificar que la petición procede de la sesión legítima del usuario.

**Corrección:** incorporar un token CSRF asociado a la sesión y comprobarlo antes de procesar la subida.

**Verificación:** consultar los resultados del apartado 4.

### 3.13. Inicialización incorrecta de sesión

**Archivo:** subir.php  
**Líneas afectadas:** 1-8.  
**Clasificación:** CWE-665.  
**Gravedad estimada:** Media.

**Descripción:** La aplicación consulta la variable de sesión sin haber iniciado previamente la sesión PHP.

**Impacto:** funcionamiento incorrecto del control de acceso.

**Corrección:** incorporar session_start() antes de comprobar la autenticación del usuario.

**Verificación:** consultar los resultados del apartado 4.
### 3.14. Revisión de la lógica de cálculo de tarifas

**Archivo:** tarifas.php.

**Resultado:** no se han identificado vulnerabilidades de seguridad evidentes durante la revisión estática.

He revisado las funciones tarifa_por_tipo() y calcular_precio(), encargadas de establecer las tarifas base, calcular el coste de la mano de obra y aplicar los descuentos por fidelidad.

Se ha observado que los tipos de servicio desconocidos reciben una tarifa base de cero y que los minutos negativos se convierten en cero. Estos comportamientos se tendrán en cuenta durante las pruebas unitarias.

No se realizan modificaciones en este archivo para conservar la lógica de negocio original.

**Verificación:** consultar los resultados del apartado 4.
### 3.15. Cierre de sesión incompleto

**Archivo:** salir.php.  
**Líneas afectadas:** 2-4.  
**Clasificación:** CWE-613.  
**Gravedad estimada:** Baja.

**Descripción:** He comprobado que el código destruye la sesión del servidor, pero no elimina explícitamente la cookie de sesión del navegador ni limpia las variables de sesión. Tampoco finaliza la ejecución después de realizar la redirección.

**Impacto:** gestión incompleta del ciclo de vida de la sesión.

**Corrección:** limpiar las variables de sesión, eliminar la cookie correspondiente, destruir la sesión y finalizar la ejecución después de redirigir al usuario.

**Verificación:** consultar los resultados del apartado 4.
### 3.16. Exposición de información del servidor

**Archivo:** info.php.  
**Línea afectada:** 3.  
**Clasificación:** CWE-200.  
**Gravedad estimada:** Media.

**Descripción:** He identificado un archivo que utiliza la función phpinfo() para mostrar información detallada sobre la configuración del servidor.

**Origen (source):** configuración interna del entorno PHP.

**Destino (sink):** salida generada por phpinfo().

**Flujo:** recopilación de información del entorno PHP y presentación mediante una respuesta HTTP.

**Impacto:** exposición de versiones, módulos, rutas internas y parámetros de configuración del servidor.

**Mitigación previa:** durante el bastionado de Apache se restringió el acceso directo a este archivo, obteniendo una respuesta HTTP 403.

**Corrección definitiva:** eliminar el archivo del repositorio y del entorno de producción, puesto que no resulta necesario para el funcionamiento de la aplicación.

**Verificación:** consultar los resultados del apartado 4.
## 4. Resultados de las verificaciones

Tras aplicar las correcciones identificadas durante la auditoría, he realizado diferentes comprobaciones para verificar el funcionamiento de la aplicación y las medidas de seguridad incorporadas.

Los siguientes resultados actualizan los estados pendientes indicados en el apartado 3.

| Hallazgo | Comprobación realizada | Resultado |
|---|---|---|
| 3.1. Exposición de errores PHP | Eliminación de la directiva que habilitaba los errores en pantalla | Corrección revisada |
| 3.2. Inyección SQL en autenticación | Consultas preparadas e inicio de sesión correcto e incorrecto | Corrección revisada y funcionamiento comprobado |
| 3.3. Fijación de sesión | Eliminación del identificador recibido por GET y regeneración de sesión | Corrección revisada |
| 3.4. Almacenamiento de contraseñas | Sustitución de MD5 por password_hash() y password_verify() | Funcionamiento comprobado |
| 3.5. Inyección SQL en citas | Consultas preparadas y actualización de citas | Corrección revisada y funcionamiento comprobado |
| 3.6. XSS almacenado | Incorporación de htmlspecialchars() en las salidas HTML | Corrección revisada |
| 3.7. CSRF en el panel | Incorporación y validación de tokens asociados a la sesión | Corrección revisada |
| 3.8. Path Traversal | Validación del nombre, extensión y ubicación del presupuesto | Corrección revisada y descarga funcional comprobada |
| 3.9. Comprobación de sesión | Incorporación del control de autenticación en presupuestos | Corrección revisada |
| 3.10. Subida de archivos | Validación del formato, tamaño y contenido de las fotografías | Subida legítima comprobada |
| 3.11. Nombre de archivo | Generación de nombres aleatorios y permisos 640 | Comprobado |
| 3.12. CSRF en subida de archivos | Incorporación de tokens de seguridad | Corrección revisada |
| 3.13. Inicialización de sesión | Incorporación de session_start() | Funcionamiento comprobado |
| 3.14. Lógica de tarifas | Ejecución de 10 pruebas unitarias | 10 correctas y 0 fallidas |
| 3.15. Cierre de sesión | Cierre de sesión y redirección al formulario de acceso | Funcionamiento comprobado |
| 3.16. Información del servidor | Eliminación de info.php del repositorio y de producción | Comprobado |

Las comprobaciones funcionales permiten confirmar que las modificaciones no han impedido el funcionamiento habitual de la aplicación. Las correcciones verificadas mediante revisión estática no equivalen a una validación dinámica exhaustiva de todas las vulnerabilidades.

## 5. Pruebas unitarias y de integración

Se han desarrollado dos scripts independientes para comprobar la lógica de negocio y la comunicación entre PHP y MySQL.

- Pruebas unitarias: 10 correctas y 0 fallidas.
- Pruebas de integración: 8 correctas y 0 fallidas.
- Total: 18 pruebas superadas.

Los scripts se encuentran en el directorio tests del repositorio, junto con las instrucciones necesarias para su ejecución.

## 6. Registro de las modificaciones

Las correcciones realizadas se han registrado mediante Git y publicado en el repositorio personal del proyecto.

Repositorio:

https://github.com/jorgedlr709/findeval-tallermoreno

Commits principales:

- f2cc9f3: externalización de credenciales y eliminación de secretos.
- b9a9c6b: corrección de vulnerabilidades detectadas durante la auditoría.

## 7. Conclusiones y limitaciones

Durante este proyecto he realizado una auditoría del código fuente de Taller Moreno, identificando diferentes problemas relacionados con la autenticación, las consultas SQL, la gestión de sesiones, la subida de archivos y la exposición de información.

He aplicado medidas correctivas tanto en el código fuente como en la configuración del servidor, manteniendo las funcionalidades originales de la aplicación.

La arquitectura monolítica utiliza una única máquina virtual para Apache, PHP y MySQL. Aunque la base de datos no está expuesta a la red y se han restringido sus privilegios, un compromiso del proceso PHP podría permitir el acceso a los recursos que dicho proceso tiene autorizados.

Como mejora futura se propone reforzar la separación entre componentes y realizar pruebas de seguridad adicionales para verificar de forma exhaustiva las correcciones aplicadas.
