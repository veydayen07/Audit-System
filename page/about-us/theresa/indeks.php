<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas Pemrograman Web 2 - Modern Dark</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #0d6efd; 
            color: #000000;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* HEADER - Hitam Pekat Elegan */
        header {
            background-color: #0d6efd;
            color: #ffffff;
            padding: 18px 25px;
            font-size: 13pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        /* CONTAINER UTAMA LAYOUT */
        .main-container {
            display: flex;
            flex: 1;
        }
        
        /* SIDEBAR (KIRI) - Abu-abu Lembut Transparan */
        .sidebar{
    width:260px;
    background:#ffffff;
    box-shadow:3px 0 15px rgba(0,0,0,.1);
    border-right:1px solid #ddd;
}

.sidebar strong{
    display:block;
    background:#0d6efd;
    color:white;
    text-align:center;
    padding:18px;
    font-size:13px;
    letter-spacing:1px;
}

.sidebar ul{
    list-style:none;
    padding:0;
    margin:0;
}

.sidebar li{
    margin:0;
}

.sidebar a{
    display:block;
    padding:13px 20px;
    color:#444;
    text-decoration:none;
    border-bottom:1px solid #eee;
    transition:.3s;
}

.sidebar a:hover{
    background:#0d6efd;
    color:white;
    padding-left:28px;
}
        
        /* KONTEN (KANAN) - Tempat Halaman Latihan Muncul */
        .content-area { 
            flex: 1; 
            padding: 40px;
            background-color: #ffffff;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        /* FOOTER */
        footer {
            text-align: center;
            font-size: 10pt;
            padding: 15px;
            background-color: #f5f5f5;
            color: #777777;
            border-top: 1px solid #e0e0e0;
        }
    </style>
</head>
<body>

    <header>
        202343501400 - Theresa Maria Magdalena
    </header>

    <div class="main-container">

    <aside class="sidebar">

        <strong>📚 DAFTAR MODUL & LATIHAN</strong>

        <ul>

            <li><a href="indeks.php?page=biodata">👤 Biodata</a></li>
            <li><a href="indeks.php?page=print">🖨 Print</a></li>
            <li><a href="indeks.php?page=variabel">📄 Variable</a></li>
            <li><a href="indeks.php?page=variable_object">📦 Variable Object</a></li>
            <li><a href="indeks.php?page=constanta">🔒 Constanta</a></li>
            <li><a href="indeks.php?page=operator">➕ Operator</a></li>
            <li><a href="indeks.php?page=operator_comparison">⚖ Operator Comparison</a></li>
            <li><a href="indeks.php?page=operator_string">🔤 Operator String</a></li>
            <li><a href="indeks.php?page=if_condition">🔀 If Condition</a></li>
            <li><a href="indeks.php?page=elseif_condition">🔀 Elseif Condition</a></li>
            <li><a href="indeks.php?page=switch_case_condition">🔄 Switch Case</a></li>
            <li><a href="indeks.php?page=while_loop">🔁 While Loop</a></li>
            <li><a href="indeks.php?page=do_while_loop">🔁 Do While Loop</a></li>
            <li><a href="indeks.php?page=for_loop">🔂 For Loop</a></li>
            <li><a href="indeks.php?page=foreach_loop">📋 Foreach Loop</a></li>
            <li><a href="indeks.php?page=built_in_function">⚙ Built In Function</a></li>
            <li><a href="indeks.php?page=function">🛠 Function</a></li>

        </ul>

    </aside>

    <main class="content-area">
        
        <main class="content-area">
            <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
                $file = $page . '.php';

                if (file_exists($file)) {
                    include($file);
                } else {
                    echo "<div style='color: #cc0000; padding: 20px; border: 1px dashed #cc0000; background-color: #fff5f5; border-radius: 5px;'>
                            <strong>Error:</strong> File <code>$file</code> belum dibuat atau tidak ditemukan di folder proyekmu.
                          </div>";
                }
            } else {
                // Saat pertama kali web dibuka (kosong sesuai permintaan kamu sebelumnya)
                // Jika ingin otomatis menampilkan halaman biodata di awal secara default, ganti baris ini dengan: include('biodata.php');
            }
            ?>
        </main>
    </div>

    <footer>
        Pemrograman Web 2, Copyright Theresa Maria Magdalena
    </footer>

</body>
</html>