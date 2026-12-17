# CONTEXTO DEL PROYECTO — CAMPUS LA MAR

## REGLAS P0 — PRIORIDAD MÁXIMA

Estas reglas tienen prioridad sobre cualquier otra instrucción de trabajo relacionada con este proyecto.

1. **Contexto siempre actualizado en `main`:** cada vez que se trabaje o se hable de Campus La Mar en este chat, actualizar este archivo en GitHub exclusivamente en la rama `main`, con el contexto relevante de la conversación: decisiones, requisitos, cambios, tareas, dudas pendientes, incidencias y estado actual. No modificar `contexto.md` en `develop` ni en ramas secundarias.
2. **No perder el historial útil:** mantener un registro cronológico de lo hablado y realizado. Resumirlo de forma clara y conservar las decisiones anteriores que sigan vigentes; no copiar conversaciones literalmente ni incluir información personal irrelevante.
3. **Sincronización con el repositorio:** antes de proponer cambios, revisar los archivos y el estado actual del repositorio que sean relevantes. Actualizar `contexto.md` siempre mediante un commit en `main`. El trabajo del proyecto se realizará directamente en `main`, tanto para código como para documentación, ya que el desarrollo real se lleva a cabo en el servidor AWS y GitHub funciona como copia documental independiente. No se crearán nuevas ramas para las tareas habituales. `contexto.md` se seguirá actualizando exclusivamente en `main`.
4. **Pruebas verificables:** cuando una funcionalidad se pruebe, registrar qué se ha probado, cómo, el resultado, la fecha y cualquier limitación. Diferenciar siempre entre *implementado*, *revisado estáticamente*, *probado* y *pendiente*. Nunca marcar como probado algo que no se haya ejecutado.
5. **Documentación viva:** crear o actualizar la documentación del proyecto cuando se añadan funcionalidades, se cambien requisitos, arquitectura, datos, instalación, uso, pruebas o decisiones técnicas. Mantener la documentación coherente con el código real.
6. **Cambios en el proyecto:** cuando el trabajo acordado implique modificar el código o la estructura del proyecto, realizar los cambios solicitados y documentarlos. Si el usuario solo pide una explicación, análisis o propuesta, no modificar código por iniciativa propia.
7. **Trazabilidad en GitHub:** los cambios autorizados deben guardarse en el repositorio y acompañarse de mensajes de commit descriptivos. No afirmar que un cambio está subido si la operación de GitHub no ha confirmado su éxito.
8. **Transparencia:** indicar qué archivos se han consultado o modificado, qué pruebas se han ejecutado y qué queda pendiente. Si no se puede acceder a una parte del proyecto o ejecutar una prueba, dejarlo expresamente indicado.
9. **Prioridad de la información real:** el contenido del repositorio y las pruebas realizadas prevalecen sobre suposiciones o documentación desactualizada. Ante contradicciones, señalar la discrepancia y actualizar la documentación cuando se haya confirmado el estado correcto.

---

## 1. Identificación del proyecto

- **Nombre:** Campus La Mar.
- **Repositorio:** https://github.com/josepdurba/Campus-La-Mar-Josep
- **Rama de referencia:** `main`.
- **Tipo:** proyecto académico de Desarrollo de Aplicaciones Web (DAW).
- **Objetivo general:** plataforma académica para gestionar y presentar información y procesos relacionados con el centro.

## 2. Estado conocido del repositorio

Según la revisión realizada el 26-11-2026:

- El repositorio es público y la rama revisada es `main`.
- El README presenta Campus La Mar y describe una plataforma web académica.
- La parte visible revisada está desarrollada principalmente con PHP, HTML, CSS y JavaScript.
- El backend y varias funcionalidades de gestión aparecen como trabajo en desarrollo.
- El proyecto contempla Docker y documentación organizada en áreas como análisis, requisitos, diseño, planificación, testing y memoria final.

### Estructura del frontend revisada

```text
frontend/
├── components/
│   ├── footer.php
│   └── header.php
├── css/
│   └── styles.css
├── img/
│   └── logo.png
├── index.php
├── js/
│   └── script.js
└── login.php
```

## 3. Revisión inicial del frontend

Se realizó una lectura estática de los archivos de texto del frontend. No se ejecutó la aplicación en un navegador ni se realizó una prueba funcional completa.

### `frontend/index.php`

- Página principal con inclusión de cabecera y pie reutilizables.
- Incluye secciones de cursos, información sobre el centro y formación.
- Se observó contenido/sección con título «FORMACIÓN Y APRENDIZAJE» que parece repetido o redundante.
- Carga `css/styles.css` y `js/script.js`.
- El CSS contiene una clase `.hero` que no se observó utilizada en esta página.

### `frontend/login.php`

- Formulario con identificador `loginForm`, campos de email y contraseña y un contenedor para mensajes.
- Tiene `novalidate`.
- No se observó `action` ni `method` explícitos ni procesamiento PHP de credenciales.
- La página no implementa autenticación real en el estado revisado.

### `frontend/components/header.php`

- Cabecera compartida con enlaces a Inicio, Cursos, Sobre nosotros y Acceder.
- Los enlaces de Cursos y Sobre nosotros usan anclas `#cursos` y `#nosotros`.
- **Incidencia detectada:** al pulsar esas anclas desde `login.php`, el navegador busca los identificadores en la propia página de login y no en la página principal. Conviene enlazar a `index.php#cursos` y `index.php#nosotros`.

### `frontend/components/footer.php`

- Pie compartido con texto de marca, lema y copyright 2026.

### `frontend/css/styles.css`

- Contiene variables CSS, estilos base, cabecera, navegación, botones, cursos, login y pie.
- Incluye media query para anchuras de hasta 768 px.
- La cuadrícula de cursos pasa a una columna en móvil.
- Mejoras propuestas: estados de foco visibles, revisión de contraste, presentación accesible de errores y comprobación responsive en navegador.

### `frontend/js/script.js`

- Añade un listener de envío si existe `loginForm`.
- Evita el envío normal y comprueba que los campos no estén vacíos.
- Comprueba una longitud mínima de seis caracteres para la contraseña.
- Muestra el mensaje: «Validación correcta. La autenticación no está disponible.»
- No realiza llamadas a backend/API, no crea sesión y no autentica usuarios.
- No se observó validación explícita del formato del correo en JavaScript. Como el formulario usa `novalidate`, no debe darse por hecho que la validación nativa del navegador se esté aplicando.

### `frontend/img/logo.png`
- El fichero revisado ocupa aproximadamente 1,43 MB.- Se recomienda optimizarlo y valorar formatos como WebP o SVG si el recurso original lo permite.

## 4. Incidencias y mejoras identificadas

1. Corregir los enlaces de ancla de la cabecera para que funcionen desde todas las páginas.
2. Implementar autenticación real cuando exista o se defina el backend correspondiente.
3. Definir validación de email y contraseña tanto en cliente como en servidor; la validación del cliente no sustituye la del servidor.
4. Revisar y eliminar contenido redundante de la página principal.
5. Comprobar y completar el diseño responsive en dispositivos y tamaños reales.
6. Mejorar accesibilidad: foco de teclado, etiquetas, mensajes de error, contraste y navegación.
7. Optimizar el peso del logo.
8. Añadir pruebas funcionales y documentar sus resultados.

Estas son observaciones y propuestas de la revisión inicial, no cambios ya realizados.

## 5. Funcionalidades y trabajo de backend pendientes de verificar

En las issues del repositorio se identificaron tareas relacionadas con:

- Base de datos y modelos de datos.
- Gestión de usuarios.
- Tutores legales.
- Solicitudes de registro.
- Capacidad de aulas.
- Disponibilidad de profesores.

La existencia de estas tareas no demuestra que las funcionalidades estén implementadas. Su estado debe comprobarse en el código, issues y pruebas antes de actualizarlo.

## 6. Estado de pruebas

| Área | Estado conocido | Observaciones |
|---|---|---|
| Lectura de archivos frontend | Revisado estáticamente | Se leyeron los archivos de texto indicados. |
| Página principal en navegador | Pendiente | No se realizó prueba visual o funcional. |
| Formulario de login | Revisado estáticamente | No se probó en navegador ni contra un backend. |
| Autenticación real | No implementada en lo revisado | El JS informa de que la autenticación no está disponible. |
| Responsive | Pendiente de prueba | Solo se revisaron las reglas CSS. |
| Backend y base de datos | Pendiente de verificación | No se debe asumir su estado a partir de las issues. |

## 7. Registro de actividad y decisiones

### 2026-11-26 — Actualización del esquema SQL

- El usuario facilitó los nuevos `CREATE TABLE` de 17 tablas distintas; las definiciones repetidas de `areas` y `usuarios` se deduplicaron.
- Se actualizó `database/01_creacion.sql` en la rama `main` para reflejar el nuevo esquema y ordenar las tablas según sus dependencias.
- Se documentaron las diferencias respecto al esquema anterior, incluida la eliminación de `grupos`, la relación directa de sesiones/matrículas/listas de espera con cursos y los nuevos catálogos de estados.
- No se ejecutó el script en MySQL ni se modificó la base de datos alojada en AWS.
- Commit del archivo SQL: `16895dc3cbac4961561e0faa3a4411479ce37fb6`.
- **Estado:** SQL actualizado en GitHub; validación de ejecución y revisión de scripts dependientes pendientes.

### 2026-11-26 — Revisión inicial y creación del contexto

- Se revisó el README y la estructura general conocida del repositorio.
- Se inspeccionó el contenido de los archivos de texto del frontend enumerados anteriormente.
- Se documentaron las incidencias iniciales y las mejoras propuestas.
- Se aclaró que la revisión fue estática y que no equivale a una prueba en ejecución.
- Se establece este archivo como punto central de contexto y seguimiento del proyecto.

## 8. Plantilla para futuras actualizaciones

Añadir una nueva entrada al principio de esta sección cada vez que haya una sesión de trabajo relevante:

### AAAA-MM-DD — Título de la sesión

- **Conversación/decisiones:** resumen de requisitos, dudas resueltas y decisiones acordadas.
- **Archivos revisados:** rutas de los archivos consultados.
- **Archivos modificados:** rutas y resumen de los cambios.
- **Pruebas realizadas:** pasos, entorno y resultado verificable.
- **Estado:** implementado / revisado estáticamente / probado / pendiente.
- **Documentación actualizada:** documentos creados o modificados.
- **Pendiente:** tareas siguientes, bloqueos y cuestiones abiertas.


## 9. Planificación hasta fin de curso

### 2026-11-26 — Creación de la planificación

- Se creó `docs/04-planificacion/planificacion.md`.
- La planificación propone 28 sesiones de 3 horas (84 horas en total), desde finales de noviembre de 2026 hasta junio de 2027, tomando junio como fecha provisional de fin de curso.
- Se divide el trabajo en organización y análisis, requisitos y diseño, datos y entorno, backend, usuarios y autenticación, funcionalidades de gestión, integración frontend/backend, calidad, seguridad, estabilización y entrega.
- Cada sesión reserva como orientación 2 horas para implementación, 30 minutos para pruebas y 30 minutos para documentación y seguimiento.
- Se incluyen hitos, criterios de cierre, prioridades para recortar alcance y una tabla de registro de sesiones.
- **Estado:** planificación creada y guardada en GitHub. Es una propuesta inicial; las tareas aún no están realizadas y el calendario debe ajustarse cuando se confirme la fecha exacta de entrega y el alcance definitivo.


## 10. Esquema actual de la base de datos

### 2026-11-26 — Recepción y actualización de los CREATE TABLE definitivos

