<?php
if (!class_exists('mainModel')) {
    if (file_exists(__DIR__ . '/mainModel.php')) {
        require_once __DIR__ . '/mainModel.php';
    }
}

class configuracionModel extends mainModel {

    public static function obtener_info_bd_model() {
        $info = [
            'nombre_bd'       => defined('DB') ? DB : 'sistema_gestion',
            'total_tablas'    => 0,
            'tamano_mb'       => '0.0 KB',
            'ultimo_respaldo' => null
        ];

        try {
            $pdo = self::conectar();
            $st = $pdo->query("
                SELECT COUNT(*) AS tablas,
                       COALESCE(SUM(DATA_LENGTH + INDEX_LENGTH), 0) AS bytes_totales
                FROM information_schema.TABLES
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_TYPE = 'BASE TABLE'
            ");
            $row = $st ? $st->fetch(PDO::FETCH_ASSOC) : null;
            if ($row) {
                $info['total_tablas'] = (int)($row['tablas'] ?? 0);
                $bytes = (float)($row['bytes_totales'] ?? 0);
                $info['tamano_mb'] = ($bytes >= 1048576)
                    ? number_format($bytes / 1048576, 2, '.', '') . ' MB'
                    : number_format(max(0, $bytes / 1024), 1, '.', '') . ' KB';
            }

            self::asegurar_tabla_historial_model($pdo);
            $stUlt = $pdo->query("
                SELECT fecha_hora, usuario_username
                FROM historial_movimientos
                WHERE modulo = 'Configuración'
                  AND accion IN ('Exportar respaldo', 'Copia de seguridad')
                ORDER BY id_movimiento DESC
                LIMIT 1
            ");
            $ult = $stUlt ? $stUlt->fetch(PDO::FETCH_ASSOC) : null;
            if ($ult) {
                $info['ultimo_respaldo'] = $ult;
            }
        } catch (Throwable $e) {
            error_log('Error al obtener info de BD en configuracionModel: ' . $e->getMessage());
        }

        return $info;
    }

    public static function generar_backup_sql_model() {
        @set_time_limit(300);
        $pdo = self::conectar();
        $dbName = defined('DB') ? DB : 'sistema_gestion';

        $out  = "-- Respaldo de base de datos: `{$dbName}`\n";
        $out .= "-- Fecha: " . date('Y-m-d H:i:s') . "\n\n";
        $out .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $out .= "SET FOREIGN_KEY_CHECKS = 0;\n";
        $out .= "SET time_zone = \"+00:00\";\n";
        $out .= "SET NAMES utf8mb4;\n\n";

        $tablesStmt = $pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
        $tables = $tablesStmt ? $tablesStmt->fetchAll(PDO::FETCH_NUM) : [];

        foreach ($tables as $tRow) {
            $tableName = (string)$tRow[0];
            $tableEsc  = str_replace('`', '``', $tableName);

            $out .= "DROP TABLE IF EXISTS `{$tableEsc}`;\n";
            $createStmt = $pdo->query("SHOW CREATE TABLE `{$tableEsc}`");
            $createRow  = $createStmt ? $createStmt->fetch(PDO::FETCH_ASSOC) : null;
            if (!$createRow || empty($createRow['Create Table'])) {
                continue;
            }
            $out .= $createRow['Create Table'] . ";\n\n";

            $colsStmt = $pdo->query("SHOW COLUMNS FROM `{$tableEsc}`");
            $colsInfo = $colsStmt ? $colsStmt->fetchAll(PDO::FETCH_ASSOC) : [];
            $insertCols = [];
            foreach ($colsInfo as $c) {
                $extra = strtoupper((string)($c['Extra'] ?? ''));
                if (strpos($extra, 'GENERATED') !== false) {
                    continue;
                }
                $insertCols[] = (string)$c['Field'];
            }

            if (empty($insertCols)) {
                continue;
            }

            $colsSql = implode(', ', array_map(function ($col) {
                return '`' . str_replace('`', '``', $col) . '`';
            }, $insertCols));

            $dataStmt = $pdo->query("SELECT {$colsSql} FROM `{$tableEsc}`");
            $rows = $dataStmt ? $dataStmt->fetchAll(PDO::FETCH_ASSOC) : [];

            if (!empty($rows)) {
                $lotes = array_chunk($rows, 100);
                foreach ($lotes as $lote) {
                    $valuesList = [];
                    foreach ($lote as $row) {
                        $vals = [];
                        foreach ($insertCols as $col) {
                            $val = $row[$col] ?? null;
                            $vals[] = ($val === null) ? 'NULL' : $pdo->quote((string)$val);
                        }
                        $valuesList[] = '(' . implode(', ', $vals) . ')';
                    }
                    $out .= "INSERT INTO `{$tableEsc}` ({$colsSql}) VALUES\n"
                          . implode(",\n", $valuesList) . ";\n\n";
                }
            }
        }

        try {
            $trigStmt = $pdo->query("SHOW TRIGGERS");
            $triggers = $trigStmt ? $trigStmt->fetchAll(PDO::FETCH_ASSOC) : [];
            foreach ($triggers as $tr) {
                $trName = (string)($tr['Trigger'] ?? '');
                if ($trName === '') {
                    continue;
                }
                $trEsc = str_replace('`', '``', $trName);
                $crTrStmt = $pdo->query("SHOW CREATE TRIGGER `{$trEsc}`");
                $crTrRow  = $crTrStmt ? $crTrStmt->fetch(PDO::FETCH_ASSOC) : null;
                $sqlTrigger = $crTrRow['SQL Original Statement'] ?? '';
                if ($sqlTrigger !== '') {
                    $sqlTrigger = preg_replace('/^CREATE\s+DEFINER\s*=\s*`[^`]+`@`[^`]+`\s+TRIGGER/i', 'CREATE TRIGGER', $sqlTrigger);
                    $out .= "DROP TRIGGER IF EXISTS `{$trEsc}`;\n";
                    $out .= 'DELIMITER $$' . "\n";
                    $out .= $sqlTrigger . "\n" . '$$' . "\n";
                    $out .= "DELIMITER ;\n\n";
                }
            }
        } catch (Throwable $e) {
            error_log('Aviso al exportar triggers: ' . $e->getMessage());
        }

        $out .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        return $out;
    }

    protected static function parsear_sentencias_sql_model($sql) {
        if (strncmp($sql, "\xEF\xBB\xBF", 3) === 0) {
            $sql = substr($sql, 3);
        }
        $sql = str_replace(["\r\n", "\r"], "\n", $sql);

        $statements     = [];
        $delimiter      = ';';
        $buf            = '';
        $inSingle       = false;
        $inDouble       = false;
        $inBacktick     = false;
        $inBlockComment = false;

        $lines = explode("\n", $sql);
        foreach ($lines as $rawLine) {
            $trimmed = trim($rawLine);

            if (!$inSingle && !$inDouble && !$inBacktick && !$inBlockComment && trim($buf) === '') {
                if (preg_match('/^DELIMITER\s+(\S+)$/i', $trimmed, $m)) {
                    $delimiter = $m[1];
                    continue;
                }
            }

            $i    = 0;
            $n    = strlen($rawLine);
            $dlen = strlen($delimiter);

            while ($i < $n) {
                $ch  = $rawLine[$i];
                $nxt = ($i + 1 < $n) ? $rawLine[$i + 1] : '';

                if ($inBlockComment) {
                    if ($ch === '*' && $nxt === '/') {
                        $inBlockComment = false;
                        $buf .= '*/';
                        $i += 2;
                        continue;
                    }
                    $buf .= $ch;
                    $i++;
                    continue;
                }

                if ($inSingle) {
                    $buf .= $ch;
                    if ($ch === '\\' && $i + 1 < $n) {
                        $buf .= $nxt;
                        $i += 2;
                        continue;
                    }
                    if ($ch === "'") {
                        if ($nxt === "'") {
                            $buf .= $nxt;
                            $i += 2;
                            continue;
                        }
                        $inSingle = false;
                    }
                    $i++;
                    continue;
                }

                if ($inDouble) {
                    $buf .= $ch;
                    if ($ch === '\\' && $i + 1 < $n) {
                        $buf .= $nxt;
                        $i += 2;
                        continue;
                    }
                    if ($ch === '"') {
                        if ($nxt === '"') {
                            $buf .= $nxt;
                            $i += 2;
                            continue;
                        }
                        $inDouble = false;
                    }
                    $i++;
                    continue;
                }

                if ($inBacktick) {
                    $buf .= $ch;
                    if ($ch === '`') {
                        if ($nxt === '`') {
                            $buf .= $nxt;
                            $i += 2;
                            continue;
                        }
                        $inBacktick = false;
                    }
                    $i++;
                    continue;
                }

                if (($ch === '-' && $nxt === '-' && ($i + 2 >= $n || $rawLine[$i + 2] === ' ' || $rawLine[$i + 2] === "\t")) || $ch === '#') {
                    break;
                }

                if ($ch === '/' && $nxt === '*') {
                    if ($i + 2 < $n && $rawLine[$i + 2] === '!') {
                        $buf .= '/*!';
                        $i += 3;
                        continue;
                    }
                    $inBlockComment = true;
                    $buf .= '/*';
                    $i += 2;
                    continue;
                }

                if ($dlen > 0 && substr($rawLine, $i, $dlen) === $delimiter) {
                    $stmt = trim($buf);
                    if ($stmt !== '') {
                        $statements[] = $stmt;
                    }
                    $buf = '';
                    $i += $dlen;
                    continue;
                }

                if ($ch === "'") {
                    $inSingle = true;
                    $buf .= $ch;
                    $i++;
                    continue;
                }
                if ($ch === '"') {
                    $inDouble = true;
                    $buf .= $ch;
                    $i++;
                    continue;
                }
                if ($ch === '`') {
                    $inBacktick = true;
                    $buf .= $ch;
                    $i++;
                    continue;
                }

                $buf .= $ch;
                $i++;
            }

            if (trim($buf) !== '') {
                $buf .= "\n";
            }
        }

        $rem = trim($buf);
        if ($rem !== '') {
            $statements[] = $rem;
        }

        return $statements;
    }

    public static function importar_backup_sql_model($sqlContent) {
        @set_time_limit(300);
        $statements = self::parsear_sentencias_sql_model($sqlContent);
        if (empty($statements)) {
            throw new RuntimeException('El archivo SQL no contiene sentencias válidas.');
        }

        $pdo = self::conectar();
        $ejecutadas = 0;

        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        $pdo->exec('SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO"');

        try {
            foreach ($statements as $stmt) {
                $upper = strtoupper(ltrim($stmt));

                if (preg_match('/^(START\s+TRANSACTION|BEGIN|COMMIT|ROLLBACK|USE\s+|CREATE\s+DATABASE\s+|DROP\s+DATABASE\s+)/i', $upper)) {
                    continue;
                }

                if (preg_match('/^CREATE\s+TABLE\s+(?!IF\s+NOT\s+EXISTS\b)`?([A-Za-z0-9_]+)`?/i', $stmt, $mTbl)) {
                    $tblEsc = str_replace('`', '``', $mTbl[1]);
                    $pdo->exec("DROP TABLE IF EXISTS `{$tblEsc}`");
                }

                if (preg_match('/^CREATE\s+(?:DEFINER\s*=\s*`[^`]+`@`[^`]+`\s+)?TRIGGER\s+`?([A-Za-z0-9_]+)`?/i', $stmt, $mTrg)) {
                    $trgEsc = str_replace('`', '``', $mTrg[1]);
                    $pdo->exec("DROP TRIGGER IF EXISTS `{$trgEsc}`");
                    $stmt = preg_replace('/^CREATE\s+DEFINER\s*=\s*`[^`]+`@`[^`]+`\s+TRIGGER/i', 'CREATE TRIGGER', $stmt);
                }

                $pdo->exec($stmt);
                $ejecutadas++;
            }
        } finally {
            try {
                $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
            } catch (Throwable $ignore) {}
        }

        return $ejecutadas;
    }
}