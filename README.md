# Benecorp: sitio web de salud y seguros

Tema de WordPress a medida para **benecorpinsurance.com**. Está hecho para el hosting actual (Managed WordPress) y es bilingüe: inglés en la raíz del sitio y español en `/es/`.

![Vista previa](benecorp-health/screenshot.jpg)

## Qué incluye

| Página | Inglés | Español |
|---|---|---|
| Inicio | `/` | `/es/` |
| Todos los servicios | `/services/` | `/es/services/` |
| Detalle de servicio (8) | `/services/medicare/`… | `/es/services/medicare/`… |
| Nosotros | `/about/` | `/es/about/` |
| Contacto y formulario | `/contact/` | `/es/contact/` |
| Blog | `/blog/` | `/es/blog/` |
| Privacidad | `/privacy/` | `/es/privacy/` |

**Servicios.** Hay 5 de seguros (salud individual y familiar ACA, Medicare, beneficios para empleados, dental y visión, vida) y 3 de salud directa (atención primaria, telemedicina, pruebas preventivas).

**Funciones interactivas:**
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

**Identidad:** logo renovado en `benecorp-health/assets/brand/`, en SVG y PNG.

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
   - enlace de citas (Calendly, Cal.com o similar; si queda vacío, los botones llevan al formulario)
   - redes sociales
   - nombre y cargo del asesor
7. Opcional: en **Ajustes → Generales**, revisa el título del sitio. En **Personalizar → Identidad del sitio**, sube `assets/brand/png/icon-app.png` como ícono.

> Para que el formulario envíe correos de forma fiable, se recomienda un plugin SMTP (por ejemplo, WP Mail SMTP) conectado al correo de la empresa.

## Cómo editar los textos

- Textos generales (portada, nosotros, contacto, preguntas frecuentes, pie de página): `benecorp-health/inc/content-strings.php`
- Servicios (nombre, introducción, beneficios, qué incluye, preguntas frecuentes): `benecorp-health/inc/content-services.php`
- Fotos: `benecorp-health/assets/img/`
- Colores y diseño: `benecorp-health/assets/css/main.css` (variables al inicio)

Cada texto tiene su versión `en` y `es`. Después de editar, ejecuta `scripts/build-zip.sh` y vuelve a subir el zip. El blog se gestiona desde **Entradas**, como siempre.

## Pendiente de confirmar antes de publicar

- [ ] Teléfono **(786) 277-2576** y ubicación **Miami, Florida**: se tomaron de un directorio público y hay que confirmarlos.
- [ ] Correo de contacto, horario y redes sociales.
- [ ] Nombre y cargo del asesor (en la web aparece "Founder & Lead Advisor" hasta que se complete).
- [ ] Lista final de servicios de salud directos y cómo se prestan.
- [ ] Estados donde tienen licencia, para mencionarlos.
- [ ] Revisión de la política de privacidad y de los avisos por un asesor de cumplimiento (HIPAA, CMS para Medicare).
