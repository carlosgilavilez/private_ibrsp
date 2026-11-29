---
name: ibrsp-estilos
description: Diseñar e inspeccionar los estilos de toda el área de miembros IBRSP en escritorio, tableta y móvil, conservando la identidad visual de reformadasp.org y el portugués brasileño.
---

# IBRSP · Diseño e inspección

La cabecera privada debe permanecer sticky al hacer scroll, también en móvil con logo y hamburguesa. Conservar fondo blanco, una sombra discreta y los controles de cuenta. La altura real alimenta scroll-padding-top para no cubrir las anclas. Revisar desplazamiento largo, menú abierto/cerrado y horizontal; limitar la altura del menú con scroll propio para mantener accesibles sus enlaces.

En Orações, liderazgo ve «Pedidos recebidos». Mantener tarjetas sobrias con autor/fecha, persona, audiencia y situación, detalle desplegable de al menos 44 px, filtros apilados en móvil y acciones de impresión/PDF. Probar con datos sintéticos en base aislada y con el estado real del servidor; no llenar producción con ejemplos.

Preferencia de Carlos del 28/11/2026: presentación algo más minimalista, con menos adornos y texto repetido, conservando identidad, contraste y controles táctiles. El envío de oración y la inscripción en actividades deben abrirse como pop-ups sobre fondo semitransparente. Verificar altura y desplazamiento propio, cierre/Escape, foco dentro de la ventana y regreso al activador; conservar lo escrito al validar y mostrar los errores dentro del diálogo.

Corrección vigente de la entrada: Carlos rechazó la tarjeta central sobre el degradado. Conservar el diseño lateral original en escritorio, panel verde/logo a la izquierda y formulario a la derecha; minimalismo significa reducir texto y adornos en esa distribución. Mantener una frase breve de marca sin párrafo promocional ni bienvenida duplicada. En teléfono, logo compacto arriba y formulario debajo. Conservar degradado, bordes grises suaves, labels, errores y aviso breve de revisión/datos ficticios. Verificar recuperación, restablecimiento y 403 por el layout compartido, sin ocultar avisos funcionales ni abrir el teclado automáticamente.

Carlos corrigió «Soli Deo Gloria»: la letra gótica intensa desentonaba. Usar una serif clásica y ligera, Georgia en cursiva de 20–24 px, acorde con los títulos y el lema del menú; no reintroducir blackletter. Al autenticar correctamente, abrir un telón breve de dos paneles con el mismo degradado del fondo; no reproducirlo al fallar la contraseña, recargar o navegar por módulos. Respetar movimiento reducido y no bloquear controles ni depender de JavaScript para descubrir el contenido.

Carlos pidió que toda la aplicación resulte elegante y amigable en teléfono. Revisar acceso, recuperación, inicio, comunicados, directorio, Orações, Participação em atividades, biblioteca, perfil y administración en 320, 360, 390 y 430 px, con cuentas Admin/Membro. Medir innerWidth real antes de registrar la anchura: el override puede afectar a otra pestaña seleccionada. Añadir una revisión horizontal y conservar la presentación de tableta/escritorio. Las comprobaciones con viewport son emulación, no pruebas en un teléfono físico.

Conservar el degradado, superficies claras, campos de texto de al menos 16 px y zonas táctiles principales de al menos 44 px. En teléfono, acceso compacto sin foco automático que abra el teclado, tarjetas del inicio legibles, filtros apilados, títulos completos y acciones que envuelvan sus líneas. No reintroducir las clases oscuras de Breeze en el perfil. Los visores de diapositivas usan una altura compacta; comprobar texto, navegación y ampliación con archivos reales. Abrir/cancelar diálogos y validar campos vacíos sin alterar datos reales ni credenciales.

