<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();

  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();
  $perfil = $ins_usuario->get_profile_controller() ?: [];

  $fotoRel = ltrim(str_replace('\\', '/', (string)($perfil['usuario_foto'] ?? '')), '/');
  $fotoAbs = ($fotoRel !== '' && strpos($fotoRel, 'views/assets/images/profiles/') === 0)
      ? dirname(__DIR__, 2) . '/' . $fotoRel
      : '';
  $tieneFotoCustom = ($fotoAbs !== '' && is_file($fotoAbs));
  $fotoUrl = $tieneFotoCustom
      ? APP_URL . $fotoRel . '?v=' . filemtime($fotoAbs)
      : APP_URL . 'views/assets/images/faces/face28.png';
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-account-circle-outline"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Mi Perfil y Foto de Usuario</h4>
          <p class="text-muted mb-0 welcome-subtitle">Actualiza tu foto de perfil, tus datos personales o tu contraseña de acceso.</p>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- COLUMNA IZQUIERDA: FOTO DE PERFIL -->
      <div class="col-12 col-xl-4 mb-4">
        <div class="dash-card p-4 h-100">
          <div class="card dash-subcard mb-0 shadow-none h-100">
            <div class="card-header dash-subcard-header">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-camera-account text-warning mr-2"></i>Foto de Perfil
              </h6>
            </div>
            <div class="card-body text-center d-flex flex-column justify-content-between">
              <div>
                <div class="mb-3">
                  <img id="preview-foto-perfil"
                       src="<?php echo htmlspecialchars($fotoUrl, ENT_QUOTES, 'UTF-8'); ?>"
                       alt="Foto de perfil actual"
                       style="width:150px;height:150px;object-fit:cover;border-radius:50%;border:4px solid #f6c23e;box-shadow:0 4px 12px rgba(0,0,0,0.12);">
                </div>
                <h6 class="font-weight-bold text-dark mb-0">
                  <?php echo htmlspecialchars(trim(($perfil['usuario_nombre'] ?? '') . ' ' . ($perfil['usuario_apellido'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>
                </h6>
                <small class="text-muted d-block mb-3">
                  @<?php echo htmlspecialchars($perfil['usuario_username'] ?? '', ENT_QUOTES, 'UTF-8'); ?> ·
                  <?php echo htmlspecialchars($perfil['rol_descripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </small>

                <form class="FormularioAjax dash-form text-left" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" enctype="multipart/form-data" data-form="update">
                  <input type="hidden" name="actualizarFotoPerfil" value="1">
                  <div class="form-group">
                    <label class="font-weight-bold text-dark" for="input-foto-perfil">Seleccionar nueva imagen</label>
                    <input type="file"
                           class="form-control dash-input"
                           id="input-foto-perfil"
                           name="foto_perfil"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                           onchange="previsualizarFotoPerfil(this)"
                           required>
                    <small class="text-muted d-block mt-1">Formatos permitidos: JPG, PNG o WEBP (máximo 3 MB).</small>
                  </div>
                  <button type="submit" class="btn btn-dash-primary btn-block">
                    <i class="mdi mdi-upload mr-1"></i> Guardar Foto de Perfil
                  </button>
                </form>
              </div>

              <?php if ($tieneFotoCustom): ?>
                <form class="FormularioAjax mt-3" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" data-form="update">
                  <input type="hidden" name="eliminarFotoPerfil" value="1">
                  <button type="submit" class="btn btn-dash-light btn-block btn-sm">
                    <i class="mdi mdi-restore mr-1"></i> Restaurar foto por defecto
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- COLUMNA DERECHA: DATOS PERSONALES Y CONTRASEÑA -->
      <div class="col-12 col-xl-8 mb-4">
        <div class="dash-card p-4 mb-4">
          <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" data-form="update" autocomplete="off">
            <input type="hidden" name="actualizarPerfil" value="1">
            <div class="card dash-subcard mb-3 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-account-details text-warning mr-2"></i>Datos Personales
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Nombres <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="Nombres_reg" type="text" maxlength="30" required
                           value="<?php echo htmlspecialchars($perfil['usuario_nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Apellidos <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="Apellidos_reg" type="text" maxlength="30" required
                           value="<?php echo htmlspecialchars($perfil['usuario_apellido'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Usuario <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="Username_reg" type="text" maxlength="35" required
                           value="<?php echo htmlspecialchars($perfil['usuario_username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Correo <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="Email_reg" type="email" maxlength="30" required
                           value="<?php echo htmlspecialchars($perfil['usuario_email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                  <div class="col-md-4 form-group mb-0">
                    <label class="font-weight-bold text-dark">Teléfono <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="Telefono_reg" type="tel" inputmode="numeric" pattern="[0-9+]{7,15}" maxlength="15" required
                           value="<?php echo htmlspecialchars($perfil['usuario_telefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                  </div>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-dash-primary px-4">
              <i class="mdi mdi-content-save mr-1"></i> Actualizar Datos Personales
            </button>
          </form>
        </div>

        <div class="dash-card p-4">
          <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" data-form="update" autocomplete="off">
            <input type="hidden" name="actualizarPasswordPerfil" value="1">
            <div class="card dash-subcard mb-3 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-lock-reset text-warning mr-2"></i>Cambiar Mi Contraseña
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Contraseña Actual <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="CurrentPassword_reg" type="password" required>
                  </div>
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nueva Contraseña <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="NewPassword_reg" type="password" minlength="7" maxlength="35" required>
                  </div>
                  <div class="col-md-4 form-group mb-0">
                    <label class="font-weight-bold text-dark">Confirmar Nueva <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="ConfirmPassword_reg" type="password" minlength="7" maxlength="35" required>
                  </div>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-dash-primary px-4">
              <i class="mdi mdi-shield-key-outline mr-1"></i> Cambiar Contraseña
            </button>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function previsualizarFotoPerfil(input) {
  const preview = document.getElementById('preview-foto-perfil');
  if (!input || !input.files || !input.files[0] || !preview) return;
  const file = input.files[0];

  if (file.size > 3 * 1024 * 1024) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({ title: 'Imagen muy pesada', text: 'La foto debe pesar máximo 3 MB.', icon: 'warning', confirmButtonText: 'Aceptar' });
    }
    input.value = '';
    return;
  }

  const reader = new FileReader();
  reader.onload = function (e) {
    preview.src = e.target.result;
  };
  reader.readAsDataURL(file);
}
</script>