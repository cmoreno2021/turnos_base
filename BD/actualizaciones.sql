ALTER TABLE `turnos` ADD `atendido_dato_adic` TEXT NULL AFTER `atendido`, ADD `fecha_nacimiento` DATE NULL AFTER `atendido_dato_adic`, ADD `domicilio` VARCHAR(250) NULL AFTER `fecha_nacimiento`, ADD `georef` VARCHAR(250) NULL AFTER `domicilio`;

ALTER TABLE `turnos` ADD `id_usuario_manual` INT NULL AFTER `id_organismo`;
ALTER TABLE `turnos` ADD CONSTRAINT `carga_manual` FOREIGN KEY (`id_usuario_manual`) REFERENCES `usuarios`(`id_usuario`) ON DELETE RESTRICT ON UPDATE RESTRICT;