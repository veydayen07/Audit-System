<?php
/**
 * function.php
 * Reusable PHP helper functions for the Audit System.
 * Include this file after connection.php in any page that needs these utilities.
 */

// ─────────────────────────────────────────────
// INPUT HELPERS
// ─────────────────────────────────────────────

/**
 * Ambil dan sanitasi nilai dari $_POST menggunakan mysqli_real_escape_string.
 *
 * @param  mysqli $conn   Koneksi database aktif.
 * @param  string $key    Nama field di $_POST.
 * @param  string $default Nilai default jika key tidak ada.
 * @return string
 */
function getInput(mysqli $conn, string $key, string $default = ''): string
{
    $value = isset($_POST[$key]) ? $_POST[$key] : $default;
    return mysqli_real_escape_string($conn, $value);
}

// ─────────────────────────────────────────────
// ROUTING HELPERS
// ─────────────────────────────────────────────

/**
 * Ambil nama halaman aktif dari $_GET['page'].
 *
 * @param  string $default Nama halaman default.
 * @return string
 */
function getCurrentPage(string $default = 'home'): string
{
    return isset($_GET['page']) ? $_GET['page'] : $default;
}

/**
 * Redirect ke halaman yang sama dengan status=success, lalu hentikan eksekusi.
 *
 * @param  string $page Nama page untuk query string.
 * @return void
 */
function redirectSuccess(string $page): void
{
    header("Location: ?page={$page}&status=success");
    exit();
}

// ─────────────────────────────────────────────
// DATABASE HELPERS
// ─────────────────────────────────────────────

/**
 * Cetak pesan error dari query MySQL terakhir.
 *
 * @param  mysqli $conn Koneksi database aktif.
 * @return void
 */
function handleDbError(mysqli $conn): void
{
    echo "Error: " . mysqli_error($conn);
}

/**
 * Jalankan query SQL dan kembalikan hasilnya.
 * Jika query gagal, cetak error dan kembalikan false.
 *
 * @param  mysqli      $conn Koneksi database aktif.
 * @param  string      $sql  Query SQL yang akan dieksekusi.
 * @return mysqli_result|bool
 */
function dbQuery(mysqli $conn, string $sql)
{
    $result = mysqli_query($conn, $sql);
    if ($result === false) {
        handleDbError($conn);
    }
    return $result;
}

/**
 * Jalankan query DML (INSERT/UPDATE/DELETE), redirect sukses, atau tampilkan error.
 * Ini menggabungkan pola berulang: query → if($query) redirect else error.
 *
 * @param  mysqli $conn      Koneksi database aktif.
 * @param  string $sql       Query SQL yang akan dieksekusi.
 * @param  string $page      Nama halaman untuk redirect sukses.
 * @return void
 */
function dbExecuteAndRedirect(mysqli $conn, string $sql, string $page): void
{
    $result = mysqli_query($conn, $sql);
    if ($result) {
        redirectSuccess($page);
    } else {
        handleDbError($conn);
    }
}

// ─────────────────────────────────────────────
// EXCEL IMPORT HELPERS
// ─────────────────────────────────────────────

/**
 * Baca seluruh baris worksheet ke array 1-based [rowIndex => [colLetter => value]]
 * tanpa gagal ketika ada sel berisi formula invalid / teks diawali '='.
 *
 * @param  \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $worksheet
 * @return array<int, array<string, mixed>>
 */
function readWorksheetRows(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $worksheet): array
{
    $rows = [];
    foreach ($worksheet->getRowIterator() as $row) {
        $rowIndex     = $row->getRowIndex();
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(true);

        $rowData = [];
        foreach ($cellIterator as $col => $cell) {
            $rawValue = $cell->getValue();
            if ($rawValue === null) {
                continue;
            }

            if ($rawValue instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
                $val = $rawValue->getPlainText();
            } elseif ($cell->getDataType() === \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_FORMULA) {
                try {
                    $val = $cell->getCalculatedValue();
                } catch (\Throwable $e) {
                    $oldVal = $cell->getOldCalculatedValue();
                    $val    = ($oldVal !== null) ? $oldVal : $rawValue;
                }
            } else {
                $val = $rawValue;
            }

            $rowData[$col] = $val;
        }

        if (!empty($rowData)) {
            $rows[$rowIndex] = $rowData;
        }
    }

    return $rows;
}

