---
name: ibrsp-proyecto
description: Retomar el área de miembros Laravel de la Igreja Batista Reformada de São Paulo y consultar su contexto, fuentes, decisiones y estado antes de continuar.
---

# IBRSP · Contexto del proyecto

Carlos pidió una opción administrativa clara dentro de Orações para ver las peticiones enviadas: «Pedidos recebidos», con autor, fecha, audiencia, situación, lectura completa, búsqueda y exportación filtrada. Respeta el acceso de liderazgo existente; queda oculto y bloqueado para miembros y para el administrador en vista de miembro. No inventar peticiones en el servidor para llenar esa pantalla.

Carlos pidió cabecera sticky y después rechazó la versión móvil alta. Conservar una sola fila móvil con logo, cambio de vista siempre visible y hamburguesa; puede encogerse al hacer scroll. No esconder Ver como membro en el menú. Nombre/perfil y Sair van en un panel flotante; el regreso a administración permanece visible. Aplicar siempre criterio de ibrsp-estilos y revisión visual, además de medidas. Mantener escritorio, destinos y anclas funcionales.

Carlos corrigió el color del desplegable: conservar su degradado verde original; el cambio a blanco no fue autorizado. La edición de fichas del directorio abre el pop-up compartido con fondo semitransparente, foto autenticada y validación, manteniendo permisos y página normal alternativa. Entre módulos pidió suavidad sin bloqueos: entrada breve del contenido, con navegación nativa y movimiento reducido respetado.

Carlos pidió una vista más minimalista y formularios de oración/inscripción en ventanas modales con fondo semitransparente. Mantener acceso autenticado, privacidad y validación dentro del diálogo; conservar una página funcional si JavaScript no está disponible. Consultar el estado para distinguir diseño local y publicación comprobada.

Entrada: Carlos quiere conservar el formulario a un lado como estaba originalmente, con el panel verde/logo al otro; rechazó la tarjeta centrada. Reducir texto y adornos sin sustituir esa distribución. En móvil, logo compacto encima del formulario. Mantener el degradado y ayudas funcionales imprescindibles. Corrigió el lema «Soli Deo Gloria» para que fuera menos gótico y armonizara: Georgia en cursiva clásica y ligera sustituye a la blackletter intensa. Conservar el telón del degradado después de autenticar con éxito, breve, sin repetición durante la navegación y con movimiento reducido respetado.

Las cuentas genéricas de revisión deben tener nombres genéricos: el administrador vigente se llama Administrador IBRSP. No usar el nombre personal de Carlos en esa cuenta ni atribuirle personalmente los comunicados importados. Conservar los nombres reales del directorio y los vínculos de autoría; la cabecera y los comunicados leen el nombre de users.

Carlos exige una experiencia elegante y amigable en teléfono para toda la aplicación, con pruebas de navegación y formularios por perfil. La referencia reusable está en ibrsp-estilos; consultar docs/ESTILOS.md y el estado para las anchuras y pantallas efectivamente verificadas, conservando el degradado y los retratos aprobados.

Preferencias del directorio confirmadas el 27/11/2026: 40 fichas por página y retratos mayores, con rostros completos y encuadre individual para equilibrar su escala. Consultar ibrsp-estilos y docs/ESTILOS.md antes de retocar fotos; preservar originales y asociaciones verificadas.

Corrección vigente del 28/11/2026: dos módulos principales, **Orações** (corazón) y **Participação em atividades**. Formulários deja de ser el módulo principal. Orações incluye formulario, seguimiento, impresión y descarga PDF según audiencia; actividades conserva los formularios configurables y sus respuestas privadas. Mantener previsualización autenticada con FilePreview donde haya archivos.

El administrador genérico necesita «Ver como membro», con permisos efectivos de miembro en el servidor y regreso a administración. La vista usa la misma cuenta y una preferencia de sesión; no cambia roles, identidad ni contraseñas. No mostrarle pedidos privados ajenos, borradores o gestión administrativa durante esa vista.

Al alternar Admin/Membro, Carlos exige permanecer en la página del módulo actual, conservando filtros, paginación y ancla. Início se mantiene en Início, pero no es el destino general del botón. Si la pantalla es exclusiva de administración, usar la vista accesible del mismo módulo; Usuarios remite al perfil propio cuando se entra como miembro. El regreso desde un 403 debe restaurar la página administrativa solicitada.

Carlos pidió un poco de gris suave en fondos y bordes, manteniendo predominante el verde y el degradado original. Para WhatsApp eligió publicar automáticamente los avisos detectados y funcionar con su computadora apagada. Consultar el estado de la conexión real: una tarea de Codex o un lector de la laptop no satisface esa independencia. Conservar procedencia y evitar duplicados sin convertir motivos privados de oración en comunicados.

Carlos espera que un aviso nuevo del grupo autorizado llegue al sistema sin pedirlo cada vez. Distinguir acceso a su WhatsApp de vigilancia permanente: una sesión abierta no mantiene al agente ejecutándose ni crea el disparador de recepción. Explicar el estado instalado con claridad; no prometer que se está mirando continuamente por disponer de acceso al navegador.

