-- Para instalación local en la base cospace. Sustituya la contraseña antes de ejecutar.
CREATE USER 'cospace_login_local'@'localhost' IDENTIFIED BY 'CAMBIAR_ANTES_DE_INSTALAR';
GRANT SELECT ON cospace.* TO 'cospace_login_local'@'localhost';
GRANT INSERT, UPDATE, DELETE ON cospace.miembros TO 'cospace_login_local'@'localhost';
GRANT INSERT ON cospace.auditoria TO 'cospace_login_local'@'localhost';
GRANT EXECUTE ON cospace.* TO 'cospace_login_local'@'localhost';
GRANT INSERT ON cospace.usuarios TO 'cospace_login_local'@'localhost';
