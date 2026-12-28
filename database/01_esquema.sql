-- CIMBRA · Esquema de base de datos (MariaDB 10.4 / XAMPP)
-- Ejecutar primero este archivo y después 02_datos_excel.sql

CREATE DATABASE IF NOT EXISTS admin_obra
  CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE admin_obra;

SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci;

-- ---------- Catálogos (listas desplegables del formulario) ----------

CREATE TABLE unidades_medida (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  clave  VARCHAR(10)  NOT NULL,
  nombre VARCHAR(50)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_unidades_clave (clave)
) ENGINE=InnoDB;

CREATE TABLE medidas (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(60)  NOT NULL COMMENT '2.44M*2.44M, 3/4", ESTANDAR',
  PRIMARY KEY (id),
  UNIQUE KEY uq_medidas_nombre (nombre)
) ENGINE=InnoDB;

-- Tipo de material: la columna DESCRIPCION del Excel
CREATE TABLE materiales (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  descripcion VARCHAR(150) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_materiales_descripcion (descripcion)
) ENGINE=InnoDB;

CREATE TABLE marcas (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_marcas_nombre (nombre)
) ENGINE=InnoDB;

-- Cada sistema pertenece a una marca (BRIO es de ULMA, STENFORM de STEN...)
CREATE TABLE sistemas (
  id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  marca_id INT UNSIGNED NOT NULL,
  nombre   VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sistemas_marca_nombre (marca_id, nombre),
  UNIQUE KEY uq_sistemas_id_marca (id, marca_id),
  CONSTRAINT fk_sistemas_marca FOREIGN KEY (marca_id) REFERENCES marcas (id)
) ENGINE=InnoDB;

CREATE TABLE responsables (
  id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(120) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_responsables_nombre (nombre)
) ENGINE=InnoDB;

-- ---------- Entradas de material ----------

CREATE TABLE entradas (
  id                   INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  material_id          INT UNSIGNED  NOT NULL,
  cantidad             DECIMAL(10,2) NOT NULL,
  unidad_id            INT UNSIGNED  NOT NULL,
  medida_id            INT UNSIGNED  NOT NULL,
  codigo               VARCHAR(50)   NULL,
  marca_id             INT UNSIGNED  NOT NULL,
  sistema_id           INT UNSIGNED  NULL COMMENT 'NULL = no aplica',
  fecha_recepcion      DATE          NOT NULL,
  evidencia_imagen     VARCHAR(255)  NULL COMMENT 'Ruta del archivo, no la imagen',
  evidencia_referencia VARCHAR(50)   NULL COMMENT 'Número de figura del Excel (FIG.19)',
  responsable_id       INT UNSIGNED  NOT NULL,
  creado_en            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_entradas_fecha (fecha_recepcion),
  KEY ix_entradas_codigo (codigo),
  CONSTRAINT ck_entradas_cantidad CHECK (cantidad > 0),
  CONSTRAINT fk_entradas_material    FOREIGN KEY (material_id)    REFERENCES materiales (id),
  CONSTRAINT fk_entradas_unidad      FOREIGN KEY (unidad_id)      REFERENCES unidades_medida (id),
  CONSTRAINT fk_entradas_medida      FOREIGN KEY (medida_id)      REFERENCES medidas (id),
  CONSTRAINT fk_entradas_marca       FOREIGN KEY (marca_id)       REFERENCES marcas (id),
  -- Impide combinar un sistema con una marca que no es la suya
  CONSTRAINT fk_entradas_sistema     FOREIGN KEY (sistema_id, marca_id) REFERENCES sistemas (id, marca_id),
  CONSTRAINT fk_entradas_responsable FOREIGN KEY (responsable_id) REFERENCES responsables (id)
) ENGINE=InnoDB;

-- ---------- Consulta lista para mostrar en pantalla ----------

CREATE VIEW v_entradas AS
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
