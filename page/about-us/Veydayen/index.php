<?php
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 1100px;
            max-height: 640px;
            border: 1px solid #130c0c;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .container header {
            padding-right: 30px;
            padding-left: 30px;
            height: 45px;
            display: flex;
            align-items: center;
            background: #232121;
            /* border-radius: 8px; */
            color: whitesmoke;
            flex-shrink: 0;
        }

        .container main {
            flex: 1;
            min-height: 0;
            display: flex;
            border-radius: 8px;
            overflow: hidden;
        }

        .content {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-right: 30px;
            padding-left: 30px;
        }

        aside {
            display: flex;
            flex-direction: column;
            padding-top: 10px;
            padding-bottom: 10px;
            padding-right: 30px;
            padding-left: 30px;
            width: 260px;
            min-height: 0;
            background: #f7f7f7;
            overflow: hidden;
            flex-shrink: 0;
        }

        aside ul {
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 25px;
            min-height: 0;
            overflow-y: auto;
        }

        li {
            list-style: none;
        }

        footer {
            height: 20px;
            background: #232121;
            color: whitesmoke;
            padding-left: 30px;
            padding-top: 5px;
            padding-bottom: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <?php include 'header.php'; ?>
        <main>
            <aside>
                <ul>
                    <li><a href="?page=Biodata">Biodata</a></li>
                    <li><a href="?page=HelloWorld">Hello World</a></li>
                    <li><a href="?page=Variabel">Variabel</a></li>
                    <li><a href="?page=Object">Object</a></li>
                    <li><a href="?page=Konstanta">Konstanta</a></li>
                    <li><a href="?page=OperatorAritmetika">Operator Aritmetika</a></li>
                    <li><a href="?page=OperatorPerbandingan">Operator Perbandingan</a></li>
                    <li><a href="?page=OperatorString">Operator String</a></li>
                    <li><a href="?page=KondisiIf">Kondisi If</a></li>
                    <li><a href="?page=KondisiElseif">Kondisi Elseif</a></li>
                    <li><a href="?page=KondisiSwitch">Kondisi Switch</a></li>
                    <li><a href="?page=WhileLoop">While Loop</a></li>
                    <li><a href="?page=DoWhileLoop">Do While Loop</a></li>
                    <li><a href="?page=ForLoop">For Loop</a></li>
                    <li><a href="?page=ForeachLoop">Foreach Loop</a></li>
                    <li><a href="?page=Function">Function</a></li>
                    <li><a href="?page=FunctionWithCallByValue">Function With Call By Value</a></li>
                    <li><a href="?page=FunctionWithCallByReference">Function With Call By Reference</a></li>
                    <li><a href="?page=FunctionWithOptionalArguments">Function With Optional Arguments</a></li>
                    <li><a href="?page=FunctionWithParameter">Function With Parameter</a></li>
                    <li><a href="?page=Cara1_MethodGet">Cara 1: Method GET</a></li>
                    <li><a href="?page=Cara1_MethodPost">Cara 1: Method POST</a></li>
                    <li><a href="?page=Cara2_MethodGet">Cara 2: Method GET</a></li>
                    <li><a href="?page=Cara2_MethodPost">Cara 2: Method POST</a></li>
                    <li><a href="?page=FormBiodata">Form Biodata</a></li>
                    <li><a href="?page=KonversiNilai">Konversi Nilai</a></li>
                    <li><a href="?page=MembuatTabel">Membuat Tabel</a></li>
                </ul>
            </aside>
            <div class="content">
                <?php
                $pages = [
                    'Biodata' => 'Biodata.php',
                    'HelloWorld' => 'HelloWorld.php',
                    'Variabel' => 'Variabel.php',
                    'Object' => 'Object.php',
                    'Konstanta' => 'Konstanta.php',
                    'OperatorAritmetika' => 'OperatorAritmetika.php',
                    'OperatorPerbandingan' => 'OperatorPerbandingan.php',
                    'OperatorString' => 'OperatorString.php',
                    'Function' => 'Function.php',
                    'FunctionWithCallByValue' => 'FunctionWithCallByValue.php',
                    'FunctionWithCallByReference' => 'FunctionWithCallByReference.php',
                    'FunctionWithOptionalArguments' => 'FunctionWithOptionalArguments.php',
                    'FunctionWithParameter' => 'FunctionWithParameter.php',
                    'KondisiIf' => 'KondisiIf.php',
                    'KondisiElseif' => 'KondisiElseif.php',
                    'KondisiSwitch' => 'KondisiSwitch.php',
                    'WhileLoop' => 'WhileLoop.php',
                    'DoWhileLoop' => 'DoWhileLoop.php',
                    'ForLoop' => 'ForLoop.php',
                    'ForeachLoop' => 'ForeachLoop.php',
                    'Cara1_MethodGet' => 'Cara1_MethodGet.php',
                    'Cara1_MethodPost' => 'Cara1_MethodPost.php',
                    'Cara2_MethodGet' => 'Cara2_MethodGet.php',
                    'Cara2_MethodPost' => 'Cara2_MethodPost.php',
                    'action_post' => 'action_post.php',
                    'FormBiodata' => 'FormBiodata.php',
                    'KonversiNilai' => 'KonversiNilai.php',
                    'MembuatTabel' => 'MembuatTabel.php',
                ];

                $pageKey = $_GET['page'] ?? 'Biodata';
                if (!array_key_exists($pageKey, $pages)) {
                    $pageKey = 'Biodata';
                }

                require $pages[$pageKey];
                ?>
            </div>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</body>

</html>