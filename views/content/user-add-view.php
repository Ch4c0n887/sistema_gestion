<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();
  app_require_administrator();

  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();

  $lista_roles_activos = $ins_usuario->obtener_roles_controller();
  $preguntas_seguridad = $ins_usuario->obtener_preguntas_seguridad_controller();
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado estilo estudiante-view -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-account-plus" aria-hidden="true"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Agregar Usuario</h4>
          <p class="text-muted mb-0 welcome-subtitle">Crea una nueva cuenta de usuario con roles validados en el sistema.</p>
        </div>
      </div>
    </div>

    <section class="row">
      <!-- Columna Formulario (col-xl-8) -->
      <div class="col-12 col-xl-8 mb-4">
        <div class="dash-card p-4 h-100">
          <form class="FormularioAjax dash-form" id="formAddUser" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarUsuario" value="1">

            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-account-details text-warning mr-2" aria-hidden="true"></i>Información del Usuario
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="Nombres">Nombres <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="Nombres"
                      name="Nombres_reg"
                      type="text"
                      pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ ]{3,30}"
                      maxlength="30"
                      placeholder="Nombres"
                      required
                    >
                    <div class="invalid-feedback">El campo nombres es obligatorio (3 a 30 letras).</div>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="Apellidos">Apellidos <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="Apellidos"
                      name="Apellidos_reg"
                      type="text"
                      pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ ]{3,30}"
                      maxlength="30"
                      placeholder="Apellidos"
                      required
                    >
                    <div class="invalid-feedback">El campo apellidos es obligatorio (3 a 30 letras).</div>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="Email">Email <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="Email"
                      name="Email_reg"
                      type="email"
                      maxlength="30"
                      placeholder="usuario@correo.com"
                      required
                    >
                    <div class="invalid-feedback">Ingrese un correo electrónico válido.</div>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="Telefono">Teléfono <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="Telefono"
                      name="Telefono_reg"
                      type="tel"
                      inputmode="numeric"
                      pattern="[0-9+]{7,15}"
                      maxlength="15"
                      placeholder="04121234567"
                      required
                    >
                    <div class="invalid-feedback">El campo teléfono es obligatorio (7 a 15 dígitos).</div>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="Rol">Rol <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" id="Rol" name="Rol_reg" required>
                      <option value="" selected disabled>— Seleccione un rol —</option>
                      <?php if(!empty($lista_roles_activos)): ?>
                        <?php foreach ($lista_roles_activos as $rol): ?>
                          <option value="<?php echo htmlspecialchars($rol['rol_id'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($rol['rol_descripcion'], ENT_QUOTES, 'UTF-8'); ?>
                          </option>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </select>
                    <div class="invalid-feedback">Seleccione un rol para el usuario.</div>
                  </div>

                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark" for="username">Usuario <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="username"
                      name="Username_reg"
                      type="text"
                      pattern="[a-zA-Z0-9]{1,35}"
                      maxlength="35"
                      placeholder="Nombre de usuario"
                      required
                    >
                    <div class="invalid-feedback">El campo usuario es obligatorio (letras y números).</div>
                  </div>

                  <div class="col-md-6 form-group mb-md-0">
                    <label class="font-weight-bold text-dark" for="password">Contraseña <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="password"
                      name="Password_reg"
                      type="password"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      minlength="7"
                      maxlength="35"
                      placeholder="Mínimo 7 caracteres"
                      required
                    >
                    <div class="invalid-feedback">El campo contraseña es obligatorio (mínimo 7 caracteres).</div>
                  </div>

                  <div class="col-md-6 form-group mb-0">
                    <label class="font-weight-bold text-dark" for="password_confirm">Confirmar Contraseña <span class="text-gold">*</span></label>
                    <input
                      class="form-control dash-input"
                      id="password_confirm"
                      name="Password_confirm_reg"
                      type="password"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      minlength="7"
                      maxlength="35"
                      placeholder="Repita la contraseña"
                      required
                    >
                    <div class="invalid-feedback">Debe confirmar la contraseña.</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-shield-question text-warning mr-2" aria-hidden="true"></i>Preguntas de Seguridad
                </h6>
                <small class="text-muted">Las tres preguntas deben ser diferentes; las que ya elijas se ocultarán de las siguientes listas.</small>
              </div>
              <div class="card-body">
                <div class="row">
                  <?php for($i = 1; $i <= 3; $i++): ?>
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark" for="Pregunta<?php echo $i; ?>">Pregunta <?php echo $i; ?> <span class="text-gold">*</span></label>
                      <select class="form-control dash-input js-pregunta-seguridad-reg" id="Pregunta<?php echo $i; ?>" name="Pregunta<?php echo $i; ?>_reg" required>
                        <option value="">— Seleccione una pregunta —</option>
                        <?php foreach($preguntas_seguridad as $questionId => $questionText): ?>
                          <option value="<?php echo (int)$questionId; ?>"><?php echo htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark" for="Respuesta<?php echo $i; ?>">Respuesta <?php echo $i; ?> <span class="text-gold">*</span></label>
                      <input class="form-control dash-input" id="Respuesta<?php echo $i; ?>" name="Respuesta<?php echo $i; ?>_reg"
                        type="text" maxlength="100" autocomplete="off" required>
                    </div>
                  <?php endfor; ?>
                </div>
              </div>
            </div>

            <div class="d-flex flex-wrap justify-content-end">
              <button class="btn btn-dash-light px-4 mr-2" type="reset">
                <i class="mdi mdi-refresh mr-1" aria-hidden="true"></i> Cancelar
              </button>
              <button class="btn btn-dash-primary px-4" type="submit">
                <i class="mdi mdi-content-save mr-1" aria-hidden="true"></i> Crear Usuario
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Columna Lista de Verificación (col-xl-4) -->
      <div class="col-12 col-xl-4 mb-4">
        <div class="dash-card p-4 h-100">
          <div class="card dash-subcard h-100 mb-0 shadow-none">
            <div class="card-header dash-subcard-header">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-format-list-checks text-warning mr-2" aria-hidden="true"></i>Lista de Verificación
              </h6>
            </div>
            <div class="card-body">
              <div class="d-flex align-items-start mb-3 pb-3 border-bottom dash-divider">
                <i class="mdi mdi-check-circle text-success mr-3" style="font-size: 1.3rem;" aria-hidden="true"></i>
                <div>
                  <p class="mb-1 font-weight-bold text-dark">Asignar rol</p>
                  <p class="text-muted small mb-0">Comience asignando el rol con los privilegios adecuados.</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-3 pb-3 border-bottom dash-divider">
                <i class="mdi mdi-shield-key text-warning mr-3" style="font-size: 1.3rem;" aria-hidden="true"></i>
                <div>
                  <p class="mb-1 font-weight-bold text-dark">Validar credenciales</p>
                  <p class="text-muted small mb-0">El usuario y contraseña controlan el acceso al sistema.</p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-3 pb-3 border-bottom dash-divider">
                <i class="mdi mdi-shield-question text-warning mr-3" style="font-size: 1.3rem;" aria-hidden="true"></i>
                <div>
                  <p class="mb-1 font-weight-bold text-dark">Preguntas únicas</p>
                  <p class="text-muted small mb-0">Al recuperar acceso se solicitarán 2 de estas 3 preguntas al azar.</p>
                </div>
              </div>
              <div class="d-flex align-items-start">
                <i class="mdi mdi-email-outline text-info mr-3" style="font-size: 1.3rem;" aria-hidden="true"></i>
                <div>
                  <p class="mb-1 font-weight-bold text-dark">Correo de contacto</p>
                  <p class="text-muted small mb-0">Cada usuario debe contar con un correo electrónico único.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

  </div>
