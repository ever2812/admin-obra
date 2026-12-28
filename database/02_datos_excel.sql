-- CIMBRA · Registros de docs/CONCENTRADO DE RESGUARDO DE CIMBRA METALICA.xlsx
-- Ejecutar una sola vez, sobre las tablas vacías de 01_esquema.sql
USE admin_obra;
SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci;
START TRANSACTION;

INSERT INTO unidades_medida (id, clave, nombre) VALUES
  (1, 'PZ', 'Pieza');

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

INSERT INTO materiales (id, descripcion) VALUES
  (1, 'PANEL METALICO'),
  (2, 'PERNO ROSCA ESTANDAR (ANCLAS)'),
  (3, 'TUBO GALVANIZADO'),
  (4, 'TUERCAS'),
  (5, 'ARANDELAS'),
  (6, 'PORTA CORREA'),
  (7, 'CORREA'),
  (8, 'STEN PROP H300 25kN'),
  (9, 'BASE REGULABLE'),
  (10, 'BARRA HORIZONTAL'),
  (11, 'BRIDA DOBLE GIRATORIA'),
  (12, 'GRAPA REGULABLE'),
  (13, 'TUBO CON DISCO'),
  (14, 'TUBO LISO'),
  (15, 'SEGURO STEN PRO H300'),
  (16, 'TAPON TUBO CONDUIT'),
  (17, 'CONO TUBO CONDUIT'),
  (18, 'TUBO CONDUIT'),
  (19, 'BARRA DWG 15/17'),
  (20, 'CABEZAL MULTIFUNCION'),
  (21, 'GANCHOS DE IZAJE'),
  (22, 'PLETINA LGW'),
  (23, 'PLACA FIJA LGW'),
  (24, 'HORIZONTAL'),
  (25, 'POSTE'),
  (26, 'PLATAFORMA CON ESCOTILLA'),
  (27, 'RODAPIE'),
  (28, 'HUISILLO CON PLACA'),
  (29, 'PLATAFORMA'),
  (30, 'PLATAFORMA ESCOTILLA'),
  (31, 'DIAGONAL'),
  (32, 'BRAZO');

INSERT INTO marcas (id, nombre) VALUES
  (1, 'EFCO'),
  (2, 'OTRO'),
  (3, 'STEN'),
  (4, 'ULMA');

INSERT INTO sistemas (id, marca_id, nombre) VALUES
  (1, 1, 'PLATE GARDER'),
  (2, 3, 'STENFORM'),
  (3, 3, 'SLABEAM'),
  (4, 3, 'STENPROP'),
  (5, 3, 'STENMAX'),
  (6, 3, 'ULP'),
  (7, 4, 'LGW'),
  (8, 4, 'BRIO');

INSERT INTO responsables (id, nombre) VALUES
  (1, 'JUAN CARLOS'),
  (2, 'ERNESTO');

COMMIT;
