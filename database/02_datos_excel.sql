-- CIMBRA · Registros de docs/CONCENTRADO DE RESGUARDO DE CIMBRA METALICA.xlsx
-- Ejecutar una sola vez, sobre las tablas vacías de 01_esquema.sql
USE admin_obra;
SET NAMES utf8mb4 COLLATE utf8mb4_spanish_ci;
START TRANSACTION;

INSERT INTO unidades_medida (id, clave, nombre) VALUES
  (1, 'PZ', 'Pieza');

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

INSERT INTO entradas (id, material_id, cantidad, unidad_id, medida, marca_id, sistema_id, fecha_recepcion, evidencia_referencia, responsable_id) VALUES
  (1, 1, 44, 1, '2.44M*2.44M', 1, 1, '2026-10-13', 'FIG.19', 1),
  (2, 1, 51, 1, '1.20M*2.44M', 1, 1, '2026-10-13', 'FIG.20', 1),
  (3, 1, 10, 1, '1.20M*1.20M', 1, 1, '2026-10-13', 'FIG.21', 1),
  (4, 2, 100, 1, '1.60M*1 1/4"', 2, NULL, '2026-10-13', 'FIG.22', 1),
  (5, 2, 200, 1, '0.46M*5/8"', 2, NULL, '2026-10-13', 'FIG.23', 1),
  (6, 3, 80, 1, '6 M*2"', 2, NULL, '2026-10-13', 'FIG.24', 1),
  (7, 4, 200, 1, '2"', 2, NULL, '2026-10-13', 'FIG.25', 1),
  (8, 5, 200, 1, '2"', 2, NULL, '2026-10-13', 'FIG.26', 1),
  (9, 1, 37, 1, '2.7M*1.35M', 3, 2, '2026-10-10', 'FIG.1', 1),
  (10, 1, 12, 1, '2.7M*.9M', 3, 2, '2026-10-10', 'FIG.18', 1),
  (11, 1, 3, 1, '2.7M*.6M', 3, 2, '2026-10-10', NULL, 1),
  (12, 6, 40, 1, '3.6M', 3, 3, '2026-10-10', 'FIG.2', 1),
  (13, 7, 40, 1, '1.5M', 3, 3, '2026-10-10', 'FIG.3', 1),
  (14, 8, 16, 1, '2M-4M', 3, 4, '2026-10-10', 'FIG.5', 1),
  (15, 7, 40, 1, '2M', 3, 3, '2026-10-10', 'FIG.13', 1),
  (16, 9, 40, 1, '0.5', 3, 5, '2026-10-10', 'FIG.15', 1),
  (17, 10, 40, 1, '2.5M', 3, 5, '2026-10-10', 'FIG.10', 1),
  (18, 10, 40, 1, '1M', 3, 5, '2026-10-10', 'FIG.10', 1),
  (19, 11, 36, 1, 'ESTANDAR', 3, 5, '2026-10-10', 'FIG.12', 1),
  (20, 12, 126, 1, 'ESTANDAR', 3, 2, '2026-10-10', 'FIG.4', 1),
  (21, 13, 40, 1, '0.5 M', 3, 5, '2026-10-10', 'FIG.15', 1),
  (22, 13, 40, 1, '1M', 3, 5, '2026-10-10', 'FIG.15', 1),
  (23, 14, 12, 1, '1M*2"', 3, 5, '2026-10-10', 'FIG.13', 1),
  (24, 15, 16, 1, 'ESTANDAR', 3, 4, '2026-10-10', 'FIG.7', 1),
  (25, 16, 55, 1, '3/4"', 3, 2, '2026-10-10', 'FIG.6', 1),
  (26, 17, 20, 1, '3/4"', 3, 2, '2026-10-10', 'FIG.14', 1),
  (27, 18, 80, 1, '3/4"*6M', 3, 2, '2026-10-10', 'FIG.13', 1),
  (28, 19, 16, 1, '5/8"', 3, 2, '2026-10-10', 'FIG.8', 1),
  (29, 20, 40, 1, 'ESTANDAR', 3, 3, '2026-10-10', 'FIG.9', 1),
  (30, 21, 4, 1, 'ESTANDAR', 3, 6, '2026-10-10', 'FIG.11', 1),
  (31, 22, 110, 1, '5/8"', 4, 7, '2026-10-10', 'FIG.16', 1),
  (32, 23, 100, 1, '5/8"', 4, 7, '2026-10-10', 'FIG.17', 1),
  (33, 24, 32, 1, '2M', 4, 8, '2026-10-14', 'FIG.27', 1),
  (34, 24, 32, 1, '1.5M', 4, 8, '2026-10-14', 'FIG.28', 1),
  (35, 25, 12, 1, '3M', 4, 8, '2026-10-14', 'FIG.29', 1),
  (36, 26, 8, 1, '2M', 4, 8, '2026-10-14', 'FIG.30', 1),
  (37, 27, 12, 1, '2.5M', 4, 8, '2026-10-14', 'FIG.31', 1),
  (38, 25, 12, 1, '2M', 4, 8, '2026-10-10', 'FIG.1', 2),
  (39, 28, 6, 1, '1M', 4, 8, '2026-10-10', 'FIG.2', 2),
  (40, 13, 6, 1, 'ESTANDAR', 4, 8, '2026-10-10', 'FIG.3', 2),
  (41, 29, 3, 1, '3M*0.32M', 4, 8, '2026-10-10', 'FIG.4', 2),
  (42, 30, 3, 1, '3M*0.6M', 4, 8, '2026-10-10', 'FIG.5', 2),
  (43, 31, 14, 1, '3M*3M', 4, 8, '2026-10-10', NULL, 2),
  (44, 32, 32, 1, '3M', 4, 8, '2026-10-10', NULL, 2);

COMMIT;
