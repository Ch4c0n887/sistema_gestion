<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title font-weight-bold text-dark mb-1">
      <span class="page-title-icon bg-primary text-white mr-2 shadow-sm" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:4px;">
        <i class="mdi mdi-account-multiple-plus"></i>
      </span>
      Gestión de Estudiantes
    </h3>
    <p class="text-muted mb-0 ml-5">Registre y administre los datos personales y socioeconómicos</p>
  </div>
</div>

<ul class="nav nav-tabs nav-tabs-custom" id="estudiante-tabs" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" id="tab-nuevo-est-tab" data-toggle="tab" href="#tab-nuevo-est" role="tab">
      <i class="mdi mdi-plus-circle text-primary"></i> Nuevo Estudiante
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" id="tab-lista-est-tab" data-toggle="tab" href="#tab-lista-est" role="tab">
      <i class="mdi mdi-format-list-bulleted text-info"></i> Estudiantes Registrados
    </a>
  </li>
</ul>

<div class="tab-content border-top-0 bg-white shadow-sm mb-4 pt-4 card-custom" id="estudiante-tabsContent">
  
  <div class="tab-pane fade show active" id="tab-nuevo-est" role="tabpanel">
    <form class="FormularioAjax" id="formEstudiante" action="<?php echo APP_URL; ?>router/requestEstudiante.php" method="POST" data-form="save" autocomplete="off">
      
      <div class="card border mb-4 mx-4 shadow-sm">
         <input type="hidden" name="guardarEstudiante" value="1">
        <div class="card-header bg-white border-bottom">
          <h5 class="text-primary font-weight-bold mb-0"><i class="mdi mdi-card-account-details mr-2"></i>Datos Personales</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Cédula (CP) <span class="text-danger">*</span></label>
              <input class="form-control" name="cedula" id="e-cedula" type="text" required placeholder="Ej: V-12345678">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Nombres <span class="text-danger">*</span></label>
              <input class="form-control" name="nombres" id="e-nombres" type="text" required placeholder="Nombres">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Apellidos <span class="text-danger">*</span></label>
              <input class="form-control" name="apellidos" id="e-apellidos" type="text" required placeholder="Apellidos">
            </div>
            
            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Fecha de Nacimiento</label>
              <input class="form-control" name="fecha_nacimiento" id="e-fechaNacimiento" type="date">
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Edad</label>
              <input class="form-control" name="edad" id="e-edad" type="number" min="0" placeholder="Años">
            </div>
            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Sexo</label>
              <select class="form-control" name="sexo" id="e-sexo">
                <option value="">—</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Lugar de Nacimiento</label>
              <input class="form-control" name="lugar_nacimiento" id="e-lugarNacimiento" type="text" placeholder="Ciudad, Estado">
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Teléfono</label>
              <input class="form-control" name="telefono" id="e-telefono" type="tel" placeholder="0412-1234567">
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Correo</label>
              <input class="form-control" name="correo" id="e-correo" type="email" placeholder="usuario@correo.com">
            </div>
            
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Dirección de Habitación</label>
              <input class="form-control" name="direccion_habitacion" id="e-direccionHabitacion" type="text" placeholder="Calle, Urb., Municipio…">
            </div>
          </div>
        </div>
      </div>

      <div class="card border mb-4 mx-4 shadow-sm">
        <div class="card-header bg-white border-bottom">
          <h5 class="text-primary font-weight-bold mb-0"><i class="mdi mdi-briefcase-outline mr-2"></i>Datos Socioeconómicos</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Profesión u Oficio</label>
              <input class="form-control" name="profesion_oficio" id="e-profesion" type="text" placeholder="Ej: Técnico, Obrero…">
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">¿Trabaja?</label>
              <select class="form-control" name="trabaja" id="e-trabaja">
                <option value="">—</option>
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Lugar de Trabajo</label>
              <input class="form-control" name="lugar_trabajo" id="e-lugarTrabajo" type="text" placeholder="Empresa / Institución">
            </div>

            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Carga Familiar (N.º)</label>
              <input class="form-control" name="carga_familiar" id="e-cargaFamiliar" type="number" min="0" placeholder="0">
            </div>
            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Religión</label>
              <input class="form-control" name="religion" id="e-religion" type="text" placeholder="Ej: Católica…">
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">¿Estudia?</label>
              <select class="form-control" name="estudia" id="e-estudia">
                <option value="">—</option>
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Institución Educativa</label>
              <input class="form-control" name="institucion" id="e-institucion" type="text" placeholder="Nombre de la institución">
            </div>
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Grado de Instrucción</label>
              <select class="form-control" name="grado_instruccion" id="e-gradoInstruccion">
                <option value="">—</option>
                <option value="Sin instrucción">Sin instrucción</option>
                <option value="Primaria incompleta">Primaria incompleta</option>
                <option value="Primaria completa">Primaria completa</option>
                <option value="Secundaria incompleta">Secundaria incompleta</option>
                <option value="Secundaria completa">Secundaria completa</option>
                <option value="Técnico Superior">Técnico Superior</option>
                <option value="Universitario">Universitario</option>
                <option value="Postgrado">Postgrado</option>
              </select>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex pb-4 mx-4">
        <button type="submit" class="btn btn-mostaza btn-lg mr-3">
          <i class="mdi mdi-content-save mr-1"></i> Guardar Estudiante
        </button>
        <button type="reset" class="btn btn-secondary btn-lg">
          <i class="mdi mdi-refresh mr-1"></i> Limpiar
        </button>
      </div>
    </form>
  </div>
  