Carlos preguntó por un sistema separado conectado a su WhatsApp y al hosting. La propuesta investigada es puente en VPS → receptor autenticado en Laravel → Comunicados, manteniendo el portal en el hosting vigente. WAHA es un candidato, no una elección aprobada: conexión por QR y webhooks, cliente no oficial con riesgo de bloqueo. La API oficial de grupos tiene requisitos y límites; consultar docs/OPERACAO.md. La pregunta no autoriza contratar un VPS ni vincular una nueva sesión.

Carlos pidió completar y verificar una tarea y continuar con las otras autorizadas. También exige mantener siempre actualizadas las skills: después de instrucciones, correcciones o avances importantes, aplicar ibrsp-actualizar y sincronizar las copias personales cuando cambien sus instrucciones. La consulta pendiente de Drive no bloquea trabajo independiente. Preferir Codex; autorizó Chrome existente para revisar la cuenta de la iglesia. Verificar la cuenta exacta: Site IBRSP compartida con su Gmail personal no equivale al Drive completo institucional. Una cuenta abierta en Chrome puede requerir su propio login y verificación en Codex.

Carlos pidió guardar los accesos genéricos vigentes en `.env`: `IBRSP_REVIEW_URL`, `IBRSP_ADMIN_EMAIL`, `IBRSP_ADMIN_PASSWORD`, `IBRSP_MEMBER_EMAIL` e `IBRSP_MEMBER_PASSWORD`. La copia privada `storage/app/private/project-context/access-review.json` permite contrastar la última rotación. Pueden haber sido rotadas después de crear los ZIPs: no reutilizar contraseñas ni bases antiguas de una release sobre el ambiente actual. Guardar accesos en .env no equivale a cambiar contraseñas de una base; conservar esa diferencia y mantener sus valores fuera de skills y documentación.

Trabajar en `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Leer primero `AGENTS.md` y `docs/ESTADO_PROJETO.md` de ese workspace. Esos documentos contienen el estado canónico; no inferir que una publicación o conexión pendiente quedó terminada.

La aplicación pertenece a IBRSP, su interfaz es pt-BR y la referencia visual es https://reformadasp.org/, incluido su degradado de fondo. Conservar Laravel 12/Blade y preparar portabilidad a HostGator. Carlos exige la revisión en una URL temporal de su Hostinger; localhost no es una entrega. Consultar el destino y estado documentados antes de cambiar un alojamiento.

Carlos pidió incorporar contenido real verificado de los grupos WhatsApp IBRSP al área privada. No limitar esa revisión a ideas para módulos ni sustituir los contenidos reales por ejemplos. Conservar procedencia y audiencia en archivos privados; no asumir que todos los participantes son miembros confirmados. La página https://reformadasp.org/membros/ es el punto propuesto de acceso desde WordPress; comprobar compatibilidad antes de publicar una integración por iframe.

Leer `docs/REQUISITOS_E_FONTES.md` al evaluar módulos. Prioridades: directorio, comunicados, oración con audiencia explícita y biblioteca EBD. Los módulos de Iglesia Palma son una referencia independiente, no una lista automática de requisitos ni una fuente de datos para IBRSP.

El directorio original ya existe en `storage/app/private/project-archive/sources`: `Diretorio_Membros_IBRSP_Completo.csv`, `DIRETRIO.docx` y retratos. Carlos corrigió expresamente la omisión: cargar las 98 fichas completas, incluyendo familiares que comparten correo y la persona sin correo. Las fichas `members` son independientes de los accesos `users`. No declarar falta de fuente ni sustituir el directorio por ejemplos. Al buscar archivos ignorados usar `rg --files --hidden --no-ignore` dentro de esa carpeta; asociar retratos por nombre o estructura explícita del documento, sin inferir identidades por la cara.

Los accesos están en `.env`; consultar solo los valores necesarios, sin copiarlos a skills o informes. Sus nombres heredados incluyen USER_HOSTINGER/PASSWORD_HOSTINGER, USER_CARLOSGIL/PASSWORD_CARLOGIL y PALMA_ADMIN_USERNAME/PALMA_ADMIN_PASSWORD. El usuario de correo IBRSP está bajo USER_CARLOSGIL. Las fuentes particulares y los archivos de XAMPP se preservan en `storage/app/private/project-archive`.

GitHub confirmó `carlosgilavilez/private_ibrsp` como público en la revisión inicial. Mantener fuera de Git `.env`, bases, fotos, directorios y documentos privados. Para cambios usar `ibrsp-operacion`; para diseño `ibrsp-estilos`; al incorporar instrucciones o terminar una etapa usar `ibrsp-actualizar`.

Mantener abiertas solo las URLs en trabajo y la entrega. Cerrar referencias terminadas, vistas locales sustituidas, duplicados y sesiones vencidas cuando ya no se necesiten; Carlos lo pidió expresamente.
