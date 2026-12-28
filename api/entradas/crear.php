<?php
/**
 * POST api/entradas/crear.php  (multipart/form-data)
 * Registra una entrada de material en la tabla `entradas`.
 *
 * Campos: material_id, cantidad, unidad_id, medida_id, codigo?, marca_id, sistema_id?,
 *         fecha_recepcion (AAAA-MM-DD), evidencia_imagen? (archivo), evidencia_referencia?,
 *         responsable_id
 *
 * Respuestas:
 *   201 {ok:true, id}                       registro creado
 *   422 {ok:false, error, errors:{campo:…}} datos inválidos (un mensaje por campo)
 *   500 {ok:false, error}                   fallo de servidor o de base de datos
 */
require __DIR__ . '/../config/db.php';

const MAX_IMAGEN_BYTES = 5 * 1024 * 1024;
const TIPOS_IMAGEN = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Método no permitido.'], 405);
}

// Un archivo mayor que post_max_size deja $_POST vacío: avíselo en lugar de "faltan datos".
if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    json_response(['ok' => false, 'error' => 'La imagen es demasiado grande.',
                   'errors' => ['evidencia_imagen' => 'La imagen supera el tamaño permitido por el servidor.']], 422);
}

$errors = [];

/** Texto recortado; null si viene vacío. */
$text = static fn(string $k): ?string => ($v = trim((string) ($_POST[$k] ?? ''))) === '' ? null : $v;

/** Id entero positivo; null si no es válido. */
$id = static function (string $k): ?int {
    $v = filter_var($_POST[$k] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $v === false ? null : $v;
};

// ---------- Lectura y validación de formato ----------

$materialId    = $id('material_id');
$unidadId      = $id('unidad_id');
$medidaId      = $id('medida_id');
$marcaId       = $id('marca_id');
$responsableId = $id('responsable_id');
$sistemaId     = $id('sistema_id'); // vacío = "no aplica"

if ($materialId === null)    $errors['material_id']    = 'Seleccione el material.';
if ($unidadId === null)      $errors['unidad_id']      = 'Seleccione la unidad.';
if ($medidaId === null)      $errors['medida_id']      = 'Seleccione la medida.';
if ($marcaId === null)       $errors['marca_id']       = 'Seleccione la marca.';
if ($responsableId === null) $errors['responsable_id'] = 'Seleccione quién recibió.';
if ($sistemaId === null && $text('sistema_id') !== null) {
    $errors['sistema_id'] = 'Sistema no válido.';
}

$cantidad = $text('cantidad');
if ($cantidad === null || !preg_match('/^\d{1,8}(\.\d{1,2})?$/', $cantidad) || (float) $cantidad <= 0) {
    $errors['cantidad'] = 'Ingrese una cantidad mayor que 0, con hasta 2 decimales.';
}

$codigo = $text('codigo');
if ($codigo !== null && mb_strlen($codigo) > 50) {
    $errors['codigo'] = 'Máximo 50 caracteres.';
}

$referencia = $text('evidencia_referencia');
if ($referencia !== null && mb_strlen($referencia) > 50) {
    $errors['evidencia_referencia'] = 'Máximo 50 caracteres.';
}

$fecha = $text('fecha_recepcion');
$fechaObj = $fecha ? DateTimeImmutable::createFromFormat('!Y-m-d', $fecha) : false;
if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fecha) {
    $errors['fecha_recepcion'] = 'Ingrese una fecha válida.';
} elseif ($fechaObj > new DateTimeImmutable('today')) {
    $errors['fecha_recepcion'] = 'La fecha de recepción no puede ser futura.';
}

// ---------- Imagen de evidencia (opcional) ----------

