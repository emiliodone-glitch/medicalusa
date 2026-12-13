# Benecorp: sitio web de salud y seguros

Tema de WordPress a medida para **benecorpinsurance.com**. Está hecho para el hosting actual (Managed WordPress) y es bilingüe: **el inglés es el idioma principal** (raíz del sitio) y el español está en `/es/`. Usa el logo original de Benecorp.

## Vista previa para el cliente

`dist/benecorp-preview.zip` es una copia estática del sitio para que el cliente lo revise **antes** de instalarlo en WordPress:

- Se descomprime y se abre `index.html` con doble clic. No necesita internet ni servidor.
- Tiene todas las páginas en inglés y español.
- La agenda de citas y los formularios funcionan en modo demostración: se pueden probar, pero no se envía nada.
- Una etiqueta naranja indica que es una vista previa.

![Vista previa](benecorp-health/screenshot.jpg)

## Versión de prueba en Railway

El repositorio trae un `Dockerfile` que monta WordPress con el tema ya activado y una base de datos SQLite (no hace falta MySQL). Al arrancar se instala y configura solo, y el sitio queda marcado para que Google no lo indexe.

1. En railway.com: **New Project → Deploy from GitHub repo** → `emiliodone-glitch/medicalusa`.
2. En el servicio, **Settings → Source → Branch**: `claude/hopeful-dijkstra-p5i04d`.
3. **Variables**: `ADMIN_USER`, `ADMIN_PASSWORD`, `ADMIN_EMAIL`.
4. **Settings → Networking → Generate Domain** (puerto 80 si lo pide).
5. Recomendado: clic derecho sobre el servicio → **Attach volume**, ruta `/var/www/html/wp-content/database`, para que las citas no se borren al volver a desplegar.

Las citas se ven en `/wp-admin` → Appointments. Railway no envía correos sin un servicio SMTP, así que en la prueba los avisos por correo no llegan.

## Datos simulados (reemplazar con los reales)

El sitio trae contenido de ejemplo para que se vea completo. Todo se cambia en **Apariencia → Personalizar → "Benecorp: trust & reviews"**, sin tocar código:

| Qué | Dónde se ve | Formato (una línea por elemento) |
|---|---|---|
| Cifras (años, clientes…) | Portada, bajo la franja azul | `valor|sufijo|texto EN|texto ES` |
| Aseguradoras | Portada, bajo las cifras | `Nombre|URL del logo` (subir el logo en Medios). Solo las que realmente representan |
| Reseñas | Portada y páginas de zona | `Nombre|Ciudad|Estrellas|Texto`. Solo reseñas reales, con permiso |
| Calificación y nº de reseñas de Google | Junto a las reseñas | `4.9` / `180` |
| Enlace de reseñas de Google | Botón "Déjenos una reseña" | URL |
| NPN y estados con licencia | Pie de página | `12345678` / `FL, GA` |
| Video del asesor | Botón "Vea la presentación" | Enlace de YouTube o Vimeo |

También quedan de ejemplo: el correo `info@benecorpinsurance.com`, los 3 artículos del blog y los textos de las páginas de zona (`inc/content-areas.php`).

## Funciones nuevas

- **Cotizador rápido** (`/quote/`, `/es/quote/`): 3 pasos, guarda cada solicitud en **Quotes** en el panel y avisa por correo.
- **Páginas por zona** (`/areas/` y `/areas/hialeah/`, etc.): Miami, Hialeah, Doral, Kendall, Homestead y Miami Gardens.
- **SMS con Twilio** (opcional, **Personalizar → "Benecorp: text messages"**): confirmación al reservar, aviso al confirmar o cancelar, recordatorio 24 h antes y alerta a la oficina por cada cita o cotización. Apagado mientras no se pongan las credenciales.
- **Calendario del asesor**: en **Appointments** aparece un enlace privado para suscribirse desde Google Calendar, Outlook o iPhone; las citas aparecen solas.

## Qué incluye

| Página | Inglés | Español |
|---|---|---|
| Inicio | `/` | `/es/` |
| Todos los servicios | `/services/` | `/es/services/` |
| Detalle de servicio (8) | `/services/medicare/`… | `/es/services/medicare/`… |
| Nosotros | `/about/` | `/es/about/` |
| Contacto y formulario | `/contact/` | `/es/contact/` |
| **Agenda de citas** | `/book/` | `/es/book/` |
| **Herramientas** | `/tools/` | `/es/tools/` |
| Blog | `/blog/` | `/es/blog/` |
| Privacidad | `/privacy/` | `/es/privacy/` |

**Servicios.** Hay 5 de seguros (salud individual y familiar ACA, Medicare, beneficios para empleados, dental y visión, vida) y 3 de salud directa (atención primaria, telemedicina, pruebas preventivas).

