---
name: ibrsp-estilos
description: Diseñar e inspeccionar los estilos de toda el área de miembros IBRSP en escritorio, tableta y móvil, conservando la identidad visual de reformadasp.org y el portugués brasileño.
---

# IBRSP · Diseño e inspección

Formulários debe contener visualmente Orações y los demás formularios; revisar menú activo y breadcrumbs, sin restaurar Oração como módulo superior. Inspeccionar creador, respuestas, anexos y biblioteca con archivos reales. Un visor que dice ready o muestra un iframe vacío no está validado: comprobar páginas/slides, lectura, ampliación y captura visual. Mantener los visores privados dentro del sistema.

Comprobar que los controles con hidden sigan ocultos aunque usen la clase btn. En Word conservar el estilo responsive del iframe fuera del contenedor que vacía docx-preview. La paginación debe envolver sus botones en anchos intermedios y móviles.

Trabajar en `C:/Users/carlosgil/Desktop/Trabajo/Iglesia Sao Paulo/private_ibrsp`. Leer `AGENTS.md`, `docs/ESTADO_PROJETO.md` y `docs/ESTILOS.md` antes de modificar estilos. Revisar la pantalla actual para conservar las correcciones de Carlos.

Tomar la web IBRSP https://reformadasp.org/ y sus archivos de logo como identidad. Carlos pidió expresamente el mismo degradado de fondo: inspeccionar el gradiente real en la web y registrar sus valores comprobados antes de adaptarlo a login y módulos. No reemplazarlo por un verde plano ni inventar sus tonos. Consultar los tokens documentados y `resources/css/app.css`. No adoptar los estilos de Iglesia Palma. Mantener pt-BR, títulos legibles, acciones claras y colores coherentes entre login, directorio, oración, comunicados y biblioteca. Revisar también el contexto visual de https://reformadasp.org/membros/ al integrar el acceso con WordPress.

Inspeccionar el sistema real en el navegador de Codex a 1440, 1024, 768 y 390 px cuando la superficie lo permita. Probar navegación, formularios, errores, estados vacíos y contenido largo. Corregir desbordamientos, contraste insuficiente, controles pequeños, recortes de fotos y acciones inaccesibles; conservar accesibilidad por teclado y foco visible. Usar iniciales cuando no exista retrato verificado, nunca fotografías aleatorias.

Revisar vistas de miembros y de dirección: ocultar botones no sustituye la autorización del servidor. Los detalles de implementación no forman parte del flujo de un miembro salvo que ayuden a decidir, por ejemplo audiencia de un pedido o descarga restringida.

Después de cambios, construir los activos y recargar la pantalla. Registrar rutas, anchuras y resultados observados con `ibrsp-actualizar`. Si falta acceso a una dimensión o pantalla, describir el límite sin declarar aprobada la inspección completa.

Mantener abiertas solo las URLs en trabajo y la entrega. Tras extraer los estilos de referencia, cerrar esa página; cerrar también comparaciones terminadas y vistas sustituidas.
