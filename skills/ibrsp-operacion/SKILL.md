---
name: ibrsp-operacion
description: Automatizar diagnóstico, desarrollo, verificación, preparación e instalación de la aplicación Laravel de miembros de IBRSP en Hostinger y su posterior traslado a HostGator.
---

# IBRSP · Operación

El administrador genérico de revisión se llama Administrador IBRSP. Al preparar una migración, conservar ese nombre y las credenciales vigentes; no restaurar el nombre personal de un snapshot antiguo. Una corrección del nombre se hace en el perfil de esa cuenta, sin cambiar contraseñas, roles, autores relacionados o fichas reales; no ocultar el problema mediante un autor fijo en las vistas.

Para actualizar esta interfaz móvil, scripts/package-mobile-update.py empaqueta únicamente la lista explícita de código/vistas/build y la geometría privada de retratos ya instalada; excluye banco, .env y fotos. Construir antes con npm run build, comprobar las vistas Blade y aplicar fuera de public_html. Verificar el hash CSS nuevo, la cuenta Membro y las rutas privadas tras extraer. Conservar los cambios paralelos de otros chats y sus encuadres; consultar el estado actualizado antes de empaquetar.

Directorio: mantener paginate(40) y comprobar la búsqueda al cambiar de página. Los retratos usan geometría de encuadre privada en storage/app/private/membros/portrait-framing.json y app/Support/MemberPortraits.php; incluir ambos, la vista y el build al desplegar cambios de retratos. El JSON y las fotos quedan fuera de Git y public_html. No sustituir los originales ni la base para aplicar encuadres; sin configuración, la vista muestra la imagen completa.

Formulários agrupa Orações y formularios configurables. Conservar las URLs de oración, audiencia miembros/liderazgo y autorizaciones del servidor. Los adjuntos de respuestas son privados para autor/liderazgo; los archivos de apoyo siguen la visibilidad del formulario. Nuevos cambios deben preservar los formularios y respuestas ya creados; el ZIP inicial de Formularios antecede al modelo guardado en el navegador.

Visores comunes en FilePreview, componente file-preview y resources/js/file-preview.js. PDF.js, docx-preview y office-kit son locales y cargan por rutas autenticadas; nunca suministrar URLs privadas a visores externos. Word necesita un contenedor separado para sus estilos: renderAsync vacía ese contenedor. Preservar la cabecera CSP del iframe. Un iframe sin scripts muestra canvas como contenido alternativo: para PDF se pinta fuera y se muestra la imagen dentro del iframe. Verificar contenido visible, además de ready.

Continuar las tareas independientes si Drive está bloqueado. Respetar una interrupción obligatoria de herramienta y retomar pendientes después. La copia Git original tiene referencias internas caducadas; consultar el estado y la copia limpia de publicación antes de intentar reparar o borrar referencias.

La instalación remota ya contiene materiales reales. Los ZIPs de la instalación inicial tienen snapshots de banco anteriores: no reextraerlos sobre el ambiente vigente. Preparar actualizaciones parciales preservando base, APP_KEY, senhas y archivos actuales; consultar `docs/OPERACAO.md` para el empaquetado de vistas con fechas UTC y el proceso nativo de extracción en Hostinger.

Entrar al workspace `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Leer `AGENTS.md`, `docs/ESTADO_PROJETO.md` y la sección aplicable de `docs/OPERACAO.md`. Ejecutar el trabajo autorizado hasta obtener un resultado verificable; no confundir preparación con publicación.

Iniciar con `git status --short` y `php artisan ibrsp:diagnostico`, que no muestra credenciales. Conservar modificaciones previas. Si falta configuración de aplicación en esta copia local, `php scripts/bootstrap-local.php --demo` guarda backup y agrega solo las claves ausentes; no usarlo en el servidor ni para regenerar claves existentes.

En el navegador mantener abiertas solo las URLs en trabajo y la entrega. Cerrar páginas ya aprovechadas, duplicadas, sesiones vencidas y localhost sustituido por Hostinger; revisar las pestañas al cambiar de etapa.

Para estructura y código, usar Laravel/Blade y los roles actuales. No habilitar registro público. Archivos y fotos privados se sirven por rutas autenticadas. Pedidos a la dirección no se muestran a otros miembros. Carlos pidió contenido real de WhatsApp en el área privada: verificar fuente, fecha y audiencia, conservar una copia privada y separar los ejemplos. Preparar el ambiente sin `IBRSP_DEMO=true` antes de importar datos reales. El importador `ibrsp:importar-membros archivo.csv` simula por defecto; `--aplicar` grava y `--atualizar` modifica existentes. La pertenencia a un grupo no confirma membresía ni permisos.

Para el directorio usar la fuente original que ya entregó Carlos: CSV, Word y fotografías de `project-archive/sources`, con 98 personas. El importador ahora escribe `members` y admite e-mail vacío o compartido; no crea cuentas `users`, contraseñas ni envíos. `--fotos=carpeta` asocia archivos por nombre y `--fonte=texto` registra la procedencia. Conservar los originales y toda ficha, sin rechazar personas por restricciones propias de la autenticación. Verificar conteo, campos, retratos, búsqueda, permisos y publicación en Hostinger.

Validar con `php artisan test --compact` y `npm run build` cuando corresponda al cambio. En el aislamiento Windows se observó que `is_readable()` falla y bloquea PHPUnit: pedir ejecución del mismo comando fuera del aislamiento con la explicación concreta, sin modificar vendor para eludirlo. Revisar en el navegador Codex y seguir sus APIs de confirmación y entrega.

Empaquetar con `scripts/package-release.php`, que prepara `ibrsp-app` y `public_html` separados y excluye las credenciales personales y fuentes particulares. Usar dependencias sin desarrollo en la copia de empaquetado. Para un destino con datos, hacer backup verificable antes de migrar; nunca `migrate:fresh`. Preservar APP_KEY y archivos privados de cada ambiente. No escribir instaladores web genéricos ni ejecutores de comandos públicos.

En Hostinger verificar si se está en una cuenta delegada antes de operar. Consultar el destino temporal del estado; no reutilizar otra web. La entrega debe ser la URL temporal de Hostinger con login comprobado, no localhost. Distinguir credenciales preparadas de acceso remoto validado. Mantener la aplicación y base fuera de public_html. Si se integra con https://reformadasp.org/membros/, comprobar cookies, autenticación, descargas y móvil antes de afirmar que el iframe funciona. La futura instalación HostGator sigue pendiente hasta recuperar acceso y validar PHP, MySQL y document root. Al terminar, registrar evidencia y pendientes con `ibrsp-actualizar`.