<div class="tab-pane fade" id="tab-lista-est" role="tabpanel">
    <div class="p-4">
      <div class="table-responsive">
        <table class="table table-hover table-bordered table-categorizada" id="tabla-estudiantes">
          <thead>
            <tr>
              <th>Cédula</th>
              <th>Apellidos y Nombres</th>
              <th>Teléfono</th>
              <th>Profesión</th>
              <th>Trabaja</th>
              <th class="text-center">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbody-estudiantes">
            <!-- AQUÍ SE IMPRIME LA LISTA DE ESTUDIANTES DIRECTAMENTE DEL CONTROLADOR -->
            <?php
              $peticionAjax = false; // <-- Agrega esta línea
              require_once "./controllers/estudianteController.php";
              $ins_estudiante = new estudianteController();
              echo $ins_estudiante->lista_estudiante_controller();
            ?>  
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- === ESTRUCTURA ADICIONAL PARA LA CONSULTA / VISUALIZACIÓN === -->
<!-- Modal Modificar Estudiante -->
<div class="modal fade" id="ModalModificarEstudiante" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="mdi mdi-pencil"></i> Modificar Datos del Estudiante</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <!-- Formulario que será procesado por requestEstudiante.php -->
      <form class="FormularioAjax" action="<?php echo APP_URL; ?>router/requestEstudiante.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarEstudiante" value="1">
          <!-- La cédula va oculta porque es la llave primaria en el WHERE del UPDATE -->
          <input type="hidden" name="cedula_up" id="up-cedula">
          
          <h6 class="text-success font-weight-bold mb-3"><i class="mdi mdi-card-account-details"></i> Datos Personales</h6>
          <div class="row">
            <div class="col-md-6 form-group">
              <label>Nombres <span class="text-danger">*</span></label>
              <input class="form-control" name="nombres_up" id="up-nombres" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label>Apellidos <span class="text-danger">*</span></label>
              <input class="form-control" name="apellidos_up" id="up-apellidos" type="text" required>
            </div>
            
            <div class="col-md-3 form-group">
              <label>Fecha Nacimiento</label>
              <input class="form-control" name="fecha_nacimiento_up" id="up-fecha_nacimiento" type="date">
            </div>
            <div class="col-md-2 form-group">
              <label>Edad</label>
              <input class="form-control" name="edad_up" id="up-edad" type="number" min="0">
            </div>
            <div class="col-md-3 form-group">
              <label>Sexo</label>
              <select class="form-control" name="sexo_up" id="up-sexo">
                <option value="">—</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Lugar de Nacimiento</label>
              <input class="form-control" name="lugar_nacimiento_up" id="up-lugar_nacimiento" type="text">
            </div>

            <div class="col-md-4 form-group">
              <label>Teléfono</label>
              <input class="form-control" name="telefono_up" id="up-telefono" type="tel">
            </div>
            <div class="col-md-8 form-group">
              <label>Correo</label>
              <input class="form-control" name="correo_up" id="up-correo" type="email">
            </div>
            
            <div class="col-md-12 form-group">
              <label>Dirección de Habitación</label>
              <input class="form-control" name="direccion_habitacion_up" id="up-direccion" type="text">
            </div>
          </div>

          <hr>
          <h6 class="text-success font-weight-bold mb-3"><i class="mdi mdi-briefcase-outline"></i> Datos Socioeconómicos</h6>
          <div class="row">
            <div class="col-md-4 form-group">
              <label>Profesión u Oficio</label>
              <input class="form-control" name="profesion_oficio_up" id="up-profesion" type="text">
            </div>
            <div class="col-md-2 form-group">
              <label>¿Trabaja?</label>
              <select class="form-control" name="trabaja_up" id="up-trabaja">
                <option value="">—</option>
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label>Lugar de Trabajo</label>
              <input class="form-control" name="lugar_trabajo_up" id="up-lugar_trabajo" type="text">
            </div>

            <div class="col-md-3 form-group">
              <label>Carga Familiar (N.º)</label>
              <input class="form-control" name="carga_familiar_up" id="up-carga" type="number" min="0">
            </div>
            <div class="col-md-3 form-group">
              <label>Religión</label>
              <input class="form-control" name="religion_up" id="up-religion" type="text">
            </div>
            <div class="col-md-2 form-group">
              <label>¿Estudia?</label>
              <select class="form-control" name="estudia_up" id="up-estudia">
                <option value="">—</option>
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Institución Educativa</label>
              <input class="form-control" name="institucion_up" id="up-institucion" type="text">
            </div>
            <div class="col-md-12 form-group mb-0">
              <label>Grado de Instrucción</label>
              <select class="form-control" name="grado_instruccion_up" id="up-grado">
                <option value="">—</option>
                <option value="Sin instrucción">Sin instrucción</option>
                <option value="Primaria incompleta">Primaria incompleta</option>
                <option value="Primaria completa">Primaria completa</option>
                <option value="Secundaria incompleta">Secundaria incompleta</option>
                <option value="Secundaria completa">Secundaria completa</option>
                <option value="Técnico Superior">Técnico Superior</option>
                <option value="Universitario">Universitario</option>
                <option value="Postgrado">Postgrado</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success"><i class="mdi mdi-content-save"></i> Guardar Cambios</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Modal Consulta Estudiante -->