**Funciones que van más allá de informar:**
- **Agenda de citas en línea, en tiempo real.** El visitante elige el servicio, la modalidad (oficina, teléfono o video), el día y una hora libre, y recibe un código de confirmación con botones para agregar la cita a Google Calendar o a Apple/Outlook. No se puede reservar dos veces la misma hora. Cada cita llega por correo y queda en **WordPress → Appointments**, con estado (pendiente, confirmada, completada, cancelada) y la opción de avisar al cliente por correo.
- **Estimador de ahorros del Mercado (ACA):** calcula el porcentaje del nivel federal de pobreza según el hogar y el ingreso, y explica a qué ayudas podría calificar.
- **Calculadora de Medicare:** con la fecha de nacimiento muestra la ventana de inscripción de 7 meses y cuántos días faltan.
- **Barra de inscripción abierta** con cuenta regresiva. Se configura en Personalizar y se oculta sola al vencer.
- **Indicador "Abierto / Cerrado"** según el horario de la oficina.

**Otras funciones interactivas:**
- Palabra animada en la portada.
- Cinta de coberturas en movimiento.
- Filtro de servicios.
- Buscador de planes.
- Preguntas frecuentes desplegables.
- Animaciones al desplazar la página.
- Botón flotante de WhatsApp.
- Menú móvil y carrusel de servicios en el teléfono.

**SEO:**
- Títulos y descripciones por página.
- Etiquetas `hreflang` entre las versiones en inglés y español.
- Datos estructurados (InsuranceAgency, MedicalBusiness y FAQ).
- Imagen para redes sociales.

**Formulario de contacto:**
- Envía cada solicitud por correo y además la guarda en **WordPress → Requests**, para no perder ninguna si falla el correo.
- No pide datos médicos.
- Tiene protección contra spam.

**Legal:** el pie de página incluye el aviso de emergencias (911) y el aviso de Medicare que exige CMS. Este último se puede desactivar.

**Identidad:** usa el logo original (`benecorp-health/assets/brand/logo.png` y `logo-white.png`). La propuesta de logo renovado quedó guardada en `brand-proposal/` por si se quiere usar más adelante.

## Instalación en el hosting (Managed WordPress)

1. **Haz una copia de seguridad** del sitio actual, o usa el sitio de pruebas (*staging*) del hosting si está disponible.
2. Descarga `dist/benecorp-health.zip`.
3. En WordPress, ve a **Apariencia → Temas → Añadir nuevo → Subir tema** y elige el zip.
4. Pulsa **Activar**.
5. Ve a **Ajustes → Enlaces permanentes**, elige **Nombre de la entrada** y guarda.
6. Ve a **Apariencia → Personalizar → Benecorp: contact & profile** y completa:
   - teléfono y WhatsApp
   - correo (aquí llegan las solicitudes)
   - dirección y horario
   - enlace de citas externo (opcional; si queda vacío se usa la agenda de citas incorporada)
   - redes sociales
   - nombre y cargo del asesor
7. En **Ajustes → Generales**, pon la zona horaria **America/New_York** (la agenda usa esa hora).
8. En **Apariencia → Personalizar → Benecorp: appointments**, ajusta los días y horarios de atención, la duración de cada cita, el aviso mínimo y los días cerrados.
9. En **Apariencia → Personalizar → Benecorp: announcement bar**, revisa el mensaje y la fecha de fin de la barra de inscripción.
10. Opcional: en **Personalizar → Identidad del sitio**, sube `assets/brand/icon.png` como ícono del sitio.

> Para que el formulario envíe correos de forma fiable, se recomienda un plugin SMTP (por ejemplo, WP Mail SMTP) conectado al correo de la empresa.

## Cómo editar los textos

- Textos generales (portada, nosotros, contacto, preguntas frecuentes, pie de página): `benecorp-health/inc/content-strings.php`
- Servicios (nombre, introducción, beneficios, qué incluye, preguntas frecuentes): `benecorp-health/inc/content-services.php`
- Agenda, herramientas y barra de anuncios: `benecorp-health/inc/content-features.php`
- Fotos: `benecorp-health/assets/img/`
- Colores y diseño: `benecorp-health/assets/css/main.css` (variables al inicio)

Cada texto tiene su versión `en` y `es`. Después de editar, ejecuta `scripts/build-zip.sh` y vuelve a subir el zip. El blog se gestiona desde **Entradas**, como siempre.

## Pendiente de confirmar antes de publicar

- [ ] Teléfono **(786) 277-2576** y ubicación **Miami, Florida**: se tomaron de un directorio público y hay que confirmarlos.
- [ ] Correo de contacto, horario y redes sociales.
- [ ] Nombre y cargo del asesor (en la web aparece "Founder & Lead Advisor" hasta que se complete).
- [ ] Lista final de servicios de salud directos y cómo se prestan.
- [ ] Estados donde tienen licencia, para mencionarlos.
- [ ] Horario real de atención y duración de las citas.
- [ ] Fecha de cierre de la Inscripción Abierta: está puesta al 15 de enero de 2027 (HealthCare.gov), pero una apelación judicial podría cambiarla.
- [ ] Cifras del nivel federal de pobreza en el estimador: usa las guías de 2025 (cobertura 2026). Hay que actualizarlas cada año en `assets/js/main.js`.
- [ ] Revisión de la política de privacidad y de los avisos por un asesor de cumplimiento (HIPAA, CMS para Medicare).