Carlos corrigió el directorio el 27/11/2026: retratos más grandes, rostros completos y escala visual uniforme ajustando el encuadre de cada foto. El círculo de 56 px con object-position:top cortaba rostros. Conservar el marco de 144 px, revisar acercamiento/alejamiento por imagen y preservar los originales. Los encuadres están en storage/app/private/membros/portrait-framing.json, asociados al archivo ya verificado; MemberPortraits los aplica mediante CSS. Sin encuadre, mostrar la foto completa. No inventar detalle, cambiar identidades ni elegir una persona de una foto grupal sin fuente que la identifique. El directorio carga 40 fichas por página.

Desde la corrección del 28/11/2026, Orações (corazón) y Participação em atividades aparecen separados en menú e inicio; no mantener Formulários como padre. Revisar menú activo, breadcrumbs, títulos largos y acciones de impresión/PDF en teléfono. La vista de miembro del administrador necesita indicación clara y regreso accesible, también en una página 403. Inspeccionar creador, respuestas, anexos y biblioteca con archivos reales. Un visor ready o iframe vacío no está validado: comprobar lectura, páginas/slides, ampliación y captura visual. Mantener los visores privados dentro del sistema.

Alternar administración/miembro debe mantener el módulo y su posición por URL: filtros, página y ancla, en escritorio y teléfono. Verificar el directorio en una página posterior y una búsqueda, además de biblioteca, comunicados, oración y actividades. Las pantallas administrativas sin equivalente mantienen un destino permitido del módulo; no diseñar el botón como regreso al inicio.

Carlos pidió un poco de gris por el color de la iglesia: usarlo suavemente en fondos, bordes y texto secundario, manteniendo el verde y el degradado como identidad predominante. Conservar paneles blancos y contraste de lectura; consultar los tokens vigentes de docs/ESTILOS.md. En PDF conservar papel blanco y jerarquía verde/gris, sin fondos extensos de tinta.

Comprobar que los controles con hidden sigan ocultos aunque usen la clase btn. En Word conservar el estilo responsive del iframe fuera del contenedor que vacía docx-preview. La paginación debe envolver sus botones en anchos intermedios y móviles.

Trabajar en `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Leer `AGENTS.md`, `docs/ESTADO_PROJETO.md` y `docs/ESTILOS.md` antes de modificar estilos. Revisar la pantalla actual para conservar las correcciones de Carlos.

Tomar la web IBRSP https://reformadasp.org/ y sus archivos de logo como identidad. Carlos pidió expresamente el mismo degradado de fondo: inspeccionar el gradiente real en la web y registrar sus valores comprobados antes de adaptarlo a login y módulos. No reemplazarlo por un verde plano ni inventar sus tonos. Consultar los tokens documentados y `resources/css/app.css`. No adoptar los estilos de Iglesia Palma. Mantener pt-BR, títulos legibles, acciones claras y colores coherentes entre login, directorio, oración, comunicados y biblioteca. Revisar también el contexto visual de https://reformadasp.org/membros/ al integrar el acceso con WordPress.

Inspeccionar el sistema real en el navegador de Codex a 1440, 1024, 768 y 390 px cuando la superficie lo permita. Probar navegación, formularios, errores, estados vacíos y contenido largo. Corregir desbordamientos, contraste insuficiente, controles pequeños, recortes de fotos y acciones inaccesibles; conservar accesibilidad por teclado y foco visible. Usar iniciales cuando no exista retrato verificado, nunca fotografías aleatorias.

Revisar vistas de miembros y de dirección: ocultar botones no sustituye la autorización del servidor. Los detalles de implementación no forman parte del flujo de un miembro salvo que ayuden a decidir, por ejemplo audiencia de un pedido o descarga restringida.

Después de cambios, construir los activos y recargar la pantalla. Registrar rutas, anchuras y resultados observados con `ibrsp-actualizar`, y mantener siempre actualizadas las skills afectadas. Si falta acceso a una dimensión o pantalla, describir el límite sin declarar aprobada la inspección completa.

Mantener abiertas solo las URLs en trabajo y la entrega. Tras extraer los estilos de referencia, cerrar esa página; cerrar también comparaciones terminadas y vistas sustituidas.
