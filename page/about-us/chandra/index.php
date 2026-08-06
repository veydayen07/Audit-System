<?php
$allowed_pages = [
    'biodata', 'hello', 'variable', 'variabel_object', 'konstanta', 
    'operator_aritmatika', 'operator_pembandingan', 'operator_string', 
    'if_else', 'if_elseif_else', 'switch_case', 'while_loop', 
    'do_while_loop', 'for_loop', 'break_continue', 'foreach_loop', 
    'instalasi_xampp', 'latihan_function',
    'latihan_biodata_form', 'latihan_konversi_nilai', 'latihan_buat_tabel'
];

$page_param = $_GET['sub'] ?? $_GET['page'] ?? 'biodata';
if (!in_array($page_param, $allowed_pages)) {
    $page = 'biodata';
} else {
    $page = $page_param;
}

$css_path = file_exists('./page/about-us/chandra/style.css') ? './page/about-us/chandra/style.css' : 'style.css';
?>

<link rel="stylesheet" href="<?php echo $css_path; ?>">

<div class="chandra-wrapper">
    <?php include __DIR__ . '/components/header.php'; ?>

    <div class="main-container">
        <?php include __DIR__ . '/components/sidebar.php'; ?>

        <main class="content-area">
            <?php 
                if (in_array($page, $allowed_pages)) {
                    include __DIR__ . "/pages/$page.php";
                } else {
                    echo "<h2>Halaman Tidak Ditemukan (404)</h2>";
                }
            ?>
        </main>
    </div>

    <?php include __DIR__ . '/components/footer.php'; ?>
</div>