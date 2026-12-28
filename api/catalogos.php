<?php
/**
 * GET api/catalogos.php
 * Listas para los selects del formulario de entradas.
 * Los sistemas incluyen marca_id para filtrarlos por la marca elegida.
 */
require __DIR__ . '/config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(['ok' => false, 'error' => 'Método no permitido.'], 405);
}

try {
    $pdo = db();
    json_response([
        'ok'           => true,
        'materiales'   => $pdo->query('SELECT id, descripcion FROM materiales ORDER BY descripcion')->fetchAll(),
        'unidades'     => $pdo->query('SELECT id, clave, nombre FROM unidades_medida ORDER BY nombre')->fetchAll(),
        'medidas'      => $pdo->query('SELECT id, nombre FROM medidas ORDER BY nombre')->fetchAll(),
        'marcas'       => $pdo->query('SELECT id, nombre FROM marcas ORDER BY nombre')->fetchAll(),
        'sistemas'     => $pdo->query('SELECT id, marca_id, nombre FROM sistemas ORDER BY nombre')->fetchAll(),
        'responsables' => $pdo->query('SELECT id, nombre FROM responsables ORDER BY nombre')->fetchAll(),
    ]);
} catch (PDOException $e) {
    error_log('catalogos: ' . $e->getMessage());
    json_response(['ok' => false, 'error' => 'No se pudo conectar con la base de datos.'], 500);
}