<div class="modal fade" id="ModalConsultaEstudiante" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title"><i class="mdi mdi-eye"></i> Consultar Datos del Estudiante</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        
        <h6 class="text-info font-weight-bold mb-3 border-bottom pb-2"><i class="mdi mdi-card-account-details"></i> Datos Personales</h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Cédula:</strong> <br><span id="c-cedula" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Nombres:</strong> <br><span id="c-nombres" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Apellidos:</strong> <br><span id="c-apellidos" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Fecha Nacimiento:</strong> <br><span id="c-fecha_nacimiento" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Edad:</strong> <br><span id="c-edad" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Sexo:</strong> <br><span id="c-sexo" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Lugar Nacimiento:</strong> <br><span id="c-lugar_nacimiento" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Teléfono:</strong> <br><span id="c-telefono" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Correo:</strong> <br><span id="c-correo" class="text-muted"></span></div>
        </div>
        <div class="row mb-4">
          <div class="col-md-12"><strong>Dirección:</strong> <br><span id="c-direccion" class="text-muted"></span></div>
        </div>
        
        <h6 class="text-info font-weight-bold mb-3 border-bottom pb-2"><i class="mdi mdi-briefcase-outline"></i> Datos Socioeconómicos</h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Profesión/Oficio:</strong> <br><span id="c-profesion" class="text-muted"></span></div>
          <div class="col-md-4"><strong>¿Trabaja?:</strong> <br><span id="c-trabaja" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Lugar de Trabajo:</strong> <br><span id="c-lugar_trabajo" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Carga Familiar:</strong> <br><span id="c-carga" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Religión:</strong> <br><span id="c-religion" class="text-muted"></span></div>
          <div class="col-md-4"><strong>¿Estudia?:</strong> <br><span id="c-estudia" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Institución Educativa:</strong> <br><span id="c-institucion" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Grado de Instrucción:</strong> <br><span id="c-grado" class="text-muted"></span></div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
