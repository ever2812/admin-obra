<?php
/**
 * Modal "Registrar entrada de material" — incluido desde entradas/index.php.
 * Las listas se llenan desde api/catalogos.php y el envío va a api/entradas/crear.php
 * (ver assets/js/entradas.js). Los "name" de cada campo son las columnas de la tabla `entradas`.
 */
?>
  <div class="modal fade modal-sheet" id="modalEntrada" tabindex="-1" aria-labelledby="modalEntradaTitle" aria-hidden="true"
       data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable modal-fullscreen-sm-down">
      <form class="modal-content" id="formEntrada" novalidate enctype="multipart/form-data"
            data-api-catalogos="../../api/catalogos.php" data-api-crear="../../api/entradas/crear.php">

        <header class="modal-header">
          <div>
            <p class="eyebrow eyebrow--dark mb-2"><span aria-hidden="true"></span>Nueva entrada</p>
            <h2 class="modal-title" id="modalEntradaTitle">Registrar entrada de material</h2>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </header>

        <div class="modal-body">

          <!-- Estado de carga / error de los catálogos y del guardado -->
          <div class="form-alert d-none" id="entradaAlert" role="alert" aria-live="assertive">
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
            <span></span>
          </div>

          <!-- 1. Material -->
          <fieldset class="form-section">
            <legend class="form-section__title"><span>1</span>Material recibido</legend>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label" for="material_id">Material <span class="req" aria-hidden="true">*</span></label>
                <select class="form-select" id="material_id" name="material_id" required data-catalog="materiales">
                  <option value="">Cargando…</option>
                </select>
                <div class="invalid-feedback">Seleccione el material.</div>
              </div>

              <div class="col-6 col-sm-4">
                <label class="form-label" for="cantidad">Cantidad <span class="req" aria-hidden="true">*</span></label>
                <input class="form-control num-input" type="number" id="cantidad" name="cantidad"
                       min="0.01" step="0.01" max="99999999.99" inputmode="decimal" placeholder="0" required>
                <div class="invalid-feedback">Ingrese una cantidad mayor que 0.</div>
              </div>

              <div class="col-6 col-sm-3">
                <label class="form-label" for="unidad_id">Unidad <span class="req" aria-hidden="true">*</span></label>
                <select class="form-select" id="unidad_id" name="unidad_id" required data-catalog="unidades">
                  <option value="">…</option>
                </select>
                <div class="invalid-feedback">Seleccione la unidad.</div>
              </div>

              <div class="col-12 col-sm-5">
                <label class="form-label" for="medida_id">Medida <span class="req" aria-hidden="true">*</span></label>
                <select class="form-select" id="medida_id" name="medida_id" required data-catalog="medidas">
                  <option value="">Cargando…</option>
                </select>
                <div class="invalid-feedback">Seleccione la medida.</div>
              </div>
            </div>
          </fieldset>

          <!-- 2. Marca y sistema -->
          <fieldset class="form-section">
            <legend class="form-section__title"><span>2</span>Marca y sistema</legend>
            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <label class="form-label" for="marca_id">Marca <span class="req" aria-hidden="true">*</span></label>
                <select class="form-select" id="marca_id" name="marca_id" required data-catalog="marcas">
                  <option value="">Cargando…</option>
                </select>
                <div class="invalid-feedback">Seleccione la marca.</div>
              </div>

              <div class="col-12 col-sm-6">
                <label class="form-label" for="sistema_id">Sistema</label>
                <select class="form-select" id="sistema_id" name="sistema_id" disabled aria-describedby="sistemaHelp">
                  <option value="">Elija primero la marca</option>
                </select>
                <p class="form-hint" id="sistemaHelp">Solo se listan los sistemas de la marca elegida.</p>
                <div class="invalid-feedback"></div>
              </div>

              <div class="col-12 col-sm-6">
                <label class="form-label" for="codigo">Código <span class="opt">opcional</span></label>
                <input class="form-control" type="text" id="codigo" name="codigo" maxlength="50"
                       placeholder="Código del fabricante" autocapitalize="characters" spellcheck="false">
                <div class="invalid-feedback"></div>
              </div>
            </div>
          </fieldset>

          <!-- 3. Recepción -->
          <fieldset class="form-section">
            <legend class="form-section__title"><span>3</span>Recepción</legend>
            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <label class="form-label" for="fecha_recepcion">Fecha de recepción <span class="req" aria-hidden="true">*</span></label>
                <input class="form-control" type="date" id="fecha_recepcion" name="fecha_recepcion" required>
                <div class="invalid-feedback">Ingrese una fecha válida, no futura.</div>
              </div>

              <div class="col-12 col-sm-6">
                <label class="form-label" for="responsable_id">Recibió <span class="req" aria-hidden="true">*</span></label>
                <select class="form-select" id="responsable_id" name="responsable_id" required data-catalog="responsables">
                  <option value="">Cargando…</option>
                </select>
                <div class="invalid-feedback">Seleccione quién recibió.</div>
              </div>
            </div>
          </fieldset>

          <!-- 4. Evidencia -->
          <fieldset class="form-section">
            <legend class="form-section__title"><span>4</span>Evidencia <span class="opt">opcional</span></legend>
            <div class="row g-3">
              <div class="col-12 col-sm-7">
                <span class="form-label d-block" id="evidenciaLabel">Fotografía</span>
                <label class="dropzone" for="evidencia_imagen" id="dropzone">
                  <input class="visually-hidden" type="file" id="evidencia_imagen" name="evidencia_imagen"
                         accept="image/jpeg,image/png,image/webp" aria-labelledby="evidenciaLabel" aria-describedby="evidenciaHelp">
                  <span class="dropzone__empty">
                    <i class="bi bi-camera" aria-hidden="true"></i>
                    <span><strong>Elegir imagen</strong> o arrastrarla aquí</span>
                    <small id="evidenciaHelp">JPG, PNG o WEBP · máx. 5 MB</small>
                  </span>
                  <span class="dropzone__preview d-none">
                    <img alt="Vista previa de la evidencia">
                    <span class="dropzone__name"></span>
                    <button class="dropzone__remove" type="button" aria-label="Quitar imagen"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
                  </span>
                </label>
                <div class="invalid-feedback"></div>
              </div>

              <div class="col-12 col-sm-5">
                <label class="form-label" for="evidencia_referencia">Referencia</label>
                <input class="form-control" type="text" id="evidencia_referencia" name="evidencia_referencia" maxlength="50"
                       placeholder="FIG.19" autocapitalize="characters" spellcheck="false" aria-describedby="refHelp">
                <p class="form-hint" id="refHelp">Número de figura del concentrado de Excel.</p>
                <div class="invalid-feedback"></div>
              </div>
            </div>
          </fieldset>

        </div>

        <footer class="modal-footer">
          <p class="modal-footer__note"><span class="req">*</span> Campos obligatorios</p>
          <button type="button" class="btn btn-quiet" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-ink" id="entradaSubmit" disabled>
            <span class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
            <span class="btn-label">Guardar entrada</span>
          </button>
        </footer>
      </form>
    </div>
  </div>

  <!-- Confirmación -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="entradaToast" class="toast app-toast" role="status" aria-live="polite" aria-atomic="true" data-bs-delay="6000">
      <div class="toast-body d-flex gap-3">
        <span class="app-toast__icon" aria-hidden="true"><i class="bi bi-check2"></i></span>
        <div>
          <p class="app-toast__title mb-1">Entrada registrada</p>
          <p class="app-toast__text mb-0"></p>
        </div>
        <button class="btn-close ms-auto" type="button" data-bs-dismiss="toast" aria-label="Cerrar"></button>
      </div>
    </div>
  </div>