</div>

<script>
  function actualizarPreguntasUnicasRegistro() {
    var selects = Array.from(document.querySelectorAll(".js-pregunta-seguridad-reg"));
    var seleccionadas = selects.map(function (sel) { return sel.value; }).filter(Boolean);

    selects.forEach(function (sel) {
      var valorPropio = sel.value;
      Array.from(sel.options).forEach(function (opt) {
        if (!opt.value) {
          opt.hidden = false;
          opt.disabled = false;
          return;
        }
        var usadaEnOtro = seleccionadas.includes(opt.value) && opt.value !== valorPropio;
        opt.hidden = usadaEnOtro;
        opt.disabled = usadaEnOtro;
      });
    });

    if (typeof window.syncSearchableSelects === "function") {
      window.syncSearchableSelects();
    }
  }

  document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("#formAddUser input[pattern]").forEach(function (input) {
      var pat = input.getAttribute("pattern");
      if (pat && pat.indexOf(".'-]") !== -1) {
        input.setAttribute("pattern", "[A-Za-zÁÉÍÓÚÑáéíóúñ ]{3,30}");
      }
    });

    var selectsPreguntas = document.querySelectorAll(".js-pregunta-seguridad-reg");
    selectsPreguntas.forEach(function (sel) {
      sel.addEventListener("change", actualizarPreguntasUnicasRegistro);
    });

    var form = document.getElementById("formAddUser");
    if (form) {
      form.addEventListener("reset", function () {
        setTimeout(actualizarPreguntasUnicasRegistro, 60);
      });
    }

    actualizarPreguntasUnicasRegistro();
  });
</script>