// Función para poblar el modal con TODOS los datos correspondientes al estudiante seleccionado
function cargarDatosUpdate(boton) {
    let datos = JSON.parse(boton.getAttribute('data-estudiante'));
    
    // Datos Personales
    document.getElementById('up-cedula').value = datos.cedula || '';
    document.getElementById('up-nombres').value = datos.nombres || '';
    document.getElementById('up-apellidos').value = datos.apellidos || '';
    document.getElementById('up-fecha_nacimiento').value = datos.fecha_nacimiento || '';
    document.getElementById('up-edad').value = datos.edad || '';
    
    // Para el sexo, validamos si la BD devolvió la letra (M/F) o la palabra, y ajustamos al select
    let sexoVal = datos.sexo || '';
    if(sexoVal === 'M') sexoVal = 'Masculino';
    if(sexoVal === 'F') sexoVal = 'Femenino';
    document.getElementById('up-sexo').value = sexoVal;
    
    document.getElementById('up-lugar_nacimiento').value = datos.lugar_nacimiento || '';
    document.getElementById('up-telefono').value = datos.telefono || '';
    document.getElementById('up-correo').value = datos.correo || '';
    document.getElementById('up-direccion').value = datos.direccion_habitacion || '';
    
    // Datos Socioeconómicos
    document.getElementById('up-profesion').value = datos.profesion_oficio || '';
    document.getElementById('up-trabaja').value = (datos.trabaja !== null && datos.trabaja !== '') ? datos.trabaja : '';
    document.getElementById('up-lugar_trabajo').value = datos.lugar_trabajo || '';
    document.getElementById('up-carga').value = datos.carga_familiar || '';
    document.getElementById('up-religion').value = datos.religion || '';
    document.getElementById('up-estudia').value = (datos.estudia !== null && datos.estudia !== '') ? datos.estudia : '';
    document.getElementById('up-institucion').value = datos.institucion || '';
    document.getElementById('up-grado').value = datos.grado_instruccion || '';
}

// Función para poblar el modal de SOLO LECTURA (Consulta)
function cargarDatosConsulta(boton) {
    let datos = JSON.parse(boton.getAttribute('data-estudiante'));
    
    document.getElementById('c-cedula').textContent = datos.cedula || 'N/A';
    document.getElementById('c-nombres').textContent = datos.nombres || 'N/A';
    document.getElementById('c-apellidos').textContent = datos.apellidos || 'N/A';
    document.getElementById('c-fecha_nacimiento').textContent = datos.fecha_nacimiento || 'N/A';
    document.getElementById('c-edad').textContent = datos.edad || 'N/A';
    
    // Ajuste visual del sexo
    let sexoVal = datos.sexo || 'N/A';
    if(sexoVal === 'M') sexoVal = 'Masculino';
    if(sexoVal === 'F') sexoVal = 'Femenino';
    document.getElementById('c-sexo').textContent = sexoVal;
    
    document.getElementById('c-lugar_nacimiento').textContent = datos.lugar_nacimiento || 'N/A';
    document.getElementById('c-telefono').textContent = datos.telefono || 'N/A';
    document.getElementById('c-correo').textContent = datos.correo || 'N/A';
    document.getElementById('c-direccion').textContent = datos.direccion_habitacion || 'N/A';
    
    document.getElementById('c-profesion').textContent = datos.profesion_oficio || 'N/A';
    
    // Ajuste visual para los campos booleanos (estudia y trabaja)
    let trabajaTexto = 'N/A';
    if(datos.trabaja == '1') trabajaTexto = 'Sí';
    if(datos.trabaja === '0' || datos.trabaja === 0) trabajaTexto = 'No';
    document.getElementById('c-trabaja').textContent = trabajaTexto;
    
    document.getElementById('c-lugar_trabajo').textContent = datos.lugar_trabajo || 'N/A';
    document.getElementById('c-carga').textContent = datos.carga_familiar || 'N/A';
    document.getElementById('c-religion').textContent = datos.religion || 'N/A';
    
    let estudiaTexto = 'N/A';
    if(datos.estudia == '1') estudiaTexto = 'Sí';
    if(datos.estudia === '0' || datos.estudia === 0) estudiaTexto = 'No';
    document.getElementById('c-estudia').textContent = estudiaTexto;
    
    document.getElementById('c-institucion').textContent = datos.institucion || 'N/A';
    document.getElementById('c-grado').textContent = datos.grado_instruccion || 'N/A';
}
</script>