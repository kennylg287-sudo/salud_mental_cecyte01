# Mente Sana CECyTE 01

Plataforma web informativa y de orientación estudiantil sobre salud mental desarrollada
como proyecto escolar en el **CECyTE Plantel 01 Oaxaca**, con consejos prácticos, videos de apoyo, líneas de 
atención y un formulario conectado a MySQL para solicitar orientación o registrar el estado de ánimo.

---

## Autores

- Kenny Germán López García
- Jonathan Rafael Hernández Miguel

---

## Estructura del proyecto

| Archivo / Carpeta | Descripción |
| :--- | :--- |
| `index.php` | Página principal con introducción al bienestar emocional, ejercicio de respiración y accesos a las secciones. |
| `ayuda.php` | Formulario de registro de estado de ánimo y solicitud de orientación conectado a MySQL, junto con canales de apoyo. |
| `consejos.php` | Datos sobre descanso, hábitos de estudio, higiene digital y técnicas para manejar el estrés o la ansiedad. |
| `videos.php` | Selección de videos educativos en español sobre salud mental y manejo del estrés estudiantil. |
| `acerca_de.php` | Información del submódulo, plantel, contacto y participación de los integrantes del equipo. |
| `includes/` | Archivos compartidos como `conexion.php` (`mysqli`), `header.php` y `footer.php`. |
| `database/` | Scripts SQL con la estructura y base de datos del proyecto. |
| `css/estilos.css` | Estilos visuales, diseño en cuadrícula y reglas de diseño del sitio. |
| `img/` | Ilustraciones vectoriales del portal (`apoyo.svg`, `habitos.svg`, `hero_calma.svg`). |

---

## Base de datos y requisitos locales

1. Contar con un entorno local con **PHP** y **MySQL** (como XAMPP) y un editor como Visual Studio Code.
2. Importar el script SQL ubicado en `database/salud_mental_cecyte01.sql` y revisar los datos de conexión en `includes/conexion.php`.
3. Colocar la carpeta `salud_mental_cecyte01` dentro de `htdocs` e iniciar **Apache** y **MySQL** para abrir `http://localhost/salud_mental_cecyte01/` en el navegador.

---

## Convenciones de estilo y documentación

- **DocBlocks (`/** ... */`):** Incluyen `@author`, `@param` y `@return` con su descripción en funciones y archivos clave.
- **Nombres significativos y formato:** Se usan nombres claros, sangría uniforme, líneas cortas y estilos ordenados para facilitar la lectura y revisión del código.

---