/**
 * Konversi nilai sel Excel (angka atau string terformat seperti "2,420,000.00") ke float.
 *
 * @param  mixed $value
 * @param  float $default
 * @return float
 */
function parseExcelFloat(mixed $value, float $default = 0.0): float
{
    if ($value === null || $value === '') {
        return $default;
    }
    if (is_int($value) || is_float($value)) {
        return (float)$value;
    }

    $cleaned = preg_replace('/[^0-9,.\-]/', '', trim((string)$value));
    if ($cleaned === '' || $cleaned === '-') {
        return $default;
    }

    if (str_contains($cleaned, ',') && str_contains($cleaned, '.')) {
        if (strrpos($cleaned, ',') > strrpos($cleaned, '.')) {
            $cleaned = str_replace('.', '', $cleaned);
            $cleaned = str_replace(',', '.', $cleaned);
        } else {
            $cleaned = str_replace(',', '', $cleaned);
        }
    } elseif (str_contains($cleaned, ',')) {
        if (preg_match('/^-?\d{1,3}(,\d{3})+$/', $cleaned)) {
            $cleaned = str_replace(',', '', $cleaned);
        } else {
            $cleaned = str_replace(',', '.', $cleaned);
        }
    }

    return is_numeric($cleaned) ? (float)$cleaned : $default;
}

/**
 * Petakan nama kolom header pada baris pertama worksheet ke huruf kolom Excel.
 * Jika header tidak ditemukan, gunakan mapping default.
 *
 * @param  array<string, mixed>               $headerRow
 * @param  array<string, array<int, string>>  $fieldAliases
 * @param  array<string, string>              $defaultCols
 * @return array<string, string>
 */
function buildColumnMap(array $headerRow, array $fieldAliases, array $defaultCols): array
{
    $normalizedHeaders = [];
    foreach ($headerRow as $col => $headerVal) {
        $norm = trim((string)preg_replace('/[^a-z0-9]+/i', '_', strtolower(trim((string)$headerVal))), '_');
        if ($norm !== '') {
            $normalizedHeaders[$norm] = $col;
        }
    }

    $map = $defaultCols;
    foreach ($fieldAliases as $field => $aliases) {
        foreach ($aliases as $alias) {
            if (isset($normalizedHeaders[$alias])) {
                $map[$field] = $normalizedHeaders[$alias];
                break;
            }
        }
    }

    return $map;
}

/**
 * Konversi nilai sel tanggal Excel (serial number, =DATE(Y,M,D), atau string tanggal) ke format Y-m-d.
 *
 * @param  mixed $rawDate
 * @return string
 */
function parseExcelDate(mixed $rawDate): string
{
    $rawStr = trim((string)($rawDate ?? ''));
    if ($rawStr === '') {
        return date('Y-m-d');
    }

    if (preg_match('/^=+DATE\(\s*(\d{4})\s*,\s*(\d{1,2})\s*,\s*(\d{1,2})\s*\)$/i', $rawStr, $m)) {
        if (checkdate((int)$m[2], (int)$m[3], (int)$m[1])) {
            return sprintf('%04d-%02d-%02d', (int)$m[1], (int)$m[2], (int)$m[3]);
        }
    }

    if (is_numeric($rawStr)) {
        $excelTimestamp = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToTimestamp((float)$rawStr);
        return date('Y-m-d', $excelTimestamp);
    }

    $timestamp = strtotime($rawStr);
    if ($timestamp === false && str_contains($rawStr, '/')) {
        $timestamp = strtotime(str_replace('/', '-', $rawStr));
    }

    return $timestamp !== false ? date('Y-m-d', $timestamp) : date('Y-m-d');
}
