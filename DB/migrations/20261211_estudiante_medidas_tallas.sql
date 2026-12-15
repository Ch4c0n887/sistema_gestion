ALTER TABLE `estudiante`
  ADD COLUMN `lateralidad` varchar(20) DEFAULT NULL AFTER `edad`,
  ADD COLUMN `peso` decimal(6,2) DEFAULT NULL AFTER `lateralidad`,
  ADD COLUMN `talla` decimal(4,2) DEFAULT NULL AFTER `peso`,
  ADD COLUMN `talla_camisa` varchar(15) DEFAULT NULL AFTER `talla`,
  ADD COLUMN `talla_pantalon` varchar(15) DEFAULT NULL AFTER `talla_camisa`,
  ADD COLUMN `talla_zapatos` varchar(15) DEFAULT NULL AFTER `talla_pantalon`;
