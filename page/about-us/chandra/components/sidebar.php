<?php
$allowed_pages = [
    'biodata', 'hello', 'variable', 'variabel_object', 'konstanta', 
    'operator_aritmatika', 'operator_pembandingan', 'operator_string', 
    'if_else', 'if_elseif_else', 'switch_case', 'while_loop', 
    'do_while_loop', 'for_loop', 'break_continue', 'foreach_loop', 
    'instalasi_xampp', 'latihan_function',
    'latihan_biodata_form', 'latihan_konversi_nilai', 'latihan_buat_tabel'
];

$is_embedded = (isset($_GET['page']) && $_GET['page'] === 'about');
$current_page = $_GET['sub'] ?? ($_GET['page'] ?? 'biodata');
if (!in_array($current_page, $allowed_pages)) {
    $current_page = 'biodata';
}

if (!function_exists('get_chandra_link')) {
    function get_chandra_link($sub) {
        global $is_embedded;
        return $is_embedded ? "?page=about&nama=chandra&sub=$sub" : "index.php?page=$sub";
    }
}
?>
<aside class="sidebar">
    <nav class="nav-menu">
        <!-- Menu Dasar & Operator -->
        <a href="<?php echo get_chandra_link('biodata'); ?>" class="<?php echo $current_page == 'biodata' ? 'active' : ''; ?>">Biodata</a>
        <a href="<?php echo get_chandra_link('hello'); ?>" class="<?php echo $current_page == 'hello' ? 'active' : ''; ?>">Hello World</a>
        <a href="<?php echo get_chandra_link('variable'); ?>" class="<?php echo $current_page == 'variable' ? 'active' : ''; ?>">Variable</a>
        <a href="<?php echo get_chandra_link('variabel_object'); ?>" class="<?php echo $current_page == 'variabel_object' ? 'active' : ''; ?>">Variable Object</a>
        <a href="<?php echo get_chandra_link('konstanta'); ?>" class="<?php echo $current_page == 'konstanta' ? 'active' : ''; ?>">Konstanta</a>
        <a href="<?php echo get_chandra_link('operator_aritmatika'); ?>" class="<?php echo $current_page == 'operator_aritmatika' ? 'active' : ''; ?>">Operator Aritmatika</a>
        <a href="<?php echo get_chandra_link('operator_pembandingan'); ?>" class="<?php echo $current_page == 'operator_pembandingan' ? 'active' : ''; ?>">Operator Pembandingan</a>
        <a href="<?php echo get_chandra_link('operator_string'); ?>" class="<?php echo $current_page == 'operator_string' ? 'active' : ''; ?>">Operator String</a>
        
        <!-- Menu Struktur Kontrol & Perulangan -->
        <a href="<?php echo get_chandra_link('if_else'); ?>" class="<?php echo $current_page == 'if_else' ? 'active' : ''; ?>">If Else</a>
        <a href="<?php echo get_chandra_link('if_elseif_else'); ?>" class="<?php echo $current_page == 'if_elseif_else' ? 'active' : ''; ?>">If Elseif Else</a>
        <a href="<?php echo get_chandra_link('switch_case'); ?>" class="<?php echo $current_page == 'switch_case' ? 'active' : ''; ?>">If Switch Case</a>
        <a href="<?php echo get_chandra_link('while_loop'); ?>" class="<?php echo $current_page == 'while_loop' ? 'active' : ''; ?>">While Loop</a>
        <a href="<?php echo get_chandra_link('do_while_loop'); ?>" class="<?php echo $current_page == 'do_while_loop' ? 'active' : ''; ?>">Do While Loop</a>
        <a href="<?php echo get_chandra_link('for_loop'); ?>" class="<?php echo $current_page == 'for_loop' ? 'active' : ''; ?>">For Loop</a>
        <a href="<?php echo get_chandra_link('break_continue'); ?>" class="<?php echo $current_page == 'break_continue' ? 'active' : ''; ?>">Break Continue</a>
        <a href="<?php echo get_chandra_link('foreach_loop'); ?>" class="<?php echo $current_page == 'foreach_loop' ? 'active' : ''; ?>">Foreach Loop</a>
        <a href="<?php echo get_chandra_link('instalasi_xampp'); ?>" class="<?php echo $current_page == 'instalasi_xampp' ? 'active' : ''; ?>">Instalasi Xampp</a>
        
        <!-- Menu Fungsi & Modularitas -->
        <a href="<?php echo get_chandra_link('latihan_function'); ?>" class="<?php echo $current_page == 'latihan_function' ? 'active' : ''; ?>">Latihan Function</a>
        
        <!-- Menu Form Dinamis -->
        <a href="<?php echo get_chandra_link('latihan_biodata_form'); ?>" class="<?php echo $current_page == 'latihan_biodata_form' ? 'active' : ''; ?>">Latihan 1: Form Biodata</a>
        <a href="<?php echo get_chandra_link('latihan_konversi_nilai'); ?>" class="<?php echo $current_page == 'latihan_konversi_nilai' ? 'active' : ''; ?>">Latihan 2: Konversi Nilai</a>
        <a href="<?php echo get_chandra_link('latihan_buat_tabel'); ?>" class="<?php echo $current_page == 'latihan_buat_tabel' ? 'active' : ''; ?>">Latihan 3: Buat Tabel</a>
    </nav>
</aside>