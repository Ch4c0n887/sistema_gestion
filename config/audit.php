<?php
if (!defined('APP_AUDIT_BOOTSTRAPPED')) {
    define('APP_AUDIT_BOOTSTRAPPED', true);

    $__auditMethod = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? ''));
    $__auditScript = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));

    if ($__auditMethod === 'POST' && preg_match('#/router/request([^/]+)\.php$#i', $__auditScript, $__auditMatch)) {
        $__auditRouterSlug = strtolower((string)($__auditMatch[1] ?? ''));
        $__auditSlugNorm   = preg_replace('/[^a-z0-9_-]/', '', $__auditRouterSlug);
        $__auditExcluidos  = ['estado', 'estados', 'municipio', 'municipios', 'parroquia', 'parroquias'];

        if (!in_array($__auditSlugNorm, $__auditExcluidos, true)) {
            if (ob_get_level() === 0) {
                ob_start();
            }

            $__auditPostCopy = $_POST;

            register_shutdown_function(function () use ($__auditRouterSlug, $__auditSlugNorm, $__auditPostCopy) {
                try {
                    if (empty($__auditPostCopy)) {
                        return;
                    }

                    if (class_exists('mainModel', false) && !empty(mainModel::$movimientoRegistradoEnPeticion)) {
                        return;
                    }

                    $rawOutput = (ob_get_level() > 0) ? (string)ob_get_contents() : '';
                    if ($rawOutput === '') {
                        return;
                    }

                    $decoded = json_decode(trim($rawOutput), true);
                    if (!is_array($decoded)) {
                        return;
                    }

                    $tipo   = strtolower((string)($decoded['Tipo'] ?? $decoded['tipo'] ?? ''));
                    $status = strtolower((string)($decoded['status'] ?? ''));
                    $okFlag = ($decoded['ok'] ?? false) === true;
                    if ($tipo !== 'success' && $status !== 'success' && !$okFlag) {
                        return;
                    }

                    $postKeysLower = array_map('strtolower', array_keys($__auditPostCopy));
                    $esSoloConsulta = true;
                    foreach ($postKeysLower as $k) {
                        if (!preg_match('/^(buscar|obtener|listar|cargar|consultar|filtrar|get_|search|term|q$)/', $k)) {
                            $esSoloConsulta = false;
                            break;
                        }
                    }
                    if ($esSoloConsulta) {
                        return;
                    }

                    $mapaModulos = [
                        'estudiante'         => 'Estudiantes',
                        'estudiantes'        => 'Estudiantes',
                        'planilla'           => 'Planillas',
                        'planillas'          => 'Planillas',
                        'profesor'           => 'Profesores',
                        'profesores'         => 'Profesores',
                        'profesorcurso'      => 'Asignación de Cursos',
                        'profesor_curso'     => 'Asignación de Cursos',
                        'profesor-curso'     => 'Asignación de Cursos',
                        'asignacion'         => 'Asignación de Cursos',
                        'asignar'            => 'Asignación de Cursos',
                        'especialidad'       => 'Especialidades',
                        'especialidades'     => 'Especialidades',
                        'motor'              => 'Motores',
                        'programa'           => 'Programas',
                        'curso'              => 'Cursos',
                        'lapso'              => 'Lapsos',
                        'institucion'        => 'Instituciones',
                        'grado'              => 'Grado de Instrucción',
                        'gradoinstruccion'   => 'Grado de Instrucción',
                        'gradointruccion'    => 'Grado de Instrucción',
                        'grado_instruccion'  => 'Grado de Instrucción',
                        'lugartrabajo'       => 'Lugar de Trabajo',
                        'lugar_trabajo'      => 'Lugar de Trabajo',
                        'trabajo'            => 'Lugar de Trabajo',
                        'areaconocimiento'   => 'Área de Conocimiento',
                        'area_conocimiento'  => 'Área de Conocimiento',
                        'area'               => 'Área de Conocimiento',
                        'user'               => 'Usuarios',
                        'usuario'            => 'Usuarios',
                        'login'              => 'Sesión'
                    ];

                    if (isset($mapaModulos[$__auditSlugNorm])) {
                        $modulo = $mapaModulos[$__auditSlugNorm];
                    } else {
                        $modulo = ucwords(trim(preg_replace('/([a-z])([A-Z])/', '$1 $2', str_replace(['_', '-'], ' ', $__auditRouterSlug))));
                        if ($modulo === '') {
                            $modulo = 'General';
                        }
                    }

                    $tituloResp = trim((string)($decoded['Titulo'] ?? $decoded['titulo'] ?? ''));
                    $textoResp  = trim((string)($decoded['Texto'] ?? $decoded['texto'] ?? $decoded['message'] ?? ''));
                    $hayTexto   = strtolower($tituloResp . ' ' . $textoResp . ' ' . implode(' ', $postKeysLower));

                    $accion = 'Operación';
                    if (preg_match('/(eliminar|borrar|delete|quitar|remover)/', $hayTexto)) {
                        $accion = 'Eliminar';
                    } elseif (preg_match('/(cambiar_?estado|cambiarestado|estatus|deshabilitar|habilitar|activar|inactivar|status)/', implode(' ', $postKeysLower))) {
                        if (preg_match('/\b(inactivo|deshabilitad|inhabilitad|desactivad)/i', $textoResp . ' ' . $tituloResp)) {
                            $accion = 'Deshabilitar';
                        } elseif (preg_match('/\b(activo|habilitad|activad|reactivad)/i', $textoResp . ' ' . $tituloResp)) {
                            $accion = 'Habilitar';
                        } else {
                            $estadoActualPost = strtolower((string)($__auditPostCopy['estado_actual'] ?? $__auditPostCopy['estado_nuevo'] ?? ''));
                            if ($estadoActualPost === 'activo') {
                                $accion = isset($__auditPostCopy['estado_nuevo']) ? 'Habilitar' : 'Deshabilitar';
                            } elseif ($estadoActualPost === 'inactivo') {
                                $accion = isset($__auditPostCopy['estado_nuevo']) ? 'Deshabilitar' : 'Habilitar';
                            } else {
                                $accion = 'Cambiar estado';
                            }
                        }
                    } elseif (preg_match('/(actualizar|update|modificar|editar|_up\b)/', implode(' ', $postKeysLower))) {
                        $accion = 'Modificar';
                    } elseif (preg_match('/(asignar)/', $hayTexto)) {
                        $accion = 'Asignar';
                    } elseif (preg_match('/(guardar|registrar|agregar|add|crear|nuevo)/', $hayTexto)) {
                        $accion = 'Registrar';
                    }

                    $registroId = null;
                    $clavesIdPrioridad = [
                        'cedula', 'cedula_up', 'cedula_status', 'cedula_est', 'cedula_prof', 'cedula_profesor',
                        'cod_estudiante', 'cod_planilla', 'cod_planilla_up', 'cod_planilla_status',
                        'id_institucion', 'id_grado', 'id_lugar_trabajo', 'id_area_conocimiento',
                        'codigo_especialidad', 'id_especialidad', 'id_asignacion',
                        'codigo_curso', 'codigo_programa', 'codigo_motor', 'codigo_lapso',
                        'usuario_id', 'id'
                    ];
                    foreach ($clavesIdPrioridad as $claveId) {
                        if (isset($__auditPostCopy[$claveId]) && is_scalar($__auditPostCopy[$claveId]) && trim((string)$__auditPostCopy[$claveId]) !== '') {
                            $registroId = substr(trim((string)$__auditPostCopy[$claveId]), 0, 60);
                            break;
                        }
                    }
                    if ($registroId === null) {
                        foreach ($__auditPostCopy as $k => $v) {
                            if (is_scalar($v) && trim((string)$v) !== '' && preg_match('/(^id_|_id$|^cod_|^codigo_|cedula)/i', (string)$k)) {
                                $registroId = substr(trim((string)$v), 0, 60);
                                break;
                            }
                        }
                    }

                    $resumenCampos = [];
                    foreach ($__auditPostCopy as $k => $v) {
                        if (!is_scalar($v)) {
                            continue;
                        }
                        $kStr = (string)$k;
                        $vStr = trim((string)$v);
                        if ($vStr === '' || ($vStr === '1' && preg_match('/^(guardar|actualizar|cambiar|eliminar|deshabilitar|habilitar|registrar|asignar)/i', $kStr))) {
                            continue;
                        }
                        if (preg_match('/(password|clave|pass|token|csrf|respuesta|secret)/i', $kStr)) {
                            continue;
                        }
                        if (preg_match('/(nombre|apellido|cedula|descripcion|cargo|estado|turno|seccion|correo|telefono|especialidad|institucion|grado|trabajo|area)/i', $kStr)) {
                            $etiqueta = ucfirst(str_replace(['_up', '_reg', '_'], ['', '', ' '], $kStr));
                            $resumenCampos[] = $etiqueta . ': ' . mb_substr($vStr, 0, 60, 'UTF-8');
                            if (count($resumenCampos) >= 5) {
                                break;
                            }
                        }
                    }

                    $partesDetalle = [];
                    if ($tituloResp !== '' && $textoResp !== '') {
                        $partesDetalle[] = $tituloResp . ': ' . $textoResp;
                    } elseif ($textoResp !== '') {
                        $partesDetalle[] = $textoResp;
                    } elseif ($tituloResp !== '') {
                        $partesDetalle[] = $tituloResp;
                    } else {
                        $partesDetalle[] = "Operación completada en $modulo.";
                    }

                    if (!empty($resumenCampos)) {
                        $partesDetalle[] = '[' . implode(' | ', $resumenCampos) . ']';
                    }

                    $detalle = implode(' ', $partesDetalle);

                    if (!class_exists('mainModel', false)) {
                        $mainModelPath = __DIR__ . '/../models/mainModel.php';
                        if (is_file($mainModelPath)) {
                            require_once $mainModelPath;
                        }
                    }

                    if (class_exists('mainModel', false) && method_exists('mainModel', 'registrar_movimiento_model')) {
                        mainModel::registrar_movimiento_model($modulo, $accion, $detalle, $registroId);
                    }
                } catch (Throwable $e) {
                    error_log('Error en auditoría automática: ' . $e->getMessage());
                }
            });
        }
    }
}