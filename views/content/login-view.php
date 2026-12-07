<div class="container-scroller">
  <div class="container-fluid page-body-wrapper full-page-wrapper">
    <div class="content-wrapper d-flex align-items-center auth" style="background-color: #F7F1E1;">
      <div class="row flex-grow">
        <div class="col-lg-4 col-md-6 col-sm-8 mx-auto">
          <div class="auth-form-light text-left p-4 p-sm-5 shadow-sm" style="background-color: #FAF1E2; border: 1px solid #E6DEC8; border-radius: 10px;">
            <div class="text-center mb-3">
              <a class="brand-logo" href="<?php echo APP_URL; ?>login/">
                <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/1000780653.jpg" alt="Logo">
              </a>
            </div>
            <h4 class="text-center font-weight-bold text-dark mb-1">¡Hola! ¿Listo para iniciar?</h4>
            <h6 class="font-weight-normal text-muted text-center mb-4">Inicia sesión para continuar al sistema.</h6>

            <form class="pt-2" action="" method="POST" autocomplete="off">
              <div class="form-group mb-3">
                <label class="text-dark font-weight-bold" for="loginEmail">Usuario</label>
                <input
                  type="text"
                  class="form-control form-control-lg"
                  id="loginEmail"
                  name="username_login"
                  placeholder="Ingresa tu usuario"
                  pattern="[a-zA-Z0-9]{5,35}"
                  minlength="5"
                  maxlength="35"
                  style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                  required
                >
                <div class="invalid-feedback">Ingresa un nombre de usuario válido (5 a 35 caracteres).</div>
              </div>

              <div class="form-group mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="text-dark font-weight-bold mb-0" for="loginPassword">Contraseña</label>
                  <a class="small font-weight-bold text-warning" href="<?php echo APP_URL; ?>recovery/">¿Olvidaste tu contraseña?</a>
                </div>
                <input
                  type="password"
                  class="form-control form-control-lg"
                  id="loginPassword"
                  name="password_login"
                  placeholder="Ingresa tu contraseña"
                  pattern="[a-zA-Z0-9ñÑ$@.\-]{7,35}"
                  minlength="7"
                  maxlength="35"
                  style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                  required
                >
                <div class="invalid-feedback">La contraseña debe tener al menos 7 caracteres.</div>
              </div>

              <div class="mt-3">
                <button type="submit" class="btn btn-primary w-100">
                  <i class="mdi mdi-login mr-1" aria-hidden="true"></i> Iniciar Sesión
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
    if(isset($_POST['username_login']) && isset($_POST['password_login'])) {
        if(file_exists('./controller/loginController.php')){
            require_once './controller/loginController.php';
        }else{
            require_once './controllers/loginController.php';
        }
        $ins_login = new loginController();
        $ins_login->log_in_controller();
    }
?>