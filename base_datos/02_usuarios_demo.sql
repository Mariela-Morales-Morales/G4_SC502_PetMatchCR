-- Cuentas opcionales para demostracion.
-- Ejecutar una sola vez en una instalacion nueva, despues de 01_datos_mascotas.sql.
USE petmatchcr;

INSERT INTO usuarios (nombre, correo, contrasena, telefono, rol)
VALUES
    ('Adoptante Demo', 'adoptante@petmatchcr.com', '$2y$12$alX0TSinKQQkStvIjSPwYu2556IB3Ff52XBPhHxEMxOWBrqjSgV4q', '8888-0001', 'Adoptante'),
    ('Rescatista Demo', 'rescatista@petmatchcr.com', '$2y$12$u1.RNEtdmDh8PqH/4/gwvOr3f1v4OQZCzz1LdA7IPNR8tsEoQ6iOS', '8888-0002', 'Rescatista'),
    ('Administrador Demo', 'admin@petmatchcr.com', '$2y$12$7xUXy0LDrtMvwLFsbXJnSOPVKUzheuOW66zpK8Z.12zILDLzdQFXy', '8888-0003', 'Administrador');

SELECT id_usuario, nombre, correo, rol FROM usuarios;
