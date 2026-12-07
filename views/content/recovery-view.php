<?php
require_once "./config/APP.php";
require_once "./controllers/recoveryController.php";

if(!isset($_SESSION["recovery_csrf"]) || !is_string($_SESSION["recovery_csrf"])){
    $_SESSION["recovery_csrf"] = bin2hex(random_bytes(32));
}

$recovery = new recoveryController();
$feedback = null;
$requestMethod = $_SERVER["REQUEST_METHOD"] ?? "GET";
$actionInput = $_POST["recovery_action"] ?? "";
$action = $requestMethod === "POST" && is_string($actionInput) ? $actionInput : "";
$resetTokenInput = $_GET["token"] ?? $_POST["reset_token"] ?? "";
$resetToken = is_string($resetTokenInput) ? $resetTokenInput : "";
$resetMode = $resetToken !== "";

if($requestMethod === "POST"){
    $csrfTokenInput = $_POST["csrf_token"] ?? "";
    $csrfToken = is_string($csrfTokenInput) ? $csrfTokenInput : "";
    if(!hash_equals($_SESSION["recovery_csrf"], $csrfToken)){
        $feedback = [
            "status" => "danger",
            "message" => "La solicitud expiró. Recarga la página e inténtalo nuevamente."
        ];
    }elseif($action === "request"){
        $emailInput = $_POST["recovery_email"] ?? "";
        $feedback = $recovery->request_password_reset_controller(
            is_string($emailInput) ? $emailInput : ""
        );
    }elseif($action === "reset"){
        $passwordInput = $_POST["new_password"] ?? "";
        $confirmationInput = $_POST["confirm_password"] ?? "";
        $feedback = $recovery->reset_password_controller(
            $resetToken,
            is_string($passwordInput) ? $passwordInput : "",
            is_string($confirmationInput) ? $confirmationInput : ""
        );
    }else{
        $feedback = [
            "status" => "danger",
            "message" => "No se pudo procesar la solicitud."
        ];
    }
}

$resetTokenValid = $resetMode && $recovery->is_valid_reset_token_controller($resetToken);
?>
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

            <?php if($feedback !== null): ?>
              <div class="alert alert-<?php echo htmlspecialchars($feedback["status"], ENT_QUOTES, "UTF-8"); ?> small" role="status" aria-live="polite">
                <?php echo htmlspecialchars($feedback["message"], ENT_QUOTES, "UTF-8"); ?>
              </div>
            <?php endif; ?>

            <?php if($resetMode): ?>
              <?php if($feedback !== null && $action === "reset" && $feedback["status"] === "success"): ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Contraseña actualizada</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Ya puedes ingresar con tu nueva contraseña.</h6>
                <a class="btn btn-primary w-100" href="<?php echo APP_URL; ?>login/">
                  <i class="mdi mdi-login mr-1" aria-hidden="true"></i> Volver al inicio de sesión
                </a>

              <?php elseif($resetTokenValid): ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Crear nueva contraseña</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Elige una contraseña de entre 7 y 35 caracteres.</h6>
                <form class="pt-2" action="<?php echo APP_URL; ?>recovery/?token=<?php echo rawurlencode($resetToken); ?>" method="POST" autocomplete="off">
                  <input type="hidden" name="recovery_action" value="reset">
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">
                  <input type="hidden" name="reset_token" value="<?php echo htmlspecialchars($resetToken, ENT_QUOTES, "UTF-8"); ?>">

                  <div class="form-group mb-3">
                    <label class="text-dark font-weight-bold" for="newPassword">Nueva contraseña</label>
                    <input
                      type="password"
                      class="form-control form-control-lg"
                      id="newPassword"
                      name="new_password"
                      placeholder="Mínimo 7 caracteres"
                      minlength="7"
                      maxlength="35"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      autocomplete="new-password"
                      style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                      required
                    >
                  </div>

                  <div class="form-group mb-4">
                    <label class="text-dark font-weight-bold" for="confirmPassword">Confirmar nueva contraseña</label>
                    <input
                      type="password"
                      class="form-control form-control-lg"
                      id="confirmPassword"
                      name="confirm_password"
                      placeholder="Repite la nueva contraseña"
                      minlength="7"
                      maxlength="35"
                      pattern="[A-Za-z0-9ñÑ$@.\-]{7,35}"
                      autocomplete="new-password"
                      style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                      required
                    >
                  </div>

                  <div class="mt-3">
                    <button class="btn btn-primary w-100" type="submit">
                      <i class="mdi mdi-content-save mr-1" aria-hidden="true"></i> Guardar contraseña
                    </button>
                  </div>
                </form>

              <?php else: ?>
                <h4 class="text-center font-weight-bold text-dark mb-1">Enlace no válido o vencido</h4>
                <h6 class="font-weight-normal text-muted text-center mb-4">Solicita un nuevo enlace para recuperar el acceso a tu cuenta.</h6>
                <a class="btn btn-primary w-100" href="<?php echo APP_URL; ?>recovery/">
                  <i class="mdi mdi-refresh mr-1" aria-hidden="true"></i> Solicitar otro enlace
                </a>
              <?php endif; ?>

            <?php else: ?>
              <h4 class="text-center font-weight-bold text-dark mb-1">¿Olvidaste tu contraseña?</h4>
              <h6 class="font-weight-normal text-muted text-center mb-4">Ingresa el correo asociado a tu cuenta y te enviaremos un enlace de recuperación.</h6>
              <form class="pt-2" action="<?php echo APP_URL; ?>recovery/" method="POST" autocomplete="off">
                <input type="hidden" name="recovery_action" value="request">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["recovery_csrf"], ENT_QUOTES, "UTF-8"); ?>">

                <div class="form-group mb-4">
                  <label class="text-dark font-weight-bold" for="recoveryEmail">Correo electrónico</label>
                  <input
                    type="email"
                    class="form-control form-control-lg"
                    id="recoveryEmail"
                    name="recovery_email"
                    placeholder="usuario@correo.com"
                    maxlength="80"
                    autocomplete="email"
                    style="background-color: #F9F3E3; border: 1px solid #DFD6BE;"
                    required
                  >
                </div>

                <div class="mt-3">
                  <button class="btn btn-primary w-100" type="submit">
                    <i class="mdi mdi-email-send-outline mr-1" aria-hidden="true"></i> Enviar enlace de recuperación
                  </button>
                </div>
              </form>
            <?php endif; ?>

            <div class="text-center mt-4 pt-2 border-top" style="border-color: #E6DEC8 !important;">
              <a href="<?php echo APP_URL; ?>login/" class="text-dark font-weight-bold small">
                <i class="mdi mdi-arrow-left mr-1" aria-hidden="true"></i> Volver al inicio de sesión
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>