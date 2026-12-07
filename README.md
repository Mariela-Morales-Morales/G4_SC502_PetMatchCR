# G4_SC502_PetMatchCR
Proyecto final de Ambiente Web Cliente Servidor — Grupo 4. PetMatch CR: adopción responsable de mascotas.

## Información académica

- Universidad: Universidad Fidélitas
- Curso: SC-502 Ambiente Web Cliente Servidor
- Grupo: 4
- Profesor: Bryan Jose Cerdas Salas

## Integrantes

- Jorge Antonio Eugarrios Rodríguez - jeugarrios40772@ufide.ac.cr
- Felipe González Martínez - fgonzalez30823@ufide.ac.cr
- Mariela Geovanna Morales Morales - mmorales60138@ufide.ac.cr
- Priscila Rodríguez Mata - prodriguez80843@ufide.ac.cr


## Tecnologías

- HTML5
- CSS3
- JavaScript
- PHP
- MySQL

## Identidad visual

PetMatch CR utilizará una identidad visual moderna, cálida y amigable, que transmita confianza, tranquilidad y compromiso con la adopción responsable de mascotas.

### Paleta de colores

| Color | Código HEX | Uso principal |
|---|---|---|
| Verde principal | `#2F5D50` | Menús, botones y títulos |
| Verde salvia | `#A8BFAF` | Fondos secundarios y detalles |
| Crema cálido | `#F7F3EC` | Fondo general |
| Café chocolate | `#6B4F3A` | Íconos, detalles y acentos |
| Gris oscuro | `#2D2D2D` | Textos principales |
| Blanco | `#FFFFFF` | Tarjetas y formularios |

## Instalación local

1. Iniciar Apache y MySQL (XAMPP).
2. Colocar la carpeta del proyecto dentro de `htdocs` de Apache.
3. En una base nueva, ejecutar `base_datos/petmatchcr.sql` y después `base_datos/01_datos_mascotas.sql` desde MySQL Workbench. No repetir los scripts sobre una base con datos existentes.
4. Copiar `config/conexion_ejemplo.php` como `config/conexion.php` y configurar las credenciales locales. No subir ese archivo a GitHub.
5. Abrir `http://localhost/G4_SC502_PetMatchCR/` (ajustar el nombre de carpeta si corresponde).
6. Registrar tres cuentas de prueba con correos diferentes desde la aplicación. El registro asigna el rol Adoptante. En MySQL Workbench, consultar `SELECT id_usuario, correo, rol FROM usuarios;` y asignar los roles Rescatista y Administrador a las dos cuentas elegidas mediante `UPDATE usuarios SET rol = 'Rescatista' WHERE id_usuario = ...;` y `UPDATE usuarios SET rol = 'Administrador' WHERE id_usuario = ...;`, sustituyendo los puntos por los identificadores correctos. Cerrar sesión y volver a ingresar después de cambiar un rol.
7. Para probar solicitudes recibidas, publicar una mascota con la cuenta Rescatista. Las 30 mascotas iniciales pertenecen a una cuenta de demostración sin acceso. No es necesario cambiar sus propietarios.
8. Verificar que PHP pueda escribir en `uploads/mascotas/` para las fotografías nuevas. Mantener las imágenes y la base de datos al trasladar una instalación con publicaciones propias.

## Cuentas de demostración (solo entorno local)

| Rol | Correo | Contraseña de prueba |
|---|---|---|
| Adoptante | `adoptante@petmatchcr.com` | `PetMatch2026!` |
| Rescatista | `rescatista@petmatchcr.com` | `PetMatch2026!` |
| Administrador | `admin@petmatchcr.com` | `PetMatch2026!` |

No ejecutar el script de demostración en servidores públicos. Las credenciales son conocidas y no deben utilizarse para cuentas reales. El script guarda hashes de las contraseñas y no modifica la cuenta simulada ni las mascotas iniciales.
