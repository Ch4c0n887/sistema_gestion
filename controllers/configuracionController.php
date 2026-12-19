<?php
require_once __DIR__ . '/../models/configuracionModel.php';

class configuracionController extends configuracionModel {

    private function responder_json($alerta) {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($alerta, JSON_UNESCAPED_UNICODE);
        exit();
    }

    public function obtener_datos_vista_controller() {
        return [
            'bd'               => self::obtener_info_bd_model(),
            'es_administrador' => function_exists('app_is_administrator') && app_is_administrator()
        ];
    }

    public function descargar_backup_controller() {
        if (function_exists('app_require_administrator')) {
            app_require_administrator(false);
        }

        try {
            $sqlContent = self::generar_backup_sql_model();
            $dbName     = preg_replace('/[^A-Za-z0-9_-]/', '', defined('DB') ? DB : 'sistema_gestion');
            $filename   = 'backup_' . $dbName . '_' . date('Y-m-d_H-i-s') . '.sql';

            self::registrar_movimiento_model(
                'Configuración',
                'Exportar respaldo',
                "Se exportó la copia de seguridad ({$filename}).",
                $filename
            );

            while (ob_get_level() > 0) {
                ob_end_clean();
            }

            header('Content-Description: File Transfer');
            header('Content-Type: application/sql; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Content-Length: ' . strlen($sqlContent));
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
            header('Pragma: no-cache');
            echo $sqlContent;
            exit();
        } catch (Throwable $e) {
            error_log('Error al exportar respaldo: ' . $e->getMessage());
            http_response_code(500);
            header('Content-Type: text/plain; charset=UTF-8');
            echo 'No se pudo generar la copia de seguridad.';
            exit();
        }
    }

    public function importar_backup_controller() {
        if (function_exists('app_require_administrator')) {
            app_require_administrator(true);
        }

        try {
            if (!isset($_FILES['archivo_sql']) || !is_array($_FILES['archivo_sql'])) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Sin archivo',
                    'Texto'  => 'Seleccione un archivo .sql antes de importar.',
                    'Tipo'   => 'warning'
                ]);
            }

            $file = $_FILES['archivo_sql'];
            $err  = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
            if ($err === UPLOAD_ERR_NO_FILE) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Sin archivo',
                    'Texto'  => 'Seleccione un archivo .sql para restaurar.',
                    'Tipo'   => 'warning'
                ]);
            }
            if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Archivo muy grande',
                    'Texto'  => 'El archivo supera el tamaño máximo permitido (25 MB).',
                    'Tipo'   => 'warning'
                ]);
            }
            if ($err !== UPLOAD_ERR_OK) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Error de carga',
                    'Texto'  => 'No se pudo leer el archivo seleccionado.',
                    'Tipo'   => 'error'
                ]);
            }

            $maxBytes = 25 * 1024 * 1024;
            if ((int)($file['size'] ?? 0) <= 0 || (int)$file['size'] > $maxBytes) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Tamaño inválido',
                    'Texto'  => 'El archivo .sql debe pesar máximo 25 MB y no estar vacío.',
                    'Tipo'   => 'warning'
                ]);
            }

            $origName = basename((string)($file['name'] ?? ''));
            $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            if ($ext !== 'sql') {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Formato inválido',
                    'Texto'  => 'Solo se permiten archivos con extensión .sql.',
                    'Tipo'   => 'warning'
                ]);
            }

            $tmpPath = (string)($file['tmp_name'] ?? '');
            if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Archivo inválido',
                    'Texto'  => 'No se pudo validar el archivo cargado.',
                    'Tipo'   => 'error'
                ]);
            }

            $sqlContent = @file_get_contents($tmpPath);
            if (!is_string($sqlContent) || trim($sqlContent) === '' || strpos($sqlContent, "\0") !== false) {
                $this->responder_json([
                    'Alerta' => 'simple',
                    'Titulo' => 'Archivo dañado',
                    'Texto'  => 'El archivo .sql está vacío o no es un archivo de texto válido.',
                    'Tipo'   => 'error'
                ]);
            }

            $totalSentencias = self::importar_backup_sql_model($sqlContent);

            self::registrar_movimiento_model(
                'Configuración',
                'Importar respaldo',
                "Se restauró la base de datos desde '{$origName}' ({$totalSentencias} sentencias ejecutadas).",
                $origName
            );

            $this->responder_json([
                'Alerta' => 'recargar',
                'Titulo' => 'Respaldo importado',
                'Texto'  => "La base de datos se restauró correctamente desde '{$origName}'.",
                'Tipo'   => 'success'
            ]);
        } catch (Throwable $e) {
            error_log('Error al importar respaldo SQL: ' . $e->getMessage());
            $this->responder_json([
                'Alerta' => 'simple',
                'Titulo' => 'Error al importar',
                'Texto'  => 'No se pudo restaurar el respaldo: ' . $e->getMessage(),
                'Tipo'   => 'error'
            ]);
        }
    }
}