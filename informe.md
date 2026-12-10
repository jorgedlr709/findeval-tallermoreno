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

**Verificación:** pendiente de aplicar y comprobar la corrección.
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

**Verificación:** pendiente.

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

**Verificación:** pendiente.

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

**Verificación:** pendiente.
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

**Verificación:** pendiente.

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

**Verificación:** pendiente.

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

**Verificación:** pendiente.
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

**Verificación:** pendiente.

### 3.9. Ausencia de comprobación de sesión

**Archivo:** presupuesto.php  
**Líneas afectadas:** 1-6.  
**Clasificación:** CWE-862.  
**Gravedad estimada:** Media.

**Descripción:** El archivo permite consultar presupuestos sin comprobar previamente que el usuario ha iniciado sesión en la aplicación.

**Impacto:** posible acceso a presupuestos sin superar la autenticación propia de Taller Moreno, aunque existe una barrera adicional mediante Apache.

**Corrección propuesta:** iniciar la sesión y comprobar la autenticación del usuario antes de permitir el acceso.

**Verificación:** pendiente.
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

**Verificación:** pendiente.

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

**Verificación:** pendiente.

### 3.12. Ausencia de protección CSRF

**Archivo:** subir.php  
**Clasificación:** CWE-352.  
**Gravedad estimada:** Media.

**Descripción:** El formulario no incorpora ningún mecanismo para verificar que la petición procede de la sesión legítima del usuario.

**Corrección:** incorporar un token CSRF asociado a la sesión y comprobarlo antes de procesar la subida.

**Verificación:** pendiente.

### 3.13. Inicialización incorrecta de sesión

**Archivo:** subir.php  
**Líneas afectadas:** 1-8.  
**Clasificación:** CWE-665.  
**Gravedad estimada:** Media.

**Descripción:** La aplicación consulta la variable de sesión sin haber iniciado previamente la sesión PHP.

**Impacto:** funcionamiento incorrecto del control de acceso.

**Corrección:** incorporar session_start() antes de comprobar la autenticación del usuario.

**Verificación:** pendiente.
### 3.14. Revisión de la lógica de cálculo de tarifas

**Archivo:** tarifas.php.

**Resultado:** no se han identificado vulnerabilidades de seguridad evidentes durante la revisión estática.

He revisado las funciones tarifa_por_tipo() y calcular_precio(), encargadas de establecer las tarifas base, calcular el coste de la mano de obra y aplicar los descuentos por fidelidad.

Se ha observado que los tipos de servicio desconocidos reciben una tarifa base de cero y que los minutos negativos se convierten en cero. Estos comportamientos se tendrán en cuenta durante las pruebas unitarias.

No se realizan modificaciones en este archivo para conservar la lógica de negocio original.

**Verificación:** pendiente de las pruebas unitarias.
### 3.15. Cierre de sesión incompleto

**Archivo:** salir.php.  
**Líneas afectadas:** 2-4.  
**Clasificación:** CWE-613.  
**Gravedad estimada:** Baja.

**Descripción:** He comprobado que el código destruye la sesión del servidor, pero no elimina explícitamente la cookie de sesión del navegador ni limpia las variables de sesión. Tampoco finaliza la ejecución después de realizar la redirección.

**Impacto:** gestión incompleta del ciclo de vida de la sesión.

**Corrección:** limpiar las variables de sesión, eliminar la cookie correspondiente, destruir la sesión y finalizar la ejecución después de redirigir al usuario.

**Verificación:** pendiente.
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

**Verificación:** pendiente de comprobar la eliminación definitiva.
