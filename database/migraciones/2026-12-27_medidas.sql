-- CIMBRA · Convierte entradas.medida (texto) en el catálogo `medidas`
-- Solo para bases creadas antes de este cambio. Ejecutar una sola vez.
-- Conserva las entradas existentes: cada medida ya capturada pasa al catálogo.
USE admin_obra;
SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci;

CREATE TABLE medidas (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(60)  NOT NULL COMMENT '2.44M*2.44M, 3/4", ESTANDAR',
  PRIMARY KEY (id),
  UNIQUE KEY uq_medidas_nombre (nombre)
) ENGINE=InnoDB;

INSERT INTO medidas (id, nombre) VALUES
  (1, '2.44M*2.44M'),
  (2, '1.20M*2.44M'),
  (3, '1.20M*1.20M'),
  (4, '1.60M*1 1/4"'),
  (5, '0.46M*5/8"'),
  (6, '6 M*2"'),
  (7, '2"'),
  (8, '2.7M*1.35M'),
  (9, '2.7M*.9M'),
  (10, '2.7M*.6M'),
  (11, '3.6M'),
  (12, '1.5M'),
  (13, '2M-4M'),
  (14, '2M'),
  (15, '0.5'),
  (16, '2.5M'),
  (17, '1M'),
  (18, 'ESTANDAR'),
  (19, '0.5 M'),
  (20, '1M*2"'),
  (21, '3/4"'),
  (22, '3/4"*6M'),
  (23, '5/8"'),
  (24, '3M'),
  (25, '3M*0.32M'),
  (26, '3M*0.6M'),
  (27, '3M*3M');

-- Medidas capturadas en entradas que no estaban en el Excel
INSERT INTO medidas (nombre)
SELECT DISTINCT e.medida FROM entradas e
LEFT JOIN medidas me ON me.nombre = e.medida
WHERE me.id IS NULL;

ALTER TABLE entradas ADD COLUMN medida_id INT UNSIGNED NULL AFTER unidad_id;
UPDATE entradas e JOIN medidas me ON me.nombre = e.medida SET e.medida_id = me.id;

-- Si alguna entrada quedara sin medida, esto falla antes de borrar la columna de texto
ALTER TABLE entradas
  MODIFY medida_id INT UNSIGNED NOT NULL,
  ADD CONSTRAINT fk_entradas_medida FOREIGN KEY (medida_id) REFERENCES medidas (id);
ALTER TABLE entradas DROP COLUMN medida;

CREATE OR REPLACE VIEW v_entradas AS
SELECT e.id, e.cantidad, u.clave AS unidad, me.nombre AS medida, m.descripcion, e.codigo,
       ma.nombre AS marca, s.nombre AS sistema, e.fecha_recepcion,
       e.evidencia_imagen, e.evidencia_referencia, r.nombre AS responsable
FROM entradas e
JOIN materiales      m  ON m.id  = e.material_id
JOIN unidades_medida u  ON u.id  = e.unidad_id
JOIN medidas         me ON me.id = e.medida_id
JOIN marcas          ma ON ma.id = e.marca_id
LEFT JOIN sistemas   s  ON s.id  = e.sistema_id
JOIN responsables    r  ON r.id  = e.responsable_id;
