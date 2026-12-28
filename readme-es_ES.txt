=== Modo sin conexión ===
Contributors: Michele64
Tags: offline, maintenance
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Pone el sitio web fuera de línea: aviso en la barra de administración, imagen de fondo seleccionable y texto libre con un enlace de correo ofuscado.

== Description ==

Modo sin conexión sencillo: los visitantes ven una página de sitio fuera de línea (HTTP 503) y los administradores ven el sitio web como de costumbre. Mientras el modo está activo aparece un aviso rojo en la barra de administración.

* Imagen de fondo de la biblioteca de medios
* Texto libre con un enlace de correo ofuscado: [email]nombre@example.com[/email] o [email=nombre@example.com]Texto del enlace[/email]
* Actualizaciones automáticas mediante GitHub

== Installation ==

1. Sube la carpeta `wp-offline-mode` a `wp-content/plugins/`.
2. Activa el plugin.
3. Configúralo en Ajustes → Modo sin conexión.

== Changelog ==

= 1.3.0 =
* Nuevo: enlace directo — una palabra clave en los ajustes genera un enlace con el que un cliente ve el sitio sin iniciar sesión. La visita crea una cookie HttpOnly y la palabra clave no queda en la barra de direcciones. Validez en días, 0 = hasta cerrar el navegador.
* La cookie solo contiene un hash de la palabra clave, nunca la palabra en sí; si cambias la palabra, los enlaces existentes dejan de valer.

= 1.2.5 =
* La caja de texto ahora crece con el título: al menos 620 px de ancho, más ancha solo si el título necesita más espacio para una línea. El texto libre mantiene una longitud legible (60ch).
* Una caja alta ya no se corta: la página se desplaza cuando la caja es más alta que la ventana.

= 1.2.4 =
* Nuevo: la caja de texto de la página offline se puede ajustar en ancho y alto (campos «Ancho» y «Alto» en px; vacío = automático: 620 px de ancho, tan alta como el texto).
* Página de ajustes: el campo de texto vuelve a la columna de etiquetas normal (revierte el cambio de 1.2.3).

= 1.2.3 =
* Página de ajustes: el campo de texto ahora ocupa todo el ancho (igual que el título de la página) y la altura se puede arrastrar y se recuerda.

= 1.2.2 =
* Cabecera del plugin: añadido `Update URI` (igual que la URI del plugin), para que las actualizaciones vengan del repositorio de GitHub.

= 1.2.1 =
* Página de ajustes: las etiquetas ahora están alineadas con sus campos.

= 1.2.0 =
* Nuevo: honeypot. La página sin conexión contiene un enlace de correo señuelo oculto que solo leen los bots de spam (activado por defecto; dirección señuelo personalizable, por defecto spam-trap@su-dominio).

= 1.1.5 =
* El botón de correo del editor ahora muestra un icono de sobre en lugar de una «@».

= 1.1.4 =
* El botón de correo del editor ya no depende de que WordPress cargue un archivo de plugin TinyMCE externo (algo que no ocurría en algunas instalaciones); ahora lo añade directamente el script de la página de ajustes, tanto en la pestaña Visual como en la de Texto.

= 1.1.3 =
* El botón de correo del editor ahora siempre es visible (una «@» de texto en lugar de un icono que dependía de la fuente de iconos) y hay además un botón «@ email» en la pestaña Texto del editor.

= 1.1.2 =
* Añadidas traducciones al español, portugués (Brasil), neerlandés, polaco, japonés y chino (simplificado); «Probado hasta» actualizado a WordPress 7.2.

= 1.1.1 =
* Corrección: «Probado hasta» subido a 7.1 (elimina el aviso de compatibilidad en los detalles del plugin). La ventana de detalles ahora muestra el readme-<locale>.txt localizado. La comprobación de actualizaciones solo se ejecuta en el administrador y en cron (Plugin Update Checker 6.0); constante opcional OFFLINE_MODE_GITHUB_TOKEN.

= 1.1.0 =
* Nuevo: botón en la barra de herramientas del editor de texto para insertar un enlace de correo ofuscado (dirección y texto de enlace opcional).

= 1.0.2 =
* Slug del plugin renombrado a wp-offline-mode (carpeta, archivo principal, dominio de texto, repositorio de GitHub).

= 1.0.1 =
* El idioma de origen es ahora el inglés; el alemán se ofrece como traducción.

= 1.0.0 =
* Primera versión.