- El usuario confirma que la base de datos existente utiliza **MySQL** y facilita las definiciones actuales de sus tablas.
- Se han recibido **17 tablas distintas**: `usuarios`, `roles`, `usuario_rol`, `areas`, `cursos`, `docente_curso`, `aulas`, `sesiones`, `matriculas`, `listas_espera`, `asistencias`, `comunicaciones`, `solicitudes_registro`, `estados_asistencia`, `estados_lista_espera`, `estados_matricula` y `estados_solicitud`.
- Las definiciones repetidas de `areas` y `usuarios` en los mensajes se han contado una sola vez.
- **Cambios estructurales respecto al anterior `database/01_creacion.sql`:**
  - Ya no existe la tabla `grupos` en el esquema nuevo.
  - `sesiones` se relaciona directamente con `cursos` mediante `curso_id` (antes la versión del archivo vinculaba sesiones a grupos).
  - `matriculas` y `listas_espera` se relacionan directamente con `usuarios` y `cursos), mediante `persona_id`, `curso_id` y `estado_id`.
  - `asistencias` se relaciona con `usuarios`, `sesiones` y `estados_asistencia`; ya no utiliza `matricula_id`.
  - Los estados de matrículas, listas de espera, asistencias y solicitudes se normalizan en tablas independientes, en lugar de ENUM en esas tablas.
  - `cursos` incorpora `asignatura` e `idioma`.  - Se incorporan `comunicaciones` y `solicitudes_registro`.
- **Archivo actualizado en GitHub:** `database/01_creacion.sql`. Se ha reemplazado su contenido con las 17 definiciones facilitadas, ordenadas para crear primero las tablas referenciadas por claves foráneas. Se conserva `USE campus_la_mar;`.- No se han copiado los valores actuales de `AUTO_INCREMENT` del volcado, porque son contadores de estado de la base de datos y no necesarios para definir la estructura inicial.
- **Revisión estática realizada:** se comprobó que las tablas referenciadas aparecen antes que las tablas dependientes en el script actualizado. No se ha ejecutado el SQL en MySQL ni se ha probado contra el servidor AWS.
- **Importante:** el archivo representa la estructura DDL facilitada por el usuario; no modifica automáticamente una base de datos ya existente. Para aplicar cambios a una BD con datos habría que preparar y revisar migraciones `ALTER TABLE`/migración de datos, no volver a ejecutar sin más el script de creación.
- **Estado:** archivo SQL actualizado en GitHub; ejecución y validación real en MySQL pendientes.
- **Siguiente paso recomendado:** contrastar `02_datos_pruebas.sql`, `03_consultas.sql` y el backend con los nuevos nombres de columnas y relaciones, especialmente los cambios de `grupos` a `cursos` y de `alumno_id/matricula_id` a `persona_id/estado_id`.

## 11. Infraestructura AWS comunicada por el usuario

### 2026-11-26 — Arquitectura de dos servidores

- El usuario confirma que el proyecto dispone de **dos servidores en AWS**:
  - **Servidor WEB:** aloja todo lo relacionado con la página web.
  - **Servidor BD:** aloja la base de datos y solo permite el acceso desde el servidor WEB.
- El flujo lógico conocido es: navegador/usuario → servidor WEB → servidor BD.
- La restricción de acceso descrita significa que la base de datos no está expuesta para acceso directo desde los clientes; las peticiones de la aplicación deben pasar por el servidor WEB.
- **Pendiente de verificar:** servicios y sistema operativo de cada instancia, motor y versión de base de datos, mecanismo de conexión entre servidores, reglas concretas de Security Groups/NACL/firewall, direccionamiento privado, puertos, TLS, gestión de credenciales, copias de seguridad y monitorización.
- No se ha inspeccionado la configuración real de AWS; el diagrama arquitectónico es conceptual y se basa en la descripción del usuario.
- **Implicación para el desarrollo:** configurar el backend en WEB para conectarse a BD mediante la red y permisos autorizados; no incluir credenciales de BD en el frontend ni permitir conexiones directas desde el navegador.
- **Estado:** arquitectura comunicada por el usuario; revisión técnica y pruebas de conectividad pendientes.


## 12. Motor de base de datos confirmado

### 2026-11-26 — Confirmación de MySQL

- El usuario confirma que el motor de base de datos del servidor BD de AWS es **MySQL**.
- Arquitectura tecnológica conocida:
  - Servidor WEB AWS: aplicación web y backend PHP.
  - Servidor BD AWS: MySQL.
  - El servidor WEB es el único origen autorizado, según lo comunicado, para acceder al servidor BD.
- **Orientación técnica para la integración:** utilizar PDO de PHP con el controlador `pdo_mysql`, consultas preparadas y credenciales protegidas en configuración del servidor/variables de entorno, nunca en el frontend ni en el repositorio.
- **Pendiente de verificar:** versión de MySQL, versión de PHP, disponibilidad de `pdo_mysql`, host privado/puerto, nombre de la base de datos, usuario y privilegios mínimos, TLS si aplica y conectividad desde WEB.
- No se han recibido credenciales ni se han realizado conexiones o pruebas contra AWS.
- **Estado:** motor MySQL confirmado por el usuario; integración técnica pendiente.


## 13. Herramientas de trabajo y acceso a los servidores

### 2026-11-26 — Entorno de administración confirmado

- El usuario confirma que actualmente:
  - Se conecta a la base de datos MySQL mediante **MySQL Workbench**.
  - Accede al servidor WEB mediante **VS Code con SSH**.
- Flujo habitual de trabajo conocido:
  - Edición y administración de archivos del sitio/backend en el servidor WEB a través de VS Code Remote SSH.
  - Administración y consulta del esquema/datos MySQL mediante MySQL Workbench.
  - GitHub se utiliza como repositorio del proyecto y documentación.
- **Pendiente de documentar/verificar:** si el repositorio local de Git está en el propio servidor WEB o en otra máquina; cómo se sincronizan los cambios entre VS Code/servidor y GitHub; si Workbench conecta a MySQL por túnel SSH, VPN o red privada; y qué entorno se usa para pruebas.
- **Buenas prácticas acordadas como orientación:** no guardar contraseñas ni claves SSH en el repositorio; no compartir secretos en el chat; exportar el esquema SQL sin datos personales ni credenciales cuando se vaya a revisar; mantener copias de seguridad antes de cambios de estructura o datos.
- **Estado:** herramientas comunicadas por el usuario; configuración exacta de conexiones y flujo Git aún pendiente de verificar.

## 14. Configuración de usuarios y túnel SSH para MySQL Workbench

### 2026-11-26 — Confirmación del usuario SSH y del mecanismo de conexión

- El usuario confirma que utiliza el usuario Linux **`ubuntu`** para conectarse por SSH al servidor WEB de AWS desde VS Code.
- El usuario confirma que utiliza **el mismo archivo de clave privada `.pem`** para:
  - Conectarse al servidor WEB mediante VS Code Remote SSH.
  - Configurar MySQL Workbench para establecer el túnel SSH hacia el servidor WEB.
- **Flujo de MySQL Workbench comunicado:** MySQL Workbench se ejecuta en el ordenador del usuario, autentica el salto SSH al servidor WEB mediante el usuario `ubuntu` y la clave `.pem`, y desde ese túnel alcanza el servidor MySQL del servidor BD.
- La autenticación SSH al servidor WEB y la autenticación de MySQL son independientes:
  - SSH: usuario Linux `ubuntu` + clave privada `.pem`.
  - MySQL: usuario MySQL + contraseña propios.
- El servidor WEB actúa como salto/intermediario SSH para el túnel; el servidor BD no necesita exponerse directamente a Internet para este flujo.
- **No se ha confirmado** el nombre del usuario MySQL, host/puerto configurados en Workbench, puerto local del túnel, ni los valores exactos de la configuración SSH.
- El usuario comenta que suele tener problemas de conexión por confusión entre usuarios. Se acuerda identificar y ordenar las cuentas y permisos antes de modificar configuraciones.
- **Seguridad:** no solicitar ni almacenar en GitHub la clave `.pem`, contraseñas, claves privadas ni otros secretos. Para diagnosticar, pedir únicamente nombres de usuario, mensajes de error redactados y parámetros no sensibles.
- **Estado:** usuario SSH `ubuntu` y reutilización de la misma clave `.pem` confirmados por el usuario; túnel descrito por el usuario; conexión y permisos no probados ni auditados en esta sesión.
- **Siguiente paso:** identificar el usuario MySQL usado en Workbench y, si persisten los fallos, revisar los campos de conexión y el mensaje de error sin compartir credenciales.


## 15. Direcciones y usuario MySQL comunicados

### 2026-11-26 — Datos concretos de conexión aportados por el usuario

- **Servidor WEB (AWS EC2):**
  - Usuario SSH: `ubuntu`.
  - Autenticación: clave privada `.pem` (la misma que se utiliza en VS Code Remote SSH y en el túnel SSH de MySQL Workbench).
  - Dirección: IP pública de la instancia.
  - **Incidencia:** el usuario indica que la IP pública debe cambiarse/actualizarse cada vez que la máquina vuelve a iniciarse. Esto es compatible con el comportamiento de una IPv4 pública autoasignada cuando una instancia EC2 se detiene y se vuelve a iniciar; no se ha comprobado el ciclo exacto de la instancia ni su configuración de red.
- **Servidor BD (AWS EC2):**
  - IP privada comunicada: `172.31.30.194`.
  - Usuario MySQL utilizado: `campus_admin`.
  - Motor: MySQL.
  - El acceso se realiza a través del túnel SSH establecido por el servidor WEB.
- **Flujo de conexión conocido:** ordenador del usuario → SSH al servidor WEB (`ubuntu` + `.pem`) → túnel hacia la IP privada `172.31.30.194` → autenticación MySQL con `campus_admin`.
- **Distinción de identidades:** `ubuntu` es el usuario del sistema Linux para SSH; `campus_admin` es una cuenta de MySQL. No son el mismo usuario ni comparten necesariamente credenciales.
- **Mejora posible para la IP cambiante del WEB:** valorar asignar una **Elastic IP** a la instancia WEB o utilizar un nombre DNS estable. Antes de hacerlo, revisar la configuración de red y los costes vigentes de direcciones IPv4 públicas en AWS. No se ha asignado ni configurado ninguna Elastic IP.
- **Pendiente de verificar:** IP pública actual del WEB (no es necesario guardarla aquí), tipo de dirección pública asignada, si la instancia se detiene/inicia o solo se reinicia, configuración exacta de Workbench (host/puerto MySQL de destino y puerto local del túnel), reglas de Security Groups y permisos de `campus_admin`.
- **Seguridad:** no incluir aquí la IP pública si no es necesaria, ni contraseñas, contenido de la clave `.pem`, claves privadas o secretos. No cambiar usuarios, permisos ni reglas de AWS sin revisar antes la configuración y realizar copia/plan de reversión cuando corresponda.
- **Estado:** datos de conexión comunicados por el usuario; no se han realizado pruebas de conectividad ni cambios en AWS.
- **Siguiente paso:** comprobar si la instancia WEB se detiene y arranca (stop/start) o si solo se reinicia, y revisar de forma no sensible los campos de conexión de Workbench. Después se podrá decidir si conviene una Elastic IP.


## 16. Configuración SSH de VS Code y cambio de IP pública

### 2026-11-26 — El usuario comparte su configuración SSH
- El usuario confirma que la instancia WEB forma parte de un plan de estudios y debe **detenerse** cuando no la utiliza. Al volver a iniciarla, cambia la IP pública asignada automáticamente por AWS.
- Esto obliga actualmente a actualizar la IP pública del servidor WEB en los distintos lugares donde se utiliza para conectar, entre ellos VS Code y el túnel SSH de MySQL Workbench.- El usuario comparte esta entrada de su archivo de configuración SSH de VS Code (se omite la IP concreta y la ruta local de la clave por no ser necesarias para la documentación):
  ```sshconfig
  Host campus-aws
      HostName <IP_PUBLICA_ACTUAL_DEL_WEB>      User ubuntu
      IdentityFile <RUTA_LOCAL_A_LA_CLAVE_PEM>
  ```
- El alias SSH `campus-aws` permite conectarse usando ese nombre desde VS Code; el valor que cambia es `HostName`.
- **Causa probable confirmada por el comportamiento descrito:** al detener y volver a iniciar una instancia EC2, una IPv4 pública autoasignada puede cambiar. Un simple reinicio del sistema operativo no suele liberar esa dirección; el cambio descrito corresponde al ciclo stop/start de EC2.
- **Solución a valorar:** asignar una **Elastic IP** a la instancia WEB y utilizarla en `HostName` y en la configuración SSH de MySQL Workbench. La Elastic IP permanece asociada a la instancia aunque se detenga y vuelva a arrancar, siempre que se mantenga la asociación.
- **Consideración de coste:** las direcciones IPv4 públicas de AWS pueden generar cargos según la tarifa vigente y el uso. Antes de asignar una Elastic IP, revisar la página de precios de Amazon VPC/EC2 Public IPv4 y las condiciones del plan educativo. No se ha asignado ni solicitado ninguna dirección.
- **Alternativa:** utilizar un nombre DNS estable actualizado automáticamente cuando cambie la IP, aunque requiere configurar y mantener un mecanismo de actualización dinámica; para este proyecto puede ser más complejo que una Elastic IP.
- **Estado:** configuración SSH revisada a partir del fragmento proporcionado; no se ha accedido a AWS ni se ha cambiado ninguna configuración.
- **Pendiente:** revisar si el plan educativo permite Elastic IP y qué coste tendría; después decidir si se asigna una o se mantiene el procedimiento manual. Si se elige Elastic IP, actualizar una sola vez la configuración de VS Code y el host SSH de Workbench para usar la dirección fija.
- **Seguridad y privacidad:** no guardar en el repositorio la clave privada, su contenido, ni rutas locales del ordenador. La IP pública puede omitirse del contexto porque es un dato operativo que puede cambiar.


## 17. Datos actuales de prueba de MySQL

### 2026-11-26 — El usuario comparte los registros actuales de las tablas

- El usuario facilita los resultados de consulta de las tablas de MySQL. Indica que las tablas que no aparecen en el mensaje no tienen registros.
- Se han compartido datos de **15 tablas**; las tablas sin registros son `comunicaciones` y `solicitudes_registro`.
- **Volumen de datos comunicado:**
  | Tabla | Registros |
  |---|---:|
  | `usuarios` | 6 |
  | `roles` | 3 |
  | `usuario_rol` | 6 |
  | `areas` | 2 |
  | `cursos` | 3 |
  | `docente_curso` | 3 |
  | `aulas` | 2 |
  | `sesiones` | 4 |
  | `matriculas` | 3 |
  | `listas_espera` | 1 |
  | `asistencias` | 3 |
  | `estados_asistencia` | 4 |
  | `estados_lista_espera` | 3 |
  | `estados_matricula` | 3 |
  | `estados_solicitud` | 3 |
  | `comunicaciones` | 0 |
  | `solicitudes_registro` | 0 |
- **Usuarios y roles:** hay tres alumnos activos (IDs 1, 2 y 3), dos docentes activos (IDs 4 y 5) y un usuario pendiente (ID 6), al que también se le ha asignado el rol alumno. Los roles existentes son administrador, docente y alumno. Ningún usuario tiene actualmente asignado el rol administrador.
- **Áreas:** Informática y Administración.
- **Cursos:**
  - DAW101, Introducción al Desarrollo Web: presencial, 120 horas, 2 plazas máximas, estado `abierto`, área Informática.
  - SIS201, Administración de Sistemas: online, 100 horas, 3 plazas máximas, estado `abierto`, área Informática.
  - ADM101, Gestión Administrativa: presencial, 80 horas, 2 plazas máximas, estado `abierto`, área Administración.
- **Docentes:** el usuario 4 está asignado a DAW101 y SIS201; el usuario 5 está asignado a ADM101.
- **Aulas y sesiones:** hay dos aulas (capacidades 20 y 25) y cuatro sesiones. DAW101 tiene dos sesiones en el aula 1; SIS201 tiene una sesión con `aula_id = NULL` (coherente con su modalidad online); ADM101 tiene una sesión en el aula 2.
- **Matrículas:** hay tres registros: usuarios 1 y 2 en DAW101, y usuario 3 en SIS201. Los tres utilizan el estado de matrícula ID 1 (`Activa`).
- **Lista de espera:** el usuario 6 figura en DAW101 con estado ID 1 (`En espera`).
- **Asistencias:** usuario 1 figura como Presente en la sesión 1; usuario 2 como Falta en esa misma sesión; usuario 3 figura como Justificado en la sesión 3.
- **Catálogos de estados recibidos:**
  - Asistencia: 1 Presente, 2 Retraso, 3 Falta, 4 Justificado.
  - Lista de espera: 1 En espera, 2 Matriculado, 3 Cancelado.
  - Matrícula: 1 Activa, 2 Cancelada, 3 Finalizada.
  - Solicitud: 1 En espera, 2 Aceptada, 3 Rechazada.
- **Observaciones y cuestiones a revisar (no son cambios realizados):**
  1. DAW101 tiene 2 matrículas activas para 2 plazas máximas y además 1 persona en lista de espera, pero el curso sigue con estado `abierto`. Hay que definir si el estado debe pasar automáticamente a `completo` al alcanzar el límite y cómo debe gestionarse una plaza liberada.
  2. El usuario 6 está en estado `pendiente`, tiene rol alumno y aparece en la lista de espera, pero no hay registros en `solicitudes_registro`. Confirmar si el flujo de alta debe crear obligatoriamente una solicitud y en qué momento se asigna el rol.
  3. Existe el rol administrador, pero no hay ninguna relación en `usuario_rol` que lo asigne a un usuario. Confirmar si falta crear/asignar la cuenta administradora de pruebas.
  4. No hay comunicaciones ni solicitudes de registro cargadas; si esas funcionalidades se van a probar, habrá que preparar datos de prueba.
  5. Comprobar que las restricciones de capacidad se aplican también en la lógica del backend y no solo mediante el campo `plazas_maximas`.
- Los valores de correo, documento de identidad y hashes facilitados son datos de prueba anonimizados/placeholder según el formato compartido; no se copian aquí individualmente.
- **Limitación:** este análisis se basa en los resultados que ha pegado el usuario. No se ha ejecutado ninguna consulta en MySQL, ni se ha accedido al servidor AWS, ni se han modificado los datos.
- **Estado:** datos actuales comunicados por el usuario y revisión lógica inicial realizada; reglas de negocio y pruebas de integridad pendientes.
- **Siguiente paso recomendado:** acordar las reglas de negocio de plazas, estado de curso y registro de usuarios antes de implementar el backend que gestione matrículas y listas de espera.


## 18. Documentación de clase en `docs/`

### 2026-11-26 — El usuario aclara dónde está el material trabajado en clase

- El usuario indica que dentro de `docs/`, organizado en carpetas, se encuentra la información y documentación tratada en clase.
- **Criterio de trabajo acordado:** utilizar esa documentación como referencia funcional y académica prioritaria antes de tomar decisiones de diseño o implementar funcionalidades. Contrastar sus requisitos y decisiones con el esquema MySQL, los datos existentes y el código real.
- No asumir requisitos ni reglas de negocio que no estén respaldados por la documentación o confirmados por el usuario.
- **Pendiente:** revisar el contenido de las carpetas y documentos concretos de `docs/` conforme se aborden las distintas partes del proyecto; no se ha realizado una auditoría completa de esa documentación en esta conversación.


## 19. Auditoría de la documentación de clase en `docs/`

### 2026-11-26 — Revisión completa de las carpetas de documentación

- Se ha recorrido la carpeta `docs/` de la rama `main` y se han localizado **6 documentos Markdown**, sin otros archivos dentro de las cuatro carpetas revisadas:
  - `docs/01-analisis/entrevista.md`
  - `docs/02-requisitos/requisitos.md`
  - `docs/02-requisitos/historias-usuario.md`
  - `docs/03-diseño/modelo-datos.md`
  - `docs/03-diseño/modelo-logico.md`
  - `docs/04-planificacion/planificacion.md`
- Se han leído los seis documentos completos. Esta revisión es documental; no se ha modificado ningún requisito, modelo ni código del proyecto.
- **Criterio acordado:** la entrevista, requisitos, historias de usuario y modelos de datos son la referencia funcional y académica para implementar Campus La Mar. Antes de programar una funcionalidad, contrastar sus requisitos con estos documentos, el esquema MySQL vigente, los datos de prueba y el código existente.

### Resumen de decisiones funcionales encontradas
- Consulta pública de la oferta formativa sin iniciar sesión.
- Una única cuenta por persona y posibilidad de asignar varios roles.
- Roles previstos: alumno, profesor y Secretaría/Administrador (un mismo perfil).
- DNI/NIE obligatorio y único; fecha completa de nacimiento almacenada.- Registro mediante solicitud revisada por Secretaría; aceptación o rechazo antes de habilitar las funciones de la cuenta.
- Solicitud de matrícula por parte del alumno y revisión por Secretaría.
- Cursos con plazas limitadas; lista de espera ordenada estrictamente por llegada y asignación automática de la primera plaza cuando se libera una.
- Si un grupo presencial no alcanza el mínimo de 8 alumnos, se aplaza a otra convocatoria; las inscripciones se conservan para la siguiente fecha. Esta regla aparece en la entrevista.
- Cada curso corresponde a una única asignatura o actividad.
- Los horarios los introduce manualmente la organización; el sistema debe detectar conflictos de aulas, alumnos y profesores en actividades presenciales.
- La entrevista indica cuatro aulas físicas, aproximadamente de 25 plazas cada una.
- Los profesores registran asistencia en sesiones presenciales. Si un alumno supera un umbral de ausencias, debe avisarse a Secretaría, pero el número exacto está pendiente de definir.
- La formación online se controla mediante cuestionarios y calificaciones, no con el mismo sistema de asistencia presencial. Los profesores introducen calificaciones.
- El centro puede emitir certificados de finalización.
- Los menores de edad deben disponer de representante legal.
- Centro interno de comunicaciones/notificaciones. No se almacena estado de lectura.
- Debe existir un registro de acciones, especialmente operaciones críticas; su estructura está pendiente de definir.
- La aplicación tendrá inicialmente un idioma, pero cada curso almacena su idioma de enseñanza.
- Los perfiles se desactivan y reactivan, no se eliminan definitivamente; se conserva el historial.
- Requisitos no funcionales: seguridad y autorización en servidor, hash seguro de contraseñas, privacidad por rol, usabilidad, accesibilidad, diseño adaptable, integridad de datos y mantenibilidad.

### Historias de usuario localizadas

- El documento `historias-usuario.md` contiene 20 historias:
  - HU01 consulta pública de oferta.
  - HU02-HU07 funciones del alumno: cursos, solicitar matrícula, consultar matrículas, horarios, asistencia y comunicaciones.
  - HU08-HU11 funciones del profesor: cursos impartidos, sesiones, registrar asistencia e introducir calificaciones.
  - HU12-HU20 funciones de Secretaría/Administrador: cursos, usuarios, roles, solicitudes de registro, matrículas, lista de espera, horarios/aulas, información académica y comunicaciones.
- Las historias de usuario no detallan todavía todos los criterios de aceptación de las reglas de negocio (por ejemplo, asignación automática de lista de espera, umbral de faltas o aplazamiento por mínimo de alumnos); para esos casos prevalece la entrevista y los requisitos mientras no se amplíen las historias.

### Contraste inicial entre documentación y esquema MySQL actual

- El esquema físico actual tiene 17 tablas: `usuarios`, `roles`, `usuario_rol`, `areas`, `cursos`, `docente_curso`, `aulas`, `sesiones`, `matriculas`, `listas_espera`, `asistencias`, `comunicaciones`, `solicitudes_registro` y cuatro tablas de estados.
- El modelo conceptual/lógico usa nombres genéricos o anteriores como `PERSONA`, `PERSONA_ROL`, `CURSO`, `CURSO_PROFESOR`, `MATRICULA`, etc. El esquema físico usa `usuarios`, `usuario_rol`, `cursos`, `docente_curso`, `matriculas`, etc. Son diferencias de nomenclatura que deben mapearse explícitamente; no asumir que son tablas distintas.
- El esquema físico incluye campos que no están detallados de la misma manera en el modelo lógico: por ejemplo, `usuarios.email`, `telefono`, `password_hash`, `estado`; `cursos.codigo`, `contenidos`, `plazas_maximas`, `estado`, `area_id`, `asignatura`, `idioma`; y `aulas.tipo` y `bloqueada`.
- El modelo lógico propone `PERSONA.Estado` como booleano activo/inactivo, mientras que la tabla física `usuarios` usa estados `pendiente`, `activo` y `rechazado`. Además, la entrevista exige poder desactivar y reactivar perfiles. Hay que aclarar cómo representar la desactivación sin confundirla con el rechazo de una solicitud de alta.
- La entrevista exige representante legal para menores, pero no existe una tabla o relación de tutores/representantes legales en las 17 tablas físicas actuales.
- La formación online requiere cuestionarios y calificaciones asociados al perfil del alumno, pero no existen tablas físicas de cuestionarios, intentos o calificaciones en el esquema actual.
- La entrevista contempla certificados de finalización y registro de acciones/auditoría, pero no se identifican entidades físicas para certificados ni auditoría.
- La entrevista establece aplazamiento de cursos presenciales cuando no se llega a 8 alumnos y conservación automática de inscripciones para la siguiente convocatoria. El esquema actual no contiene un mínimo de alumnos ni una entidad/relación explícita de convocatorias o aplazamientos.
- La entrevista dice que hay cuatro aulas físicas; en los datos de prueba compartidos solo aparecen dos registros de aula. Esto puede ser simplemente que aún no se han cargado las otras dos, no demuestra una carencia del esquema.
- El modelo de datos conceptual describe los estados iniciales de asistencia como Presente, Retraso y Falta; los datos actuales incluyen además Justificado, lo cual amplía el catálogo y no supone por sí solo un problema.
- El modelo conceptual menciona una comunicación asociada a una persona concreta y el esquema físico actual lo implementa mediante `comunicaciones.persona_id`, coherente con esa relación.
- El requisito de no almacenar estado de lectura es coherente con la estructura actual de `comunicaciones`, que no incluye un campo de lectura.
- Las restricciones de no solapar horarios de alumnos/profesores y no duplicar el uso de aulas necesitan lógica de validación adicional; las claves foráneas y restricciones actuales no garantizan por sí solas todas esas reglas.

### Planificación revisada

- `planificacion.md` propone 28 sesiones de 3 horas (84 horas), con dos horas orientativas de implementación, 30 minutos de pruebas y 30 minutos de documentación.
- La planificación reserva sesiones iniciales para revisar la base de datos existente y contrastarla con requisitos, y fases posteriores para backend, usuarios/autenticación, dominio, gestión académica, integración, pruebas, seguridad y entrega.
- Junio de 2027 figura como horizonte provisional, pendiente de confirmar la fecha real de entrega.
- La planificación es una propuesta; no marca como realizadas las tareas que todavía no se han implementado o probado.

### Cuestiones funcionales/técnicas que quedan pendientes de decisión

1. Cómo modelar tutores/representantes legales y la relación con menores.
2. Si el alcance de la primera entrega incluye cuestionarios, intentos y calificaciones online.
3. Cómo representar certificados y registro de acciones críticas.
4. Cómo modelar convocatorias, aplazamientos y conservación de inscripciones al no alcanzar 8 alumnos.
5. Definir el umbral de ausencias que genera aviso a Secretaría.
6. Diferenciar claramente estado de cuenta (pendiente/activo/rechazado) de desactivación temporal de un perfil.
7. Definir si el estado del curso `completo` se actualiza al alcanzar las plazas máximas y cómo se reactiva cuando hay una baja.
8. Concretar las validaciones de solapamiento de alumnos, profesores y aulas, incluyendo qué se considera sesión presencial.
9. Confirmar si las dos aulas que faltan en los datos de prueba se cargarán más adelante.
10. Determinar qué funcionalidades entran en la primera versión si las 84 horas no permiten abordar todo el alcance.

- **Estado:** los seis documentos de `docs/` han sido leídos; se ha realizado un primer contraste documental con el esquema físico y los datos de prueba conocidos. No se han modificado los documentos de clase ni el esquema MySQL.
- **Siguiente paso recomendado:** priorizar y resolver las diferencias de modelo antes de implementar los módulos afectados, empezando por tutores legales, estados de usuario, matrícula/lista de espera y alcance de formación online.


## 20. Decisión sobre la aprobación de cuentas por Secretaría

### 2026-11-26 — Confirmación del flujo de alta de usuarios

- El usuario confirma que le gusta y acepta que **Secretaría tenga que aprobar las cuentas nuevas** antes de que puedan utilizar las funciones de alumno.
- Flujo acordado:
  1. Una persona puede enviar el formulario de registro desde la web.
  2. La cuenta queda en estado `pendiente`.
  3. Secretaría revisa la solicitud de registro.
  4. Secretaría puede aceptar o rechazar la solicitud.
  5. Si se acepta, la cuenta pasa a estado `activo` y el usuario puede iniciar sesión y utilizar las funciones autorizadas por sus roles.
  6. Si se rechaza, no se permite el acceso como usuario activo.
- **Decisión importante:** la aprobación de la cuenta y la aprobación de una matrícula son procesos independientes. Una cuenta aprobada no concede automáticamente plaza en ningún curso. El alumno deberá solicitar matrícula y Secretaría deberá resolver esa solicitud según las plazas disponibles y las reglas de matrícula/lista de espera.
- **Relación con el esquema actual:** las tablas `usuarios`, `solicitudes_registro` y `estados_solicitud` permiten representar parte de este flujo. Antes de implementar, hay que revisar la coherencia entre el estado de `usuarios` y el estado de `solicitudes_registro`, cuándo se asigna el rol de alumno y cómo se evita que una cuenta pendiente o rechazada pueda autenticarse o acceder a rutas protegidas.
- **Seguridad:** la restricción debe aplicarse en el backend y en cada ruta/acción protegida; ocultar enlaces o botones en el frontend no es suficiente.
- **Estado:** decisión funcional acordada por el usuario; todavía no implementada ni probada. No se ha modificado el código ni la base de datos.
- **Siguiente paso:** revisar los formularios y el backend existentes, y diseñar el flujo de registro, revisión de Secretaría, autenticación y autorización antes de programarlo.


## 21. Estrategia de ramas Git

### 2026-11-26 — Flujo de trabajo acordado con `develop`

- El usuario establece que el trabajo de desarrollo de Campus La Mar se realizará sobre la rama **`develop`**, no directamente sobre `main`.
- Las tareas se desarrollarán en **ramas secundarias creadas a partir de `develop`** (por ejemplo, `feature/registro-usuarios`, `feature/autenticacion` o `fix/...`).
- Flujo previsto:
  1. Mantener `develop` como rama de integración del trabajo en curso.
  2. Crear una rama específica desde la última versión de `develop` para cada funcionalidad, mejora o corrección.
  3. Realizar commits en esa rama secundaria.
  4. Integrar la rama secundaria de vuelta en `develop` mediante merge o pull request tras revisar y probar los cambios.  5. Integrar en `main` únicamente versiones estables cuando corresponda.
- No se deben desarrollar funcionalidades directamente en `main`.
- **Pendiente de verificar antes del primer cambio:** comprobar si `develop` ya existe en GitHub y cuál es su estado respecto a `main`. Si no existe, habrá que crearla desde la base acordada, sin alterar ni sobrescribir el trabajo existente.
- **Estado:** estrategia de ramas acordada; no se ha creado ni cambiado ninguna rama en esta actualización.

### 2026-11-26 — Confirmación de la rama `develop`

- El usuario confirma que la rama **`develop` ya existe** en el repositorio.
- Se mantiene el flujo acordado: crear ramas secundarias desde `develop`, trabajar en ellas e integrarlas de vuelta en `develop`; reservar `main` para versiones estables.- Antes de cada tarea se comprobará el estado/actualización de `develop` y de la rama de trabajo correspondiente.
- **Estado:** existencia de `develop` confirmada por el usuario. No se ha modificado ninguna rama ni código en esta actualización.


## 22. Ubicación del archivo de contexto en Git

### 2026-12-02 — `contexto.md` se mantiene exclusivamente en `main`

- El usuario establece que el archivo **`contexto.md` debe modificarse únicamente en la rama `main`**, para poder consultar siempre desde esa rama el contexto y el historial actualizado.
- Regla operativa:
  - Las actualizaciones de `contexto.md` se realizan directamente en `main`, mediante commits específicos y descriptivos.
  - No se modifica ni se copia este archivo a `develop` ni a las ramas secundarias de trabajo.
  - El código y la documentación técnica/funcional asociada a cada tarea se desarrollan en una rama secundaria creada desde `develop` y se integran después en `develop`.
  - `main` conserva así el registro central y actualizado del contexto, mientras que `develop` y sus ramas contienen el trabajo de desarrollo.
- Esta regla complementa la estrategia de ramas ya acordada: `main` para contexto y versiones estables; `develop` para integración del desarrollo; ramas `feature/*` y `fix/*` para tareas concretas.
- **Estado:** regla acordada y documentada en esta misma actualización. No se han modificado ramas de desarrollo ni código de la aplicación.


## 23. Revisión de la planificación semanal

### 2026-12-10 — Consulta del calendario de trabajo

- El usuario pregunta si existe una planificación de lo que se debe realizar cada semana.
- Se revisa `docs/04-planificacion/planificacion.md` en la rama `main`.
- Se confirma que existe una planificación de **28 sesiones de 3 horas (84 horas)**, con horizonte provisional hasta junio de 2027.
- La planificación distribuye el trabajo en: organización y análisis (semanas 1-4), revisión de la BD existente (5-6), entorno y backend (7-9), usuarios y autenticación (10-12), dominio/alumnos/tutores/solicitudes (13-15), gestión académica (16-17), integración y frontend (18-21), pruebas y calidad (22-24), seguridad (25), estabilización (26), documentación (27) y entrega (28).
- La dedicación orientativa por sesión es de 2 horas de trabajo, 30 minutos de pruebas y 30 minutos de documentación/seguimiento.
- **Estado de avance:** el documento contiene el plan y un registro inicial de sesiones pendientes. En esta conversación no se ha confirmado qué sesiones se han completado ni el tiempo realmente dedicado; no se marca ninguna sesión como realizada por suposición.
- **Próximo paso:** determinar qué sesiones o tareas se han completado desde la creación del plan y ajustar el calendario a la fecha actual, manteniendo las 28 sesiones como referencia flexible y sin imponer semanas naturales si no ha habido disponibilidad.
- No se modifica la planificación semanal en esta actualización; solo se consulta y se registra su estado conocido.

## 24. Seguimiento semanal del proyecto

### 2026-12-10 — Inicio del diario semanal

- El usuario acuerda separar la planificación prevista del registro del trabajo realmente realizado.
- Se mantiene `docs/04-planificacion/planificacion.md` como documento maestro de las 28 sesiones.
- Se establece un archivo Markdown por semana dentro de `docs/04-planificacion/`, con objetivos, registro de trabajo por fecha, decisiones, incidencias, estado, próximos pasos y resumen final.
- Se crea `docs/04-planificacion/semana-50-2026.md` para el periodo del 7 al 13 de diciembre de 2026.
- El registro comienza el jueves 10-12-2026. Se anotan la revisión de la planificación, el acuerdo sobre el sistema de seguimiento y la creación del diario semanal.
- No se marcan sesiones anteriores como completadas, porque su realización no se ha confirmado.
- En el momento de crear el registro no se han realizado cambios de código ni de base de datos, ni se han ejecutado pruebas técnicas.
- **Estado:** sistema de seguimiento semanal creado en `main`; semana 50 en curso. El diario se actualizará conforme avance el trabajo.

## 25. Primera inspección del repositorio para iniciar el desarrollo

### 2026-12-10 — Revisión de ramas y estructura versionada

- Se consultan las ramas del repositorio: existen `main` y `develop`. La cabeza de `develop` observada es `796addac6b9153e3177ba77d170577fedcd0bda7`.
- Se inspecciona el árbol recursivo de `develop`. Contiene README, scripts SQL, documentación de análisis/requisitos/diseño y frontend PHP/CSS/JavaScript.
- En el árbol consultado de `develop` no aparece una carpeta de backend ni archivos identificables de conexión a BD o autenticación. Esta observación se limita al contenido versionado en GitHub: no permite concluir que no exista código adicional en el servidor WEB o en el entorno local.
- El esquema SQL y el frontend sí están versionados en `develop`.
- No se crea ninguna rama, no se modifica código ni se ejecutan pruebas en esta revisión.
- **Conclusión y siguiente paso:** antes de iniciar una funcionalidad, localizar el backend que se utiliza actualmente (si existe fuera del repositorio) y revisar su estructura. Se debe confirmar con el usuario si está en el servidor WEB o en otra ubicación, para evitar duplicar trabajo o sobrescribir archivos no versionados.
- **Estado:** revisión estructural de GitHub realizada; backend y estado real del servidor WEB pendientes de verificar.

## 26. Ubicación del proyecto en el servidor WEB y separación frontend/backend

### 2026-12-10 — Confirmación de la ruta de trabajo y decisión de arquitectura

- El usuario confirma que el proyecto se encuentra en el servidor Ubuntu WEB, en la ruta absoluta **`/var/www/html/campus-la-mar`**.
- El usuario accede a los archivos del servidor mediante **VS Code Remote SSH**. Esta es la carpeta del proyecto que debe abrirse en VS Code cuando se conecte al servidor.
- Se corrige la suposición anterior de que el repositorio pudiera estar clonado en `/home/ubuntu/Campus-La-Mar-Josep`: esa ruta no está confirmada y no debe utilizarse como referencia.
- El usuario decide mantener **frontend y backend separados** dentro del proyecto. La organización propuesta es orientativa; todavía no se han creado carpetas ni archivos nuevos.
- No se ha inspeccionado el contenido actual de `/var/www/html/campus-la-mar` ni se han realizado cambios en el servidor.
- **Estado:** ruta del proyecto confirmada por el usuario; separación frontend/backend acordada; estructura física y estado de Git en el servidor pendientes de inspección.
- **Próximo paso:** cuando se vaya a comenzar la implementación, revisar la estructura existente en esa ruta y el estado del repositorio antes de crear la rama de trabajo o modificar archivos.



## 27. Inspección de la estructura del proyecto en el servidor WEB

### 2026-12-10 — Estructura comunicada por el usuario y contraste con GitHub

- El usuario inspecciona mediante VS Code Remote SSH la carpeta del proyecto ubicada en `/var/www/html/campus-la-mar`.
- Según la estructura que comunica, en la raíz de esa carpeta aparecen:
  - `components/header.php` y `components/footer.php`.
  - `css/styles.css`.
  - `img/logo.png`.
  - `js/script.js`.
  - `index.php` y `login.php`.
- Se consultan en GitHub (rama `main`) los archivos `frontend/index.php`, `frontend/login.php`, `frontend/components/header.php`, `frontend/components/footer.php`, `frontend/css/styles.css` y `frontend/js/script.js`. Su contenido coincide con la descripción funcional ya documentada: página principal y formulario de acceso sin autenticación real; JavaScript de validación básica.
- **Discrepancia de rutas pendiente de aclarar:** en GitHub los archivos están versionados bajo `frontend/`, mientras que la estructura comunicada para `/var/www/html/campus-la-mar` los sitúa directamente en la raíz de la carpeta del proyecto. No se ha comprobado si el servidor contiene una copia desplegada de `frontend/`, si se ha copiado su contenido a la raíz o si existe otra configuración de publicación.
- No se ha inspeccionado directamente el sistema de archivos del servidor mediante terminal ni se ha consultado su estado Git. La estructura del servidor se registra como información comunicada por el usuario; la de GitHub se ha verificado leyendo los archivos de la rama `main`.
- No aparece una carpeta `backend/` en los archivos consultados de GitHub. Esto no descarta que exista contenido no versionado en el servidor.
- No se modifica código, configuración del servidor ni base de datos. No se crea ninguna rama y no se ejecutan pruebas.
- **Estado:** estructura comunicada del servidor registrada; archivos frontend de GitHub revisados estáticamente; diferencia de rutas y estado Git del servidor pendientes de comprobar.
- **Siguiente paso:** aclarar la diferencia entre la raíz del servidor y la carpeta `frontend/` versionada antes de crear la estructura del backend o mover archivos.


## 28. Aclaración sobre la estructura del frontend en el servidor WEB

### 2026-12-10 — El servidor no contiene una carpeta `frontend/`

- El usuario aclara expresamente que dentro de `/var/www/html/campus-la-mar` no existe una carpeta llamada `frontend/`.
- La estructura descrita del servidor tiene `components/`, `css/`, `img/`, `js/`, `index.php` y `login.php` directamente en la raíz de `campus-la-mar`.
- En GitHub (rama `main`), los archivos equivalentes consultados se encuentran bajo `frontend/`.
- Queda confirmada una diferencia entre la organización versionada en GitHub y la estructura física descrita en el servidor. No se conoce todavía si el servidor tiene una copia desplegada, si el repositorio está clonado allí con otra organización, o si los archivos se copiaron manualmente.
- **No se debe** crear una carpeta `frontend/`, mover archivos, ejecutar `git pull`, hacer checkout ni cambiar configuración hasta conocer el estado Git y el contenido real de la carpeta del servidor.
- **Siguiente paso:** obtener desde el terminal remoto la salida de `pwd`, `git status --short --branch` y `ls -la` ejecutados desde `/var/www/html/campus-la-mar`. Esto permitirá confirmar si es un repositorio Git y si hay cambios locales.
- **Estado:** diferencia de estructura confirmada por el usuario; causa y estado de sincronización pendientes. Sin cambios en servidor, código o BD.

## 29. Organización física del frontend y backend en el servidor WEB

### 2026-12-10 — Separación de carpetas en Ubuntu y comprobación inicial del entorno

- Se aclara expresamente que **el servidor Ubuntu WEB no está vinculado al repositorio Git**. El repositorio de GitHub está vinculado al ordenador del usuario, desde el que se suben/consultan los archivos. No se debe asumir que el servidor tiene un clon Git ni ejecutar allí operaciones Git para sincronizarlo.
- El usuario reorganiza los archivos del sitio en el servidor para que el frontend quede dentro de **`/var/www/html/campus-la-mar/frontend/`**. El acceso web utilizado pasa a ser `http://IP/campus-la-mar/frontend/`.
- Se acuerda mantener el backend fuera del directorio público de Apache, en **`/var/www/campus-la-mar/backend/`**, separado de `/var/www/html`.
- El usuario crea y verifica estas carpetas vacías en el servidor:
  - `/var/www/campus-la-mar/backend/config/`
  - `/var/www/campus-la-mar/backend/controllers/`
  - `/var/www/campus-la-mar/backend/models/`
  - `/var/www/campus-la-mar/backend/services/`
- La estructura física conocida queda así:
  ```text
  /var/www/html/campus-la-mar/
  └── frontend/
      ├── components/
      ├── css/
      ├── img/
      ├── js/
      ├── index.php
      └── login.php

  /var/www/campus-la-mar/
  └── backend/
      ├── config/
      ├── controllers/
      ├── models/
      └── services/
  ```
- VS Code Remote SSH tuvo problemas de reconexión después de añadir la carpeta backend al espacio de trabajo. El usuario recuperó el acceso mediante una sesión SSH normal desde la terminal. Se dejó de utilizar el modo de depuración SSH `-vvv`, que mostraba mensajes `debug*` periódicos.
- Comprobaciones realizadas desde el servidor WEB el 10-12-2026:
  - PHP CLI: **8.5.4**.
  - Apache: **2.4.66 (Ubuntu)**.
  - `sudo apache2ctl -M | grep -i php`: devuelve `php_module (shared)`, por lo que Apache tiene cargado mod_php.
  - `php -m | grep -Ei 'mysqli|pdo_mysql'`: aparecen `mysqli` y `pdo_mysql`.
  - `nc -zv 172.31.30.194 3306`: devuelve `Connection to 172.31.30.194 3306 port [tcp/mysql] succeeded!`.
- Estas pruebas confirman que PHP está disponible en CLI, que Apache carga el módulo PHP, que están instaladas las extensiones MySQLi y PDO MySQL y que existe conectividad TCP desde WEB hasta el puerto 3306 de la BD privada.
- **Límites de las comprobaciones:** todavía no se ha probado una conexión autenticada a MySQL, no se han validado usuario/contraseña ni privilegios, no se ha ejecutado una conexión PDO desde PHP y no se ha probado un endpoint PHP desde el navegador después de la reorganización.
- No se han creado archivos PHP de backend, no se han configurado credenciales, no se han cambiado permisos ni configuración de Apache y no se ha modificado la base de datos.
- **Decisión de arquitectura:** el backend permanecerá fuera de `/var/www/html`, en `/var/www/campus-la-mar/backend`, para que sus archivos no sean directamente accesibles mediante URL. El frontend se comunicará con lógica PHP del backend en el servidor; el mecanismo concreto de comunicación y el punto de entrada seguro quedan pendientes de diseñar.
- **Siguiente paso:** comprobar el acceso autenticado al servidor MySQL sin compartir contraseñas en el chat y, posteriormente, preparar la configuración PDO con credenciales protegidas fuera del directorio público y del repositorio.
- **Estado:** estructura de carpetas creada y verificada; entorno PHP/Apache y extensiones comprobados; conectividad TCP con MySQL probada; autenticación MySQL y conexión PDO pendientes.


## 30. Autenticación MySQL desde el servidor WEB

### 2026-12-10 — Prueba de inicio de sesión con el cliente MySQL

- El usuario confirma que el cliente instalado en Ubuntu WEB informa: **MySQL 8.4.13**.
- Desde el servidor WEB se ejecuta `mysql -h 172.31.30.194 -P 3306 -u campus_admin -p` y el usuario confirma que ha conseguido conectarse.
- Esto verifica, además de la conectividad TCP ya comprobada, que el servidor MySQL acepta la autenticación de `campus_admin` desde el servidor WEB con la contraseña introducida de forma interactiva.
- La contraseña no se ha compartido en el chat ni se ha guardado en documentación.
- **Pendiente:** comprobar qué base de datos y privilegios están disponibles para la cuenta, y realizar una prueba de conexión desde PHP mediante PDO. La conexión del cliente MySQL no demuestra por sí sola que PDO esté configurado correctamente.
- No se han ejecutado consultas de modificación ni cambios en el esquema o los datos.
- **Estado:** autenticación MySQL desde WEB confirmada por el usuario; conexión PHP/PDO pendiente.
- **Siguiente paso:** realizar consultas exclusivamente de lectura para identificar la cuenta autenticada y la base de datos accesible; después preparar una prueba PDO segura sin mostrar ni registrar credenciales.


## 31. Comprobación de identidad y bases de datos visibles en MySQL

### 2026-12-10 — Consultas de solo lectura con campus_admin

- Desde la sesión MySQL abierta en el servidor WEB, el usuario ejecuta:
  - `SELECT CURRENT_USER(), VERSION();`
  - `SHOW DATABASES;`
- Resultado comunicado:
  - Usuario efectivo: `campus_admin@172.31.29.61`.
  - Versión del servidor MySQL: `8.4.13-0ubuntu0.26.04.2`.
  - Bases de datos visibles: `campus_la_mar`, `information_schema` y `performance_schema`.
- Se confirma que la cuenta autenticada corresponde al origen privado del servidor WEB y que `campus_la_mar` aparece entre las bases de datos visibles para esa cuenta.
- **Precisión:** que la base de datos aparezca en `SHOW DATABASES` no demuestra por sí solo todos los privilegios de lectura/escritura sobre sus tablas. No se han consultado tablas ni datos y el usuario indica que no desea mostrar el contenido completo de la BD; no es necesario para esta fase.
- No se han ejecutado operaciones de modificación ni se han compartido credenciales.
- **Estado:** identidad de la sesión, versión MySQL y visibilidad de `campus_la_mar` confirmadas; privilegios concretos y conexión PHP/PDO aún pendientes.
- **Siguiente paso:** preparar una prueba mínima de PDO desde PHP sin exponer la contraseña, evitando publicar credenciales, crear archivos de prueba dentro del directorio público o modificar datos.

### 2026-12-10 — Cierre de la sesión MySQL

- El usuario confirma que ha salido de la sesión interactiva del cliente MySQL.
- La prueba de autenticación y las consultas de solo lectura quedan cerradas sin cambios en la BD.
- Resultado consolidado: desde WEB se autentica `campus_admin`; la cuenta efectiva es `campus_admin@172.31.29.61`; MySQL informa de la versión `8.4.13-0ubuntu0.26.04.2`; `campus_la_mar` aparece entre las bases visibles.
- No se ha inspeccionado el contenido completo de la BD, ni es necesario para el siguiente paso.
- **Estado:** conectividad TCP y autenticación MySQL probadas; visibilidad de `campus_la_mar` confirmada. Privilegios concretos sobre tablas y conexión PHP/PDO pendientes.
- **Siguiente paso:** diseñar y ejecutar una prueba mínima de PDO desde PHP, con credenciales fuera del directorio público y del repositorio. Antes de crear archivos, acordar el procedimiento.

### 2026-12-10 — Configuración privada de credenciales MySQL

- Se crea en el servidor WEB el directorio `/var/www/campus-la-mar/config`, separado del document root de Apache y del repositorio Git.
- Se identifica que los procesos de Apache se ejecutan como `www-data` (con el proceso maestro como `root`).
- Se asigna al directorio `config` el propietario/grupo `root:www-data` y permisos `750`.
- Se crea `/var/www/campus-la-mar/config/database.php` con host privado `172.31.30.194`, puerto `3306`, base `campus_la_mar` y usuario `campus_admin`. El usuario introduce la contraseña directamente en el servidor; no se comparte en el chat ni se incorpora a GitHub.
- Se asigna al archivo `database.php` propietario/grupo `root:www-data` y permisos `640`. El usuario confirma que `ls -l` muestra `-rw-r-----` y grupo `www-data`.
- **Estado:** ubicación privada y permisos restrictivos de la configuración confirmados por el usuario. Todavía no se ha probado que PHP lea el archivo ni que PDO establezca conexión.
- **Siguiente paso:** comprobar permisos de recorrido de los directorios padre y preparar una prueba PDO temporal en una ubicación fuera del directorio público. No mostrar el contenido de `database.php`.
## 32. Configuración privada y prueba de conexión PDO

### 2026-12-10 — Verificación de permisos y conexión PHP/MySQL

- Se comprueban los directorios `/var/www/campus-la-mar`, `/var/www/campus-la-mar/backend` y `/var/www/campus-la-mar/config`.
- Resultados comunicados:
  - `/var/www/campus-la-mar`: propietario/grupo `root:root`, permisos `755`.
  - `/var/www/campus-la-mar/backend`: propietario/grupo `root:root`, permisos `755`.
  - `/var/www/campus-la-mar/config`: propietario/grupo `root:www-data`, permisos `750`.
- Los permisos permiten a `www-data` atravesar los directorios padre y acceder al directorio `config` por pertenencia al grupo, sin necesidad de modificar permisos.
- Se crea en `/var/www/campus-la-mar/backend/test_pdo.php` un script temporal que carga la configuración privada, construye el DSN PDO MySQL y ejecuta únicamente `SELECT 1`. No se coloca en el directorio público.
- El archivo temporal queda con propietario/grupo `root:www-data` y permisos `640` (`-rw-r-----`), confirmado por el usuario.
- El usuario ejecuta la prueba como el usuario de Apache mediante `sudo -u www-data php /var/www/campus-la-mar/backend/test_pdo.php` y confirma el resultado **`CONEXION PDO CORRECTA`**.
- **Resultado probado:** PHP, ejecutado como `www-data`, puede leer la configuración protegida y establecer una conexión PDO autenticada con MySQL en `campus_la_mar`; la consulta inocua `SELECT 1` devuelve el resultado esperado.
- No se han consultado tablas de negocio ni datos personales, ni se ha modificado el esquema o los registros de la base de datos. La contraseña no se ha compartido ni incorporado al repositorio.
- **Límite:** la prueba se ha realizado desde PHP CLI bajo `www-data`; todavía no se ha probado una petición HTTP real ni se ha implementado el punto de entrada definitivo del backend.
- **Estado:** configuración privada protegida y conexión PDO probada correctamente. El archivo `test_pdo.php` sigue siendo temporal y debe eliminarse tras cerrar la comprobación.
- **Siguiente paso:** eliminar el script temporal y, después, diseñar el punto de entrada seguro y el mecanismo de comunicación frontend/backend antes de implementar endpoints funcionales.

## 33. Punto de entrada del backend y publicación principal en Apache

### 2026-12-10 — Clase PDO, entrada del backend y acceso desde la IP pública

- El usuario confirma que se utilizará una solución básica con **PHP nativo y PDO**, sin framework.
- Se crea en el servidor WEB `/var/www/campus-la-mar/backend/config/Database.php`. La clase `Database` mantiene una conexión estática y su método `connect()` carga la configuración privada desde `/var/www/campus-la-mar/config/database.php`, construye el DSN MySQL y devuelve una instancia PDO.
- Se prueba la clase mediante PHP CLI como usuario `www-data`: `sudo -u www-data php -r 'require "/var/www/campus-la-mar/backend/config/Database.php"; Database::connect(); echo "CLASE DATABASE FUNCIONANDO CORRECTAMENTE\\n";'`. El usuario confirma el mensaje de éxito. **Resultado:** la clase carga la configuración protegida y establece conexión PDO con MySQL.
- Se crea `/var/www/campus-la-mar/backend/index.php` como punto de entrada inicial. Devuelve una respuesta JSON con estado `success` y mensaje informativo. Al revisar su contenido se detecta que faltaba el punto y coma final de `json_encode()`; el usuario lo corrige y `php -l /var/www/campus-la-mar/backend/index.php` devuelve `No syntax errors detected`.
- Se identifica que Apache utiliza `/var/www/html` como DocumentRoot y el VirtualHost `000-default.conf`. El usuario realiza una copia de seguridad en `/etc/apache2/sites-available/000-default.conf.bak`.
- Se cambia el DocumentRoot del VirtualHost a `/var/www/html/campus-la-mar/frontend` y se añade un bloque `<Directory>` para ese directorio con `Options -Indexes`, `AllowOverride All` y `Require all granted`. Tras corregir un error inicial en la línea `DocumentRoot`, el usuario confirma que Apache acepta la configuración, recarga el servicio y que al introducir únicamente la IP pública se muestra Campus La Mar.
- Se revisan los permisos del backend: directorio `/var/www/campus-la-mar/backend` con `root:root` y modo `755`; archivo `backend/index.php` con `root:root` y modo `644`. Estos permisos permiten que el proceso PHP de Apache lea el punto de entrada privado.
- Se crea el archivo puente público `/var/www/html/campus-la-mar/frontend/api.php`, cuyo contenido requiere mediante ruta absoluta `/var/www/campus-la-mar/backend/index.php`. El usuario confirma que `php -l /var/www/html/campus-la-mar/frontend/api.php` no detecta errores de sintaxis.
- **Arquitectura física actual comunicada y comprobada durante esta sesión:** frontend público en `/var/www/html/campus-la-mar/frontend/`; backend en `/var/www/campus-la-mar/backend/`; credenciales en `/var/www/campus-la-mar/config/database.php`, fuera del DocumentRoot y del repositorio.
- **Límites de las pruebas:** se ha probado la conexión PDO mediante CLI y la sintaxis PHP de los dos puntos de entrada; también se ha comprobado en navegador que la IP pública muestra el frontend. Todavía no se ha realizado una petición HTTP a `/api.php`, no se ha comprobado la respuesta JSON desde el navegador o mediante `curl`, y no se ha probado una llamada `fetch()` desde JavaScript. El endpoint actual es solo una respuesta JSON estática: aún no enruta acciones ni utiliza controladores.
- **Precaución de diseño:** el archivo puente público solo incluye el punto de entrada privado; no convierte por sí mismo el backend en una API completa ni establece autenticación/autorización. La ruta absoluta evita exponer la ubicación privada como URL, pero el endpoint público debe validar métodos, rutas y entradas conforme se implementen funcionalidades.
- **Estado:** clase PDO implementada y conexión probada; backend/index.php implementado y sintaxis revisada; api.php creado y sintaxis revisada; DocumentRoot de Apache cambiado y funcionamiento principal confirmado por el usuario; comunicación HTTP frontend-backend pendiente de prueba.
- **Siguiente paso:** probar por HTTP la ruta pública `/api.php` y verificar el JSON devuelto antes de conectar el JavaScript del frontend. No modificar AWS ni solicitar credenciales.


## 34. Prueba HTTP pública y corrección de la numeración semanal

### 2026-12-10 — Verificación externa del punto de entrada del backend

- El usuario confirma que al abrir desde su navegador la URL pública `http://IP_PUBLICA/api.php` se muestra correctamente la respuesta JSON:
  `{"status":"success","message":"Backend de Campus La Mar funcionando"}`.
- Junto con la prueba previa `curl -i http://localhost/api.php`, queda comprobado que la ruta pública responde tanto desde el propio servidor WEB como desde el navegador externo.
- La prueba acredita el recorrido navegador → Apache → `frontend/api.php` → `backend/index.php` y la devolución de JSON con HTTP 200 en la prueba local. No acredita todavía llamadas desde JavaScript mediante `fetch()`, rutas dinámicas, operaciones con datos, autenticación ni autorización.
- **Estado:** comunicación HTTP pública con el punto de entrada inicial probada y confirmada por el usuario; integración JavaScript y API funcional pendientes.

### 2026-12-10 — Corrección de la numeración del seguimiento semanal

- El usuario aclara que la numeración de semanas utilizada en la planificación del proyecto es una numeración propia del proyecto, no la numeración ISO del calendario.
- La semana que incluye el 18-11-2026 corresponde a la **semana 11** del proyecto. Por continuidad, el periodo 07-13 de diciembre de 2026 corresponde a la **semana 14**.
- Se corrige el error del registro anterior: el archivo semanal no debe llamarse `semana-50-2026.md`; su nombre correcto es `semana-14-2026.md`.
- En adelante, los diarios utilizarán la numeración de semanas del proyecto y no la numeración ISO. La planificación maestra deberá ser la referencia para mantener la correspondencia.


## 35. Integración inicial de JavaScript y corrección del diario semanal

### 2026-12-10 — Preparación de la llamada fetch y revisión de GitHub

- El usuario confirma que la ruta pública `/api.php` muestra correctamente el JSON esperado desde su navegador. Sumada a la prueba local con `curl -i http://localhost/api.php`, queda validada la comunicación HTTP del punto de entrada inicial desde el propio servidor y desde el exterior.
- El usuario corrige la numeración semanal: se utiliza el contador propio del proyecto, no el número ISO. La semana que incluye el 18-11-2026 es la semana 11; por continuidad, la semana del 07 al 13-12-2026 es la semana 14.
- La planificación maestra indica que las semanas son sesiones de trabajo del proyecto, no semanas naturales obligatorias; la correspondencia semanal indicada por el usuario se toma como referencia para los diarios.
- Se comprobó que `docs/04-planificacion/semana-50-2026.md` no existe en la rama `main` consultada. Se utilizará el nombre correcto `docs/04-planificacion/semana-14-2026.md` para el registro de esta semana.
- Se revisaron en GitHub, tanto en `main` como en `develop`, `frontend/js/script.js` y `frontend/login.php`. Ambos archivos tienen el mismo contenido en las dos ramas. El JavaScript actual solo valida campos del formulario de login y no realiza llamadas HTTP.
- Se comprobó que `frontend/api.php` no existe en el repositorio GitHub `develop`, aunque sí existe en el servidor WEB. Esto confirma que el servidor y el repositorio no están sincronizados automáticamente y que no se debe asumir que sus archivos coinciden.
- **Siguiente paso técnico:** antes de editar, contrastar el archivo `/var/www/html/campus-la-mar/frontend/js/script.js` del servidor con el del repositorio. Después se añadirá una llamada de prueba con `fetch('/api.php')` para comprobar desde el navegador la comunicación JavaScript → Apache → backend, sin implementar todavía autenticación ni operaciones de base de datos.
- **Estado:** endpoint HTTP probado; JavaScript aún no integrado; diferencias de contenido servidor/repositorio identificadas y pendientes de resolver antes de editar.


## 36. Aclaración definitiva sobre GitHub, ordenador personal y servidor AWS

### 2026-12-10 — Separación de entornos y finalidad del repositorio

- El usuario recalca que el servidor AWS (servidor WEB Ubuntu) **no está sincronizado con GitHub** y no forma parte del flujo Git.
- El único entorno conectado al repositorio Git es el **ordenador personal del usuario**, mediante GitHub y SourceTree.
- El servidor AWS y el repositorio Git son entornos independientes: los cambios realizados en uno **no se propagan automáticamente** al otro.
- Los archivos que se suben a GitHub son copias documentales/de referencia del código y de la documentación del proyecto, para conservarlos y disponer de ellos en el ordenador personal. No debe interpretarse que GitHub despliega, actualiza o sincroniza el servidor.
- Cuando se cree o modifique un archivo en el servidor y el usuario quiera conservar una copia en Git, se copiará su contenido al repositorio de forma explícita. La copia de Git debe reflejar el contenido que el usuario facilite o confirme, sin adaptar rutas ni código para hacerlos compatibles con AWS, salvo petición expresa.
- El trabajo Git se realiza desde el ordenador personal con SourceTree. Las ramas y commits de GitHub sirven para organizar y documentar el proyecto, no para desplegar cambios en AWS.
- **Regla operativa obligatoria:** nunca asumir que un archivo de GitHub coincide con el del servidor, ni que un commit, push, pull o merge modifica el servidor AWS. Para conocer el estado del servidor, pedir/consultar su contenido mediante las comprobaciones que realice el usuario. Para conocer el estado del repositorio, consultar GitHub o el estado local que facilite el usuario.
- Esta aclaración prevalece sobre cualquier descripción anterior que pudiera sugerir sincronización, despliegue o correspondencia automática entre el servidor y Git.

## 37. Copia documental obligatoria de los cambios realizados en AWS

### 2026-12-10 — Regla de actualización de archivos

- El usuario establece que cada vez que se cree o modifique un archivo del proyecto en el servidor AWS, el cambio correspondiente debe reflejarse también en su copia documental de GitHub.
- Tras cada cambio en AWS, se revisará el contenido actualizado del archivo y se creará o actualizará su equivalente en GitHub, respetando fielmente el contenido real del servidor. No se adaptarán rutas ni código por motivos de sincronización o despliegue.
- El cambio no se dará por cerrado hasta confirmar la actualización de GitHub y dejar disponible la copia para el ordenador personal mediante SourceTree.
- Excepción de seguridad: nunca se copiarán a GitHub credenciales, contraseñas, claves privadas, secretos, datos personales ni archivos sensibles. En esos casos se documentará solo la finalidad y el cambio no sensible.
- Esta regla no implica sincronización automática: AWS, GitHub y el ordenador personal siguen siendo entornos independientes.
- **Estado:** regla acordada y vigente para todos los cambios posteriores.

## 38. Reanudación de la integración JavaScript/backend

### 2026-12-10 — Preparación de la prueba fetch

- Se retoma el trabajo en la rama de desarrollo `feature/fetch-api-backend`, creada desde `develop`.
- El usuario confirma que ya tiene en su ordenador los archivos documentales `backend/index.php` y `backend/config/Database.php` de esa rama.
- Se mantiene como siguiente objetivo una prueba sencilla de comunicación desde JavaScript mediante `fetch('/api.php')`, que leerá la respuesta JSON estática del backend.
- Esta prueba no implementará autenticación, no enviará credenciales y no realizará consultas ni modificaciones en MySQL.
- Antes de cerrar el cambio, el archivo JavaScript modificado en AWS deberá copiarse fielmente a su equivalente documental en GitHub, conforme a la regla del apartado 37.
- **Estado:** prueba fetch pendiente de implementar y ejecutar en el navegador; no se han modificado archivos del servidor durante esta reanudación.


## 39. Integración de la prueba fetch y copia documental en GitHub

### 2026-12-10 — Añadida la llamada JavaScript al backend

- El usuario modifica en el servidor WEB el archivo `/var/www/html/campus-la-mar/frontend/js/script.js` desde la terminal SSH, sin utilizar VS Code debido a bloqueos de la aplicación.
- Se conserva el listener original del formulario de login y se añade al final una llamada `fetch('/api.php')`.
- La llamada comprueba `response.ok`, convierte la respuesta a JSON, muestra los datos mediante `console.log` y captura errores mediante `console.error`.
- Se revisa el contenido completo del archivo facilitado por el usuario y se confirma que el bloque original de validación permanece intacto y que el bloque fetch está completo.
- Se actualiza la copia documental `frontend/js/script.js` en la rama `feature/fetch-api-backend`, respetando exactamente el contenido confirmado del servidor. Antes de actualizar se obtiene el SHA vigente del archivo en esa rama.
- Commit confirmado: `84430ac13bc435a3b856f1024d7df2b7ab512003`. Tras el commit se vuelve a consultar el archivo y se confirma que GitHub contiene el contenido esperado.
- En la rama existía previamente el mismo JavaScript con diferencias únicamente de formato; la actualización deja la copia documental igual al contenido del servidor.
- No se ha modificado el servidor mediante Git ni se ha fusionado la rama con `develop`.
- **Estado:** llamada fetch implementada en AWS y copia documental actualizada/verificada en GitHub. La prueba funcional desde la consola del navegador está pendiente.
- **Siguiente paso:** abrir la aplicación en el navegador, acceder a DevTools → Console, recargar la página y comprobar que aparece `Respuesta del backend:` con el JSON esperado. Si aparece un error, registrar el mensaje exacto antes de modificar código.


## 40. Simplificación definitiva del flujo Git: trabajar únicamente en main

### 2026-12-10 — Decisión de abandonar develop y las ramas feature para el trabajo habitual

- El usuario decide que, dado que el desarrollo y las pruebas se realizan directamente en el servidor AWS mediante SSH y que AWS no está conectado a Git, utilizará únicamente la rama `main` en GitHub.
- GitHub se mantiene como repositorio documental/de referencia y como copia del código real del servidor; no despliega ni sincroniza cambios con AWS.
- A partir de esta decisión, los cambios documentales y de código que se vayan a conservar en GitHub se realizarán directamente en `main`. No se crearán nuevas ramas `feature/*` ni se utilizará `develop` para el flujo habitual.
- Las ramas existentes `develop` y `feature/fetch-api-backend` se conservan por ahora como histórico; no se borran ni se fusionan íntegramente, porque la comparación mostró que `main` está 54 commits por delante de `develop` y que la rama feature parte de una base antigua.
- En lugar de fusionar la rama feature completa, se trasladan a `main` únicamente los archivos necesarios y confirmados:
  - `backend/config/Database.php`
  - `backend/index.php`
  - `frontend/js/script.js`, incluyendo la llamada de prueba `fetch('/api.php')`.
  - `frontend/api.php`, puente público que incluye el punto de entrada privado del backend.
- Commits confirmados en `main`:
  - `027398b6e8da6b28f8a7f37e48005bfce13ace99`: creación de `backend/config/Database.php`.
  - `194a37a788bfede07de64860925be5718c67afbb`: creación de `backend/index.php`.
  - `2bd88cbebd0a3bae1d0184f48890e702d83e3e77`: actualización de `frontend/js/script.js`.
  - `cb321cb3ebc6601a67eaa14ee03f252d27b6c01f`: creación de `frontend/api.php`.
- Los contenidos se han copiado a GitHub como documentación del estado conocido del servidor. No se ha modificado AWS mediante Git ni se ha probado todavía el `fetch()` desde la consola del navegador.
- **Estado:** decisión de trabajar únicamente en `main` registrada; los cuatro archivos están guardados en GitHub `main`. Las ramas antiguas se mantienen sin cambios. La prueba funcional de JavaScript continúa pendiente.
- **Flujo futuro:** modificar y probar en AWS por SSH; revisar el contenido final del archivo; actualizar su copia documental directamente en `main`; mantener secretos y credenciales fuera de GitHub.

## 41. Primer enrutador de la API

### 2026-12-10 — Enrutamiento inicial por parámetro de acción

- Se modifica en AWS WEB el archivo privado `/var/www/campus-la-mar/backend/index.php` para dejar atrás la respuesta JSON fija e introducir un enrutador inicial mediante el parámetro GET `accion`.
- La acción implementada es `estado`, que responde HTTP 200 con JSON de éxito y el mensaje `API de Campus La Mar funcionando`.
- Cualquier acción no reconocida responde HTTP 404 con JSON de error y el mensaje `Accion no encontrada`.
- El parámetro se obtiene con `$_GET['accion'] ?? ''`; por tanto, una petición sin acción también entra en el caso por defecto y devuelve 404.
- **Pruebas realizadas en el servidor WEB mediante curl:**
  - `curl -i "http://localhost/api.php?accion=estado"`: HTTP 200 OK, Content-Type JSON y respuesta `{"status":"success","message":"API de Campus La Mar funcionando"}`.
  - `curl -i "http://localhost/api.php?accion=inventada"`: HTTP 404 Not Found, Content-Type JSON y respuesta `{"status":"error","message":"Accion no encontrada"}`.
  - El usuario comunica que ambas respuestas se han recibido correctamente.
- La sintaxis PHP se comprobó con `php -l /var/www/campus-la-mar/backend/index.php`: `No syntax errors detected`.
- **Estado:** enrutador inicial implementado en AWS y las dos ramas de respuesta probadas. La consulta de usuarios/cursos, los controladores, validación de métodos HTTP, manejo centralizado de errores y conexión de operaciones con PDO siguen pendientes.
- Se actualiza la copia documental de `backend/index.php` en GitHub `main` para reflejar fielmente el archivo del servidor. GitHub continúa siendo una copia independiente; no existe sincronización automática con AWS.
- Se mantiene el uso de HTTP sin TLS en el entorno actual. No introducir credenciales reales hasta configurar HTTPS.
- **Siguiente paso:** diseñar la separación del enrutador y los controladores antes de añadir operaciones que consulten o modifiquen datos.

## 42. Gestión de contraseñas de las cuentas de prueba — pendiente

### 2026-12-10 — Identificación de hashes ficticios en usuarios de prueba

- El usuario comparte seis registros de ejemplo de la tabla de usuarios. Los valores actuales de `password_hash` son marcadores ficticios (`hash_prueba_1` a `hash_prueba_6`), no hashes válidos generados por PHP.
- Se acuerda expresamente **dejar esta tarea pendiente** y continuar con la estructura del backend. No se modifican registros ni contraseñas en MySQL en esta sesión.
- Cuando se aborde la autenticación, se deberá preparar un proceso controlado para establecer contraseñas temporales, generar hashes con `password_hash()` (algoritmo `PASSWORD_DEFAULT`), verificar con `password_verify()` y evaluar actualización con `password_needs_rehash()`.
- Se deberá contemplar el cambio posterior de contraseña temporal y no guardar contraseñas en texto plano ni versionarlas en GitHub.
- La contraseña válida no debe permitir el acceso a una cuenta cuyo estado no sea `activo`. En particular, las cuentas pendientes de aprobación deben continuar bloqueadas hasta que Secretaría las apruebe.
- **Estado:** pendiente de diseño e implementación. No se han generado contraseñas, actualizado hashes ni probado autenticación.
- **Prioridad temporal:** posponer hasta que estén preparados el enrutamiento y los controladores básicos del backend.


## 43. Convención de nombres para la capa de acceso a datos

### 2026-12-10 — Decisión de utilizar UsuarioRepository

- Se confirma la separación de responsabilidades propuesta para el backend:
  - `AuthController.php`: coordinará los procesos de autenticación, inicio y cierre de sesión y comprobaciones de acceso.
  - `UsuarioController.php`: coordinará las operaciones de gestión y consulta de usuarios.
  - `UsuarioRepository.php`: encapsulará las consultas SQL relacionadas con usuarios y utilizará PDO para acceder a MySQL.
  - `Database.php`: seguirá proporcionando la conexión PDO reutilizable.
- Se descarta el nombre `UsuarioModel.php` para esta capa. El nombre elegido es `UsuarioRepository.php`, porque el usuario está más familiarizado con el patrón Repository.
- Responsabilidad acordada: el controlador coordina la operación y aplica/organiza la lógica correspondiente; el repositorio se ocupa del acceso a datos y de las consultas SQL. El controlador no ejecutará directamente las consultas SQL.
- La autenticación se mantendrá separada de la gestión general de usuarios mediante `AuthController.php`.
- **Estado:** decisión de arquitectura acordada y documentada; todavía no se han creado controladores ni repositorios, ni se ha modificado código en AWS o GitHub aparte de esta documentación.
- **Siguiente paso:** continuar definiendo el diseño de las responsabilidades y el flujo de las operaciones antes de crear los archivos.


## 44. Baja lógica y conservación del historial de usuarios

### 2026-12-10 — Decisión de no eliminar físicamente usuarios

- Se acuerda que las cuentas de usuario no se eliminarán físicamente de la base de datos como operación habitual.
- La baja de una cuenta será lógica: el registro del usuario se conservará y su estado indicará que está dado de baja/inactivo.
- Se contempla la posibilidad de reactivar posteriormente una cuenta, sin crear un registro duplicado ni perder su historial.
- En la capa `UsuarioRepository.php`, la operación inicialmente planteada como `eliminar()` se sustituye por operaciones explícitas como `darDeBaja()` y `reactivar()`.
- La baja de una cuenta no debe borrar ni alterar automáticamente matrículas, asistencias, comunicaciones u otros registros históricos relacionados.
- Las cuentas dadas de baja no podrán iniciar sesión. La autorización deberá comprobar el estado de la cuenta en el servidor.
- Esta decisión es coherente con el requisito funcional previo de poder desactivar/reactivar perfiles y conservar el historial.
- **Alcance:** se acuerda el comportamiento funcional; todavía no se ha comprobado si los valores actuales de la columna `estado` permiten representar todos los estados necesarios ni se ha modificado el esquema o los datos de MySQL.
- **Estado:** decisión acordada y documentada; implementación y revisión del catálogo/columna de estados pendientes.


### 2026-12-10 — Revisión de todos los scripts SQL versionados

- Se revisan los cinco archivos de la carpeta `database/` en la rama `main`: `01_creacion.sql`, `02_datos_pruebas.sql`, `03_consultas.sql`, `04_pruebas_integridad.sql` y `06_copia_seguridad.sql`.
- **Esquema de referencia:** `database/01_creacion.sql` es el DDL actualizado. En `usuarios` existen los campos `id`, `nombre`, `apellidos`, `documento_identidad`, `email`, `telefono`, `fecha_nacimiento`, `password_hash`, `estado` y `fecha_creacion`. El ENUM `estado` admite `pendiente`, `activo` y `rechazado`; no incluye un estado de baja/inactivo.
- En `usuarios` no existen `fecha_alta`, `fecha_baja` ni un booleano `activo`. `fecha_creacion` registra la creación original del registro y puede conservar esa función; no equivale necesariamente a la fecha en que Secretaría aprueba/activa la cuenta.
- En el DDL actual, `matriculas` contiene `id`, `persona_id`, `curso_id`, `estado_id` y `fecha_matricula`. No contiene un campo booleano `activo`; el estado de matrícula se resuelve mediante la FK `estado_id` a `estados_matricula`.
- El esquema actual contiene 17 tablas. Incluye `estados_solicitud`, pero no `estados_registro`.
- **Inconsistencia detectada:** `02_datos_pruebas.sql`, `03_consultas.sql`, `04_pruebas_integridad.sql` y `06_copia_seguridad.sql` corresponden al modelo anterior. Utilizan `grupos`, `alumno_id`, `grupo_id`, `matricula_id` y/o columnas ENUM `estado` en matrículas/asistencias/listas de espera, que no coinciden con el DDL actual. El archivo `06_copia_seguridad.sql` además contiene un volcado de la base `campus_la_mar_pruebas` con el esquema antiguo.
- Por tanto, los scripts 02, 03 y 04 no deben considerarse compatibles con `01_creacion.sql` en su estado actual ni ejecutarse en conjunto sin actualizarlos. No se ejecutó ningún SQL ni se consultó/modificó AWS o MySQL durante esta revisión.
- **Decisión pendiente:** para implementar la baja lógica habrá que ampliar el ENUM de `usuarios.estado` o sustituirlo por un catálogo de estados; también habrá que decidir si se añade `fecha_baja`. No se modifica aún el esquema. La fecha original de creación ya está cubierta por `fecha_creacion`.
- **Estado:** revisión estática de los cinco scripts completada; coherencia de los scripts auxiliares pendiente de corregir; estructura real de AWS no contrastada en esta sesión.


### 2026-12-10 — Criterio de referencia SQL y decisiones futuras para baja lógica

- El usuario establece que, para el trabajo futuro, se ignore el contenido de los scripts SQL `02` a `06`; se tomará exclusivamente `database/01_creacion.sql` como referencia de esquema. No se borran ni modifican los archivos antiguos.
- Se acuerda que, cuando se trabaje en la gestión de usuarios, se ampliará `usuarios.estado` para incorporar el valor `inactivo`, manteniendo los valores existentes `pendiente`, `activo` y `rechazado`.
- También se acuerda añadir `fecha_baja`: será `NULL` mientras la cuenta no esté de baja, guardará la fecha de baja al desactivarla y volverá a `NULL` al reactivarla.
- `fecha_creacion` se conserva como fecha original de creación del registro. No se añade `fecha_alta` por ahora.
- Se mantiene la distinción funcional: `rechazado` indica una solicitud de registro denegada; `inactivo` indica una cuenta existente dada de baja. Las cuentas inactivas no podrán autenticarse y su historial relacionado se conservará.
- **Aplazamiento explícito:** no se modifica ahora `database/01_creacion.sql`, no se ejecutan migraciones ni se altera la base de datos de AWS. Los cambios se aplicarán cuando se aborde la gestión de usuarios.
- **Estado:** decisiones funcionales acordadas y documentadas; implementación pendiente.

### 2026-12-10 — Continuación de la estructuración de controladores

- El usuario indica que quiere continuar el trabajo en `EstadoController.php`.
- Se consulta la rama `main`: existe `backend/index.php` con la acción GET `accion=estado`, pero no existe todavía `backend/controllers/EstadoController.php` ni `backend/controllers/AuthController.php`.
- La última arquitectura acordada separa `AuthController.php` (autenticación), `UsuarioController.php` (gestión/consulta de usuarios) y `UsuarioRepository.php` (consultas SQL de usuarios). Ninguno de esos archivos se ha creado.
- Queda pendiente aclarar si el usuario quiere crear un `EstadoController.php` para extraer la respuesta de estado/salud de la API del enrutador, o si se refería a otro controlador. No se crea ni modifica código hasta aclararlo.
- Se mantienen aplazados los cambios de esquema de usuarios acordados en esta sesión: añadir `inactivo` a `usuarios.estado` y añadir `fecha_baja`; no se toca SQL ni MySQL.
- **Estado:** revisión del repositorio completada; objetivo exacto del siguiente controlador pendiente de confirmar.

### 2026-12-10 — Creación inicial de EstadoController

- Se crea en el servidor WEB `/var/www/campus-la-mar/backend/controllers/EstadoController.php`.
- La clase `EstadoController` incorpora el método `obtenerEstado()`, que devuelve un array asociativo con el estado y mensaje de la API. El controlador no genera la respuesta HTTP ni ejecuta consultas SQL.
- El usuario ejecuta `php -l` sobre el archivo y confirma que no hay errores de sintaxis.
- Se crea la copia documental equivalente en GitHub `main`: `backend/controllers/EstadoController.php`.
- **Pendiente:** modificar `backend/index.php` para cargar y utilizar el controlador; después probar por HTTP la acción `accion=estado` y una acción desconocida.
- **Estado:** controlador creado y sintaxis comprobada; integración y prueba HTTP pendientes.

### 2026-12-10 — Integración de EstadoController en el enrutador

- Se actualiza `backend/index.php` para cargar `controllers/EstadoController.php` mediante `require_once`.
- La acción `estado` instancia `EstadoController` y obtiene los datos mediante `obtenerEstado()`.
- El enrutador conserva la responsabilidad de establecer el código HTTP y convertir el resultado a JSON: HTTP 200 para `estado` y HTTP 404 para acciones desconocidas.
- El usuario ejecuta `php -l` sobre `backend/index.php` y confirma que no hay errores de sintaxis.
- Se actualizan las copias documentales de `backend/index.php` y esta documentación en GitHub `main`.
- **Pendiente:** probar mediante HTTP `/api.php?accion=estado` y una acción inexistente; adaptar el `fetch()` de `frontend/js/script.js` para enviar `accion=estado`, ya que actualmente llama a `/api.php` sin parámetro.

### 2026-12-10 — Pruebas HTTP de EstadoController

- Se prueban desde el servidor WEB las dos rutas del enrutador mediante `curl -i`.
- `/api.php?accion=estado` devuelve HTTP 200 OK, `Content-Type: application/json; charset=utf-8` y el JSON esperado: estado `success` y mensaje `API de Campus La Mar funcionando`.
- `/api.php?accion=inventada` devuelve HTTP 404 Not Found y el JSON esperado: estado `error` y mensaje `Accion no encontrada`.
- **Resultado:** controlador integrado y ambas respuestas HTTP verificadas correctamente.
- **Pendiente:** adaptar el `fetch()` de `frontend/js/script.js` para solicitar `/api.php?accion=estado`; actualmente llama a `/api.php` sin acción, lo que ahora devuelve HTTP 404. No se ha modificado aún el frontend.


## 45. Integración de JavaScript con la API mediante fetch

### 2026-12-10 — Adaptación y prueba de la petición fetch

- Se actualiza en el servidor WEB `/var/www/html/campus-la-mar/frontend/js/script.js` la petición de `fetch('/api.php')` a `fetch('/api.php?accion=estado')`.
- El cambio es necesario porque el enrutador de `backend/index.php` ya no responde con un estado genérico cuando no se indica una acción: ahora requiere el parámetro `accion` y devuelve HTTP 404 si falta o no coincide con una acción registrada.
- La petición utiliza `fetch()` para comunicarse con la API mediante HTTP sin recargar la página. El código comprueba `response.ok`, convierte el cuerpo JSON mediante `response.json()`, muestra el objeto recibido en la consola y captura errores mediante `.catch()`.
- El usuario confirma que, tras recargar la página con la caché actualizada, la consola del navegador muestra correctamente la respuesta del backend. **Prueba funcional superada:** JavaScript → Apache/`api.php` → `backend/index.php` → `EstadoController::obtenerEstado()` → respuesta JSON.
- Se consulta la copia de `frontend/js/script.js` en GitHub `main` y se comprueba que contiene la misma llamada `fetch('/api.php?accion=estado')` que el servidor. La copia documental queda actualizada.
- **Alcance de la prueba:** solo se verifica la acción de estado/salud de la API. No se ha implementado autenticación, envío de credenciales, lectura/escritura de usuarios ni operaciones de negocio; tampoco se ha conectado todavía el enrutador con PDO.
- **Estado:** petición fetch integrada y comprobada desde el navegador; copia en GitHub verificada. La API sigue siendo una estructura inicial de prueba.
- **Siguiente paso:** comenzar una primera operación real del backend, definiendo antes el flujo y las responsabilidades entre controlador, repositorio y conexión PDO. Mantener pendientes la validación de métodos HTTP, el tratamiento coherente de errores y las pruebas de las futuras operaciones.


## 46. Separación del seguimiento interno y los informes para la profesora

### 2026-12-10 — Nuevo criterio de documentación semanal

- El usuario establece que los resúmenes semanales destinados a la profesora deben mantenerse separados del diario interno del proyecto.
- Los archivos `docs/04-planificacion/semana-XX-2026.md` seguirán siendo el registro interno y detallado: cronología de la sesión, decisiones, archivos consultados/modificados, pruebas, incidencias, estado y pendientes.
- Se crearán informes independientes para la entrega docente dentro de `docs/04-planificacion/entregas/`, con una redacción más formal y sintética, centrada en el estado general, trabajo realizado, pruebas, decisiones y próximos pasos.
- Ambos documentos deben ser coherentes y basarse exclusivamente en hechos confirmados. El informe docente no debe presentar como implementadas las decisiones todavía pendientes ni incluir detalles internos innecesarios.
- Se crea `docs/04-planificacion/entregas/semana-14-2026.md` como primer informe para la profesora, correspondiente al trabajo del jueves 10-12-2026.
- Se actualiza el diario `docs/04-planificacion/semana-14-2026.md` para dejar constancia de esta separación.
- **Regla futura:** continuar actualizando el diario semanal durante el trabajo y preparar un documento de entrega independiente para cada semana que deba presentarse.
- **Estado:** criterio acordado y primer informe creado en GitHub `main`.


### 2026-12-10 — Fusión de feature/fetch-api-backend en main

- Se revisa la comparación remota de GitHub entre `main` y `feature/fetch-api-backend`: antes de la fusión, la rama feature aparecía 4 commits por delante y 0 por detrás.
- Se localiza una solicitud de cambios ya existente: PR #134, «Feature/fetch api backend», con destino `main`.
- El usuario solicita revisar e intentar incorporar la rama feature a `main`. Se fusiona la PR #134 mediante GitHub usando un merge commit.
- GitHub confirma: `merged: true`, mensaje «Pull Request successfully merged».
- SHA del merge commit: `12c79ec71b5f1f035f47d818c6cca71a8183433a`.
- Comprobación posterior: comparación `main` (base) frente a `feature/fetch-api-backend` (head) devuelve `status: behind`, `ahead_by: 0`, `behind_by: 1`. Por tanto, la rama feature ya no tiene commits exclusivos; queda un commit por detrás debido al merge commit creado en `main`.
- La operación se ha realizado en GitHub; no se ha modificado el repositorio local del ordenador ni el servidor AWS. No se ha ejecutado ningún comando Git en AWS.
- **Pendiente:** cuando el usuario quiera sincronizar su repositorio local, deberá hacer fetch y actualizar su rama `main`; no hacer push desde una copia local antigua sin comprobar antes su estado. Se mantiene la decisión de trabajar habitualmente solo en `main` y dejar la rama feature como histórica.
- **Límite de revisión:** la comparación de GitHub informó de 4 commits de diferencia, pero no proporcionó estadísticas de archivos en la respuesta; no se atribuyen cambios concretos a esos commits sin revisar su contenido.

### 2026-12-10 — Criterio de contenido para los diarios semanales

- El usuario aclara que los diarios semanales deben recoger únicamente actividad relacionada con el desarrollo y contenido del proyecto: funcionalidades, decisiones técnicas/funcionales, archivos del proyecto, pruebas, incidencias de la aplicación y tareas pendientes.
- Se excluyen operaciones de gestión del repositorio y flujo Git (ramas, merges, PR, commits, sincronización y SourceTree), salvo que una incidencia Git afecte directamente al estado o entrega de los archivos del proyecto y sea imprescindible dejar constancia.
- Las operaciones Git se tratarán en la conversación, pero no se incorporarán al diario semanal.


## 47. Inicio de la semana 15 y continuación de la estructura del backend

### 2026-12-17 — Revisión del estado y definición del siguiente bloque de trabajo

- Se inicia el seguimiento de la semana 15 del proyecto (periodo natural del 14 al 20 de diciembre de 2026).
- Se revisa el estado actual de la planificación general y se contrasta con los archivos del backend versionados en GitHub `main`.
- Archivos revisados:
  - `backend/index.php`: punto de entrada actual; establece el tipo de contenido JSON, carga `EstadoController.php`, lee el parámetro GET `accion` y resuelve la acción `estado` mediante un `switch`. Las acciones desconocidas devuelven HTTP 404.
  - `backend/controllers/EstadoController.php`: contiene `obtenerEstado()`, que devuelve un array asociativo con el estado y mensaje de la API.
  - `backend/config/Database.php`: proporciona una conexión PDO reutilizable mediante `Database::connect()`, cargando la configuración privada del servidor.
  - `docs/04-planificacion/planificacion.md`: planificación de 28 sesiones, considerada orientativa y adaptable al avance real.
- Se confirma que el enrutador todavía no utiliza PDO ni ejecuta operaciones de negocio. La comunicación frontend/API para la acción `estado` ya fue probada en la sesión anterior.
- Se acuerda continuar primero con el diseño y comprensión de las responsabilidades del backend, sin crear archivos ni modificar código hasta entender el flujo:
  1. Punto de entrada y enrutamiento en `backend/index.php`.
  2. Responsabilidades de los controladores.
  3. Acceso a datos mediante repositorios, separados de los controladores.
  4. Uso de la conexión PDO proporcionada por `Database.php`.
  5. Formato común de respuestas JSON y tratamiento de errores.
  6. Validación de métodos HTTP y de los datos recibidos.
- El siguiente paso didáctico será analizar el recorrido de una petición y las responsabilidades de cada capa antes de implementar una operación real de lectura.
- No se modifica código, configuración de AWS ni base de datos en esta sesión de planificación.
- **Estado:** estructura actual revisada estáticamente; plan de continuación acordado; implementación de operaciones reales, validaciones y manejo común de errores pendientes.


## 48. Primera operación real de consulta de cursos

### 2026-12-17 — Implementación inicial del endpoint de cursos

- Se prioriza avanzar con una funcionalidad visible y segura frente a exponer datos personales de usuarios sin autenticación.
- Se descarta como primer endpoint una consulta pública de usuarios, porque incluiría datos personales y el backend todavía no dispone de autenticación ni autorización.
- Se elige como primera operación real la consulta pública de cursos cuyo estado sea `abierto`.
- Se revisa `database/01_creacion.sql` y se confirma que `cursos` dispone de los campos utilizados por la consulta: `id`, `codigo`, `nombre`, `descripcion`, `duracion_horas`, `modalidad`, `fecha_inicio`, `fecha_fin`, `plazas_maximas`, `edad_minima`, `asignatura`, `idioma` y `estado`. El campo `estado` contempla el valor `abierto`.
- Se crean en GitHub `main`:
  - `backend/repositories/CursoRepository.php`: obtiene los cursos abiertos mediante una consulta preparada PDO y los ordena por fecha de inicio y nombre.
  - `backend/controllers/CursoController.php`: coordina la consulta, devuelve una respuesta estructurada y registra internamente los errores sin exponer detalles de conexión al cliente.
- Se actualiza `backend/index.php`:
  - Carga `CursoController.php`.
  - Añade la acción `cursos`.
  - Limita esta acción al método HTTP GET y responde HTTP 405 para otros métodos, indicando `Allow: GET`.
  - Devuelve HTTP 200 con los cursos o HTTP 500 con un mensaje genérico si falla la operación.
  - Mantiene la acción `estado` y la respuesta 404 para acciones desconocidas.
- Se vuelve a leer desde GitHub `main` el enrutador, el controlador y el repositorio. Los tres archivos existen y contienen el código esperado.
- **Límite importante:** estos cambios están guardados en GitHub, pero todavía no se han aplicado al servidor AWS ni se han ejecutado pruebas PHP/HTTP contra MySQL. No se debe considerar el endpoint probado ni desplegado.
- No se modifica la base de datos, no se consultan datos reales y no se exponen datos personales.
- **Siguiente paso:** trasladar los tres archivos al servidor WEB, ejecutar `php -l` sobre ellos y probar `/api.php?accion=cursos` mediante HTTP. Después, integrar la respuesta en la sección de oferta formativa del frontend.
- **Estado:** implementación inicial guardada y verificada estáticamente en GitHub `main`; despliegue en AWS, pruebas de conexión/consulta y presentación en frontend pendientes.


## 49. Despliegue inicial del endpoint de cursos y validación de sintaxis

### 2026-12-17 — Archivos trasladados al servidor WEB

- El usuario confirma que los tres archivos nuevos/actualizados en GitHub ya se han trasladado al servidor WEB:
  - `/var/www/campus-la-mar/backend/repositories/CursoRepository.php`.
  - `/var/www/campus-la-mar/backend/controllers/CursoController.php`.
  - `/var/www/campus-la-mar/backend/index.php`.
- El usuario ejecuta en el servidor WEB `php -l` sobre los tres archivos y confirma que ninguno presenta errores de sintaxis.
- **Resultado verificado:** los tres archivos superan la comprobación sintáctica de PHP.
- **Límite:** esta comprobación no demuestra todavía que la consulta PDO funcione, que la conexión con MySQL se establezca durante la petición ni que el endpoint devuelva cursos. No se ha comunicado aún ninguna prueba HTTP del endpoint.
- No se modifica la base de datos ni su configuración.
- **Siguiente paso:** probar desde el servidor WEB `curl -i "http://localhost/api.php?accion=cursos"`, comprobar el código HTTP y el JSON devuelto, y después probar que POST responde HTTP 405. Si la consulta funciona, integrar los cursos en el frontend.
- **Estado:** archivos trasladados a AWS por el usuario y sintaxis PHP comprobada; funcionamiento de la consulta y pruebas HTTP pendientes.


## 50. Primera consulta real a MySQL verificada mediante HTTP

### 2026-12-17 — Endpoint público de cursos funcionando

- El usuario ejecuta desde el servidor WEB la petición `curl -i "http://localhost/api.php?accion=cursos"`.
- **Respuesta HTTP comprobada:** `200 OK`, servidor Apache 2.4.66 y tipo de contenido `application/json; charset=utf-8`.
- El cuerpo JSON devuelve `{"status":"success","data":[...]}` con **tres cursos**.
- Los registros corresponden a cursos de la tabla `cursos` cuyo estado es `abierto` e incluyen los campos seleccionados por el repositorio.
- **Resultado:** queda comprobado el recorrido completo: petición HTTP → puente público `frontend/api.php` → enrutador `backend/index.php` → `CursoController` → `CursoRepository` → PDO → MySQL → respuesta JSON.
- La prueba confirma que PDO funciona durante una petición atendida por Apache y que la consulta preparada se ejecuta correctamente.
- No se modifica la base de datos ni se alteran registros.
- **Pendiente:** probar el rechazo de métodos distintos de GET (esperado HTTP 405) y después integrar la lista de cursos en la página principal, sustituyendo las tarjetas estáticas.
- **Estado:** consulta de cursos abiertos implementada, desplegada y probada satisfactoriamente mediante HTTP contra MySQL.


## 51. Validación del método HTTP del endpoint de cursos

### 2026-12-17 — Rechazo de peticiones POST

- El usuario ejecuta desde el servidor WEB `curl -i -X POST "http://localhost/api.php?accion=cursos"`.
- La respuesta recibida es **«Metodo no permitido»**, correspondiente al control de método implementado para la acción `cursos`.
- **Resultado:** queda comprobado que la operación de consulta de cursos rechaza métodos distintos de GET. La prueba GET anterior ya había confirmado HTTP 200 y la devolución de tres cursos.
- Con ambas pruebas queda verificado el comportamiento funcional esperado del endpoint para GET y POST.
- No se modifica la base de datos ni se alteran registros.
- **Siguiente paso:** integrar los cursos reales devueltos por la API en las tarjetas de oferta formativa de la página principal, sustituyendo el contenido estático.
- **Estado:** endpoint de cursos desplegado y probado mediante GET y POST; integración en el frontend pendiente.


## 52. Preparación de la integración de cursos en la página principal

### 2026-12-17 — Contenedor dinámico para la oferta formativa

- Se actualiza frontend/index.php en GitHub main para preparar la sustitución de las tarjetas estáticas por los cursos obtenidos desde la API.
- El contenedor de la cuadrícula pasa a tener el identificador courseGrid y muestra provisionalmente «Cargando cursos...».
- Se conserva el resto de la página, incluidos los bloques de información, cabecera, pie y carga del JavaScript.
- Importante: este cambio se ha guardado en GitHub como copia documental para facilitar su traslado al servidor WEB. No se ha aplicado todavía en AWS ni se ha probado en navegador.
- Siguiente paso: trasladar el contenido actualizado de frontend/index.php al servidor WEB y añadir en frontend/js/script.js la petición fetch('/api.php?accion=cursos'), conservando la validación del login y la petición existente de estado. Después comprobar la carga de las tarjetas en el navegador.
- Estado: contenedor preparado y verificado en GitHub main; despliegue en AWS, integración JavaScript y prueba visual pendientes.


## 53. Integración JavaScript para mostrar los cursos de la API

### 2026-12-17 — Preparación de la carga dinámica de cursos

- Se revisa la versión vigente de `frontend/js/script.js` en GitHub `main`. El archivo conservaba la validación del formulario de login y la petición de prueba `fetch('/api.php?accion=estado')`, pero todavía no consultaba el catálogo de cursos.
- Se actualiza `frontend/js/script.js` para detectar el contenedor `courseGrid` y solicitar `/api.php?accion=cursos`.
- Si la respuesta HTTP no es correcta o el JSON no indica `status: success`, se muestra un mensaje de error y se registra el detalle en la consola.
- Si la consulta devuelve cursos, se crean tarjetas HTML con el nombre, la descripción, la modalidad y la duración. Los textos recibidos se insertan mediante `textContent`.
- Si la colección está vacía, se muestra «Actualmente no hay cursos disponibles».
- Se conserva sin cambios la validación existente del formulario de login y la petición independiente a la acción `estado`.
- El archivo actualizado se vuelve a consultar en GitHub y se verifica que contiene el bloque de carga dinámica. SHA del contenido verificado: `b3464715ff5889819bdf07c742f488d91fd933c9`.
- **Importante:** el cambio está preparado y guardado en GitHub `main`, pero todavía no se ha confirmado que el usuario haya copiado esta nueva versión al servidor WEB ni que la página se haya probado en navegador. La copia que el usuario había trasladado antes de esta actualización podría ser la versión anterior.
- No se modifica la base de datos ni el backend.
- **Siguiente paso:** copiar la versión actualizada de `frontend/js/script.js` desde GitHub al servidor WEB, recargar la página principal con Ctrl+F5 y comprobar que aparecen los tres cursos devueltos por la API.
- **Estado:** integración JavaScript preparada y verificada estáticamente en GitHub; despliegue de esta versión y prueba visual pendientes.

## 54. Integración completa de cursos comprobada en navegador

### 2026-12-17 — Prueba visual de extremo a extremo

- El usuario confirma que, tras trasladar al servidor WEB la versión actualizada de `frontend/index.php` y `frontend/js/script.js`, recargar la página principal y forzar la actualización con Ctrl+F5, aparecen correctamente los tres cursos.
- **Resultado:** queda comprobada desde el navegador la integración completa del catálogo: frontend → petición `fetch('/api.php?accion=cursos')` → API PHP → controlador/repositorio → PDO/MySQL → respuesta JSON → generación y presentación de las tarjetas.
- Los tres cursos visibles son los mismos tres registros que ya había devuelto la prueba HTTP del endpoint.
- Esta comprobación confirma el funcionamiento normal con cursos disponibles. No implica que se hayan probado visualmente el estado vacío, los errores de red/API ni otros navegadores o dispositivos.
- No se modifica la base de datos ni se alteran registros.
- **Estado:** endpoint de cursos probado mediante GET y rechazo de POST; integración frontend/API/BD desplegada y comprobada visualmente en navegador.
- **Siguiente paso:** continuar con la siguiente funcionalidad del proyecto, manteniendo pendiente la documentación de cierre semanal y las pruebas adicionales de estados de error/vacío.



## 55. Cierre de tareas de consulta pública de cursos e integración comprobada

### 2026-12-17 — Revisión de issues y cierre de tareas completadas

- El usuario confirma que la página principal muestra correctamente los tres cursos cargados desde la API. Se considera probada la integración normal de extremo a extremo entre navegador, frontend JavaScript, API PHP, repositorio PDO y MySQL.
- Se revisan las issues abiertas relacionadas directamente con la consulta de cursos:
  - **#2 — Diseñar la página de consulta de cursos:** cerrada como completada. La página principal ya presenta la oferta formativa.
  - **#3 — Mostrar información de los cursos:** cerrada como completada. Las tarjetas muestran nombre, descripción, modalidad y duración.
  - **#4 — Permitir consulta sin iniciar sesión:** cerrada como completada. La consulta pública del catálogo no exige autenticación.
  - **#51 — Consultar información de los cursos:** cerrada como completada. El endpoint accion=cursos obtiene los cursos abiertos y la página los muestra dinámicamente.
- Las cuatro issues se han actualizado en GitHub con estado closed y motivo completed.
- Se mantiene abierta **#1 — RF01 Consultar la oferta formativa**, al ser el requisito funcional general. Su cierre se pospone hasta completar y validar el alcance global de la oferta formativa, no solo la consulta básica ya implementada.
- No se cierran las tareas de gestión/creación/modificación de cursos ni otras funcionalidades que aún no se han desarrollado.
- **Pruebas que respaldan los cierres:** petición GET con HTTP 200 y tres cursos; petición POST rechazada con HTTP 405; comprobación visual en navegador de las tres tarjetas tras actualizar la página.
- **Limitaciones de la validación:** no se han probado todavía visualmente el catálogo vacío, los errores de red/API, otros navegadores ni tamaños de pantalla distintos.
- **Estado:** issues #2, #3, #4 y #51 cerradas; issue #1 y las funcionalidades restantes continúan abiertas.


## 56. Revisión de la siguiente fase: gestión segura de cursos

### 2026-12-17 — Comprobación de dependencias antes de implementar operaciones administrativas

- Se revisan las issues abiertas de gestión de cursos (#5 a #9). Todas continúan pendientes: requisito general de gestión, creación, modificación, información y plazas.
- Se revisa en GitHub `main` el estado del backend y del formulario de acceso.
- `backend/index.php` solo dispone de las acciones `estado` y `cursos`. La acción `cursos` es una consulta GET pública; no existen todavía operaciones de escritura.
- `CursoController` y `CursoRepository` implementan únicamente la lectura de cursos abiertos. No hay métodos de creación ni actualización.
- `frontend/login.php` contiene el formulario de acceso, pero `frontend/js/script.js` únicamente valida que se hayan introducido email y contraseña y muestra que la autenticación no está disponible. No existe autenticación real.
- El esquema de referencia `database/01_creacion.sql` contempla `usuarios.password_hash`, el estado de usuario y la relación `usuario_rol` con `roles`. No se modifica la base de datos.
- Los hashes de los usuarios de prueba están identificados como marcadores no válidos; por tanto, no deben utilizarse como credenciales reales ni permiten validar un inicio de sesión satisfactorio.
- **Decisión de seguridad propuesta:** antes de crear endpoints para dar de alta o modificar cursos, implementar autenticación real en el servidor y autorización de las operaciones administrativas. Las comprobaciones de permisos nunca deben depender únicamente del JavaScript o de ocultar botones.
- **Siguiente paso propuesto:** diseñar e implementar el inicio de sesión de forma incremental, verificando contraseñas con `password_verify`, exigiendo que la cuenta esté activa y estableciendo una sesión segura en servidor. La autorización por rol se abordará antes de habilitar operaciones administrativas.
- **Estado:** revisión estática completada; no se modifica código ni base de datos en esta revisión. La implementación de autenticación queda como siguiente bloque propuesto.


## 57. Implementación inicial del inicio de sesión

### 2026-12-17 — Autenticación mediante PHP, PDO y sesiones

- Se implementa en GitHub `main` una primera versión del inicio de sesión real. Los cambios se guardan en los siguientes archivos:
  - `backend/config/Session.php`: configuración de cookies de sesión (`HttpOnly`, `SameSite=Lax`, `Secure` cuando HTTPS), uso exclusivo de cookies, modo estricto e inicio de sesión PHP.
  - `backend/repositories/UsuarioRepository.php`: búsqueda de usuario por correo con consulta PDO preparada y consulta de roles mediante `usuario_rol` y `roles`.
  - `backend/controllers/LoginController.php`: validación de datos, comprobación de contraseña mediante `password_verify`, exigencia de estado `activo`, consulta de roles y creación de sesión con regeneración del identificador.
  - `backend/index.php`: nueva acción `login`, limitada a POST, con recepción de JSON y respuestas HTTP.
  - `frontend/login.php`: formulario con validación HTML, autocompletado semántico y zona de mensajes accesible.
  - `frontend/js/script.js`: envío asíncrono al endpoint de login, bloqueo temporal del botón y presentación del resultado; se conserva la carga dinámica de cursos y la consulta de estado.
  - `docs/03-diseño/funcionamiento-autenticacion.md`: explicación detallada del flujo, responsabilidades, contraseñas, estados, roles, sesiones, respuestas HTTP, seguridad y pruebas pendientes.
- Se utiliza `password_verify()`; no se comparan contraseñas en texto plano ni se generan credenciales ficticias.
- Solo las cuentas con estado `activo` pueden crear una sesión. Los roles recuperados se guardan en la sesión para futuras comprobaciones, pero todavía no se han implementado rutas protegidas ni autorización efectiva por rol.
- El identificador de sesión se regenera tras autenticar correctamente. La cookie se configura con `HttpOnly`, `SameSite=Lax` y `Secure` cuando la conexión usa HTTPS.
- **Protección HTTPS:** el controlador rechaza el inicio de sesión desde conexiones externas que no sean HTTPS (HTTP 426). Se permite loopback (`127.0.0.1` o `::1`) para pruebas locales desde el propio servidor. La URL pública conocida del proyecto usa HTTP, por lo que habrá que configurar HTTPS antes de poder iniciar sesión desde un navegador externo.
- **Limitación de datos:** los hashes actuales de las cuentas de prueba son marcadores no válidos. No se modifican usuarios ni contraseñas en MySQL. No es posible probar un inicio de sesión correcto hasta disponer de una cuenta de prueba con un hash real generado mediante PHP.
- No se ha desplegado ningún archivo en AWS ni se ha ejecutado todavía `php -l`, pruebas HTTP o pruebas desde navegador. Los cambios están implementados y revisados estáticamente en GitHub `main`, no probados en ejecución.
- No se modifica el esquema, los datos de MySQL, la configuración privada ni los permisos del servidor.
- **Pendiente para retomar:** copiar los archivos al servidor WEB; ejecutar `php -l`; probar método no permitido y credenciales inválidas desde loopback; configurar HTTPS; establecer de forma segura un hash real para una cuenta de prueba; probar el acceso correcto y persistencia de sesión. Después se podrá implementar logout y autorización por rol.
- **Estado:** código de autenticación inicial y documentación creados en GitHub `main`; despliegue y pruebas pendientes.

## 58. Decisión temporal de permitir el inicio de sesión por HTTP

### 2026-12-17 — Adaptación a la IP pública dinámica de AWS

- Se confirma que el proyecto se está utilizando mediante una IP pública dinámica de AWS y que actualmente no se dispone de dominio propio ni de posibilidad de asignar una Elastic IP.
- El usuario decide no contratar ni configurar una Elastic IP por ahora y solicita dejar el login preparado para funcionar sin HTTPS.
- Se acuerda permitir temporalmente el inicio de sesión por HTTP para poder probar la funcionalidad desde el navegador, manteniendo las demás medidas implementadas: validación de entradas, consultas preparadas, verificación mediante password_verify, comprobación del estado activo, sesiones en servidor, regeneración del identificador y atributos de cookie disponibles.
- Se elimina del controlador la condición que devolvía HTTP 426 cuando una petición externa no utilizaba HTTPS. La validación de método POST permanece en el enrutador.
- Riesgo aceptado y documentado: HTTP no cifra las credenciales ni la cookie de sesión durante el tránsito. Las contraseñas generadas exclusivamente para pruebas reducen el impacto de reutilización, pero no evitan que puedan ser interceptadas. No deben utilizarse contraseñas personales ni credenciales reutilizadas, y no se considera apto para producción.
- Cuando se habilite HTTPS en el futuro, deberá volver a exigirse una conexión segura en el controlador y comprobarse que la cookie de sesión incorpora Secure.
- Se actualiza la documentación de funcionamiento de autenticación para reflejar esta decisión y sus límites.
- No se modifica la base de datos, sus datos, la configuración de AWS ni los permisos del servidor.
- Estado: cambio preparado en GitHub main; pendiente de copiar LoginController.php actualizado al servidor WEB, ejecutar php -l, probar el login desde el navegador con una cuenta de prueba cuyo hash sea válido y comprobar la persistencia de sesión. Las pruebas HTTP anteriores (GET 405 y POST 401 con credenciales ficticias) siguen siendo válidas para la versión desplegada antes de este cambio.


## 59. Prueba del login por HTTP tras retirar el bloqueo HTTPS

### 2026-12-17 — Comprobación desde el servidor WEB

- El usuario confirma que `php -l` no detecta errores de sintaxis en `backend/controllers/LoginController.php`, después de copiar la versión actualizada al servidor WEB.
- Se ejecuta desde el servidor WEB una petición POST local a `http://localhost/api.php?accion=login`, con correo y contraseña ficticios.
- La API responde **HTTP 401 Unauthorized** y devuelve el mensaje genérico de credenciales no válidas.
- **Resultado:** la petición ya no recibe HTTP 426 por utilizar HTTP. El endpoint procesa el login y rechaza las credenciales ficticias como se esperaba.
- El HTTP 401 no demuestra un inicio de sesión correcto: los hashes de las cuentas de prueba siguen siendo marcadores ficticios y no permiten validar una contraseña real.
- No se modifica la base de datos, sus datos, la configuración de AWS ni los permisos del servidor.
- **Estado:** retirada del bloqueo HTTPS comprobada en loopback; sintaxis PHP comprobada; autenticación correcta y persistencia de sesión todavía pendientes.
- **Siguiente paso:** revisar la estructura y los datos no sensibles necesarios para preparar una cuenta de prueba con un hash real. Antes de ejecutar cualquier INSERT o UPDATE en MySQL se solicitará autorización explícita. No se deben compartir contraseñas por el chat.


## 60. Revisión de la estructura de usuarios para preparar una cuenta de prueba

### 2026-12-17 — Inspección de la tabla usuarios

- El usuario ejecuta `DESCRIBE usuarios` en MySQL Workbench y facilita la estructura de la tabla.
- Se confirma que `id` es clave primaria autoincremental; `nombre`, `apellidos`, `documento_identidad`, `email`, `password_hash` y `estado` son campos obligatorios. `documento_identidad` y `email` tienen índices únicos.
- `password_hash` es `VARCHAR(255)`, adecuado para almacenar hashes generados con `password_hash()` de PHP. El campo `estado` admite `pendiente`, `activo` y `rechazado`; el login requiere una cuenta activa.
- La estructura permite preparar una cuenta de prueba sin modificar el esquema. Todavía no se ha insertado ni actualizado ningún registro.
- **Pendiente:** inspeccionar las estructuras de `roles` y `usuario_rol` y revisar los registros de roles disponibles antes de decidir la asignación. Después se podrá preparar el hash y, con autorización explícita, crear o actualizar la cuenta de prueba.
- No se han compartido ni solicitado contraseñas o datos reales de personas.
- **Estado:** estructura de `usuarios` revisada; estructura de roles y modificación de datos pendientes.


## 61. Revisión de las tablas de roles y relación usuario-rol

### 2026-12-17 — Inspección de estructura de roles

- El usuario facilita los resultados de `DESCRIBE roles` y `DESCRIBE usuario_rol`.
- `roles` contiene `id` como clave primaria autoincremental y `nombre` como campo obligatorio único (`VARCHAR(30)`).
- `usuario_rol` contiene `usuario_id` y `rol_id`, ambos obligatorios y formando una clave primaria compuesta. La tabla representa la asignación de uno o varios roles a cada usuario.
- Junto con la revisión previa de `usuarios`, queda identificada la estructura necesaria para preparar una cuenta de prueba y relacionarla con un rol existente.
- **Pendiente:** consultar los nombres e identificadores de roles existentes y comprobar si ya existe un usuario de prueba adecuado, evitando duplicar emails o documentos. No se han modificado datos ni esquema.
- Cualquier INSERT o UPDATE requerirá autorización explícita del usuario.
- **Estado:** estructuras de `usuarios`, `roles` y `usuario_rol` revisadas; consulta de registros y preparación de cuenta pendientes.


## 62. Definición de la cuenta de prueba de alumno

### 2026-12-17 — Datos acordados para la cuenta de pruebas

- Se acuerda crear una cuenta nueva de pruebas con nombre `Alumno`, apellidos `Prueba`, email `alumno.prueba@campuslamar.es` y documento ficticio `TEST-CAMPUS-001`.
- La cuenta tendrá estado `activo` y se le asignará el rol existente `alumno` (ID 3).
- La contraseña no se solicitará ni se compartirá por chat. Se generará en el servidor y se almacenará exclusivamente como hash mediante `password_hash()`.
- Antes de insertar, queda pendiente comprobar que el email y el documento no estén ya registrados.
- **Estado:** datos de la cuenta definidos; todavía no se ha modificado la base de datos. La inserción y asignación del rol se realizarán después de comprobar duplicados.


## 63. Inserción de la cuenta de prueba de alumno

### 2026-12-17 — Cuenta de prueba creada en MySQL

- El usuario confirma que ha ejecutado el INSERT transaccional para crear la cuenta `Alumno Prueba` con email `alumno.prueba@campuslamar.es`, documento ficticio `TEST-CAMPUS-001` y estado `activo`.
- También confirma la asignación del rol `alumno` (ID 3) mediante la tabla `usuario_rol`.
- La contraseña se incorporó como hash generado localmente con PHP; no se ha compartido ni documentado el hash o la contraseña.
- **Pendiente:** verificar mediante SELECT que el usuario existe y que la relación con el rol es correcta. Después probar el inicio de sesión desde el navegador y comprobar la sesión.
- **Estado:** inserción confirmada por el usuario; verificación de registros y prueba de autenticación pendientes.


## 64. Verificación de la cuenta de prueba

### 2026-12-17 — Registro de alumno visible en MySQL

- Tras ejecutar la inserción transaccional, el usuario realiza la consulta de comprobación en MySQL Workbench y confirma que la cuenta de prueba aparece en los resultados.
- Queda verificada la existencia del registro de usuario en la tabla consultada.
- La contraseña y su hash no se muestran ni se incorporan a la documentación.
- **Pendiente:** probar el inicio de sesión desde el formulario web con el correo y la contraseña de prueba, comprobar la respuesta de autenticación y verificar que la sesión se mantiene tras navegar o recargar.
- **Estado:** cuenta creada y registro visible según confirmación del usuario; login correcto y persistencia de sesión pendientes.


## 65. Prueba de autenticación correcta y revisión del comportamiento del formulario

### 2026-12-17 — Prueba de login desde el navegador y pausa de la verificación de sesión

- El usuario prueba desde el formulario web la cuenta de prueba creada para Campus La Mar, utilizando el correo acordado y la contraseña generada localmente.
- El formulario muestra un mensaje indicando que la contraseña es correcta / que el inicio de sesión se ha realizado correctamente, pero permanece en la propia página de login.
- Se revisa el contenido de GitHub `main` de `frontend/js/script.js`, `frontend/login.php` y `backend/controllers/LoginController.php`.
- En el JavaScript, tras recibir una respuesta HTTP correcta con `data.status === 'success'`, se muestra un mensaje de éxito y se ejecuta `loginForm.reset()`. No existe ninguna redirección ni navegación a una página privada. Por tanto, permanecer en el formulario es el comportamiento programado actualmente y no demuestra por sí solo un fallo de autenticación.
- El controlador, cuando las credenciales son válidas y la cuenta está activa, consulta los roles, inicia la sesión PHP, regenera el identificador con `session_regenerate_id(true)` y guarda los datos del usuario y sus roles en `$_SESSION['usuario']`.
- El usuario decide dejar el trabajo aquí por hoy. No se realiza la comprobación propuesta en las herramientas de desarrollador para confirmar el código HTTP de la petición, la recepción de la cookie de sesión ni la persistencia de la sesión entre peticiones.
- **Resultado conocido:** el formulario muestra el mensaje de éxito; el código revisado no redirige a otra página. La creación y persistencia efectiva de la sesión en el navegador todavía no se han verificado de extremo a extremo.
- **No se modifica** código, configuración de AWS, esquema ni datos de MySQL durante esta última comprobación.
- **Pendiente para retomar:** revisar en Network la respuesta de `api.php?accion=login` (esperada HTTP 200 en el caso correcto), comprobar en la respuesta la cabecera de cookie de sesión y verificar que el navegador la conserva y la envía en una petición posterior. Después se podrá decidir e implementar el destino tras el login y las comprobaciones de autorización que correspondan.
- **Estado:** autenticación básica implementada; credenciales de la cuenta de prueba aceptadas por el formulario según el mensaje mostrado; redirección no implementada; persistencia de sesión pendiente de prueba.