$imagen = $_FILES['evidencia_imagen'] ?? null;
$imagenExt = null;
if ($imagen && $imagen['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($imagen['error'] === UPLOAD_ERR_INI_SIZE || $imagen['error'] === UPLOAD_ERR_FORM_SIZE
        || ($imagen['error'] === UPLOAD_ERR_OK && $imagen['size'] > MAX_IMAGEN_BYTES)) {
        $errors['evidencia_imagen'] = 'La imagen no debe pasar de 5 MB.';
    } elseif ($imagen['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($imagen['tmp_name'])) {
        $errors['evidencia_imagen'] = 'No se pudo recibir la imagen. Intente de nuevo.';
    } else {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($imagen['tmp_name']);
        if (!isset(TIPOS_IMAGEN[$mime]) || @getimagesize($imagen['tmp_name']) === false) {
            $errors['evidencia_imagen'] = 'Solo se aceptan imágenes JPG, PNG o WEBP.';
        } else {
            $imagenExt = TIPOS_IMAGEN[$mime];
        }
    }
}

if ($errors) {
    json_response(['ok' => false, 'error' => 'Revise los campos marcados.', 'errors' => $errors], 422);
}

// ---------- Validación contra la base de datos ----------

try {
    $pdo = db();

    $existe = static function (string $tabla, int $valor) use ($pdo): bool {
        $st = $pdo->prepare("SELECT 1 FROM $tabla WHERE id = ?");
        $st->execute([$valor]);
        return (bool) $st->fetchColumn();
    };

    if (!$existe('materiales', $materialId))          $errors['material_id']    = 'El material ya no existe en el catálogo.';
    if (!$existe('unidades_medida', $unidadId))       $errors['unidad_id']      = 'La unidad ya no existe en el catálogo.';
    if (!$existe('medidas', $medidaId))               $errors['medida_id']      = 'La medida ya no existe en el catálogo.';
    if (!$existe('marcas', $marcaId))                 $errors['marca_id']       = 'La marca ya no existe en el catálogo.';
    if (!$existe('responsables', $responsableId))     $errors['responsable_id'] = 'El responsable ya no existe en el catálogo.';

    if ($sistemaId !== null) {
        $st = $pdo->prepare('SELECT marca_id FROM sistemas WHERE id = ?');
        $st->execute([$sistemaId]);
        $marcaDelSistema = $st->fetchColumn();
        if ($marcaDelSistema === false) {
            $errors['sistema_id'] = 'El sistema ya no existe en el catálogo.';
        } elseif ((int) $marcaDelSistema !== $marcaId) {
            $errors['sistema_id'] = 'Ese sistema no pertenece a la marca elegida.';
        }
    }

    if ($errors) {
        json_response(['ok' => false, 'error' => 'Revise los campos marcados.', 'errors' => $errors], 422);
    }

    // ---------- Guardado de la imagen ----------

    $rutaRelativa = null;
    $rutaAbsoluta = null;
    if ($imagenExt !== null) {
        $subcarpeta = 'uploads/evidencias/' . date('Y/m');
        $carpeta = dirname(__DIR__, 2) . '/' . $subcarpeta;
        if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true) && !is_dir($carpeta)) {
            throw new RuntimeException("No se pudo crear $carpeta");
        }
        $nombre = bin2hex(random_bytes(16)) . '.' . $imagenExt;
        $rutaAbsoluta = "$carpeta/$nombre";
        if (!move_uploaded_file($imagen['tmp_name'], $rutaAbsoluta)) {
            throw new RuntimeException("No se pudo mover la imagen a $rutaAbsoluta");
        }
        $rutaRelativa = "$subcarpeta/$nombre";
    }

    // ---------- Inserción ----------

    try {
        $st = $pdo->prepare(
            'INSERT INTO entradas
               (material_id, cantidad, unidad_id, medida_id, codigo, marca_id, sistema_id,
                fecha_recepcion, evidencia_imagen, evidencia_referencia, responsable_id)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $st->execute([
            $materialId, $cantidad, $unidadId, $medidaId, $codigo, $marcaId, $sistemaId,
            $fecha, $rutaRelativa, $referencia, $responsableId,
        ]);
    } catch (Throwable $e) {
        if ($rutaAbsoluta) @unlink($rutaAbsoluta); // no deje imágenes huérfanas
        throw $e;
    }

    json_response(['ok' => true, 'id' => (int) $pdo->lastInsertId()], 201);

} catch (Throwable $e) {
    error_log('entradas/crear: ' . $e->getMessage());
    json_response(['ok' => false, 'error' => 'No se pudo guardar la entrada. Intente de nuevo.'], 500);
}
