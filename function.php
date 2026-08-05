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
