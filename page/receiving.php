<?php
include 'connection.php';

$currentPage = getCurrentPage('');

// ── Pagination & Search ──────────────────────────────────────
$perPage     = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNum     = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

$whereClause = '';
if ($searchQuery !== '') {
    $esc = mysqli_real_escape_string($conn, $searchQuery);
    $whereClause = "WHERE pop_receipt_number LIKE '%$esc%' OR po_number LIKE '%$esc%' OR item_number LIKE '%$esc%' OR item_description LIKE '%$esc%' OR vendor_name LIKE '%$esc%'";
}

$countResult = dbQuery($conn, "SELECT COUNT(*) as total FROM receiving $whereClause");
$totalRows   = (int)mysqli_fetch_assoc($countResult)['total'];
$totalPages  = max(1, (int)ceil($totalRows / $perPage));
$pageNum     = min($pageNum, $totalPages);
$offset      = ($pageNum - 1) * $perPage;

$getAllReceiving = dbQuery($conn, "SELECT * FROM receiving $whereClause ORDER BY receiving_id DESC LIMIT $perPage OFFSET $offset");
// ─────────────────────────────────────────────────────────────

if (isset($_POST['addReceiving'])) {
    $pop_receipt_number = getInput($conn, 'pop_receipt_number');
    $pop_type           = getInput($conn, 'pop_type');
    $receipt_date       = getInput($conn, 'receipt_date');
    $po_number          = getInput($conn, 'po_number');
    $item_number        = getInput($conn, 'item_number');
    $item_description   = getInput($conn, 'item_description');
    $qty_shipped        = getInput($conn, 'qty_shipped');
    $qty_invoiced       = getInput($conn, 'qty_invoiced');
    $u_of_m             = getInput($conn, 'u_of_m');
    $unit_cost          = getInput($conn, 'unit_cost');
    $extended_cost      = floatval($qty_invoiced) * floatval($unit_cost);
    $vendor_id          = getInput($conn, 'vendor_id');
    $vendor_name        = getInput($conn, 'vendor_name');
    $posting_status     = getInput($conn, 'posting_status');
    $posted_user_id     = getInput($conn, 'posted_user_id');
    $item_class_code    = getInput($conn, 'item_class_code');
    $clas_flag          = getInput($conn, 'clas_flag');
    $item_category      = getInput($conn, 'item_category');
    $qty_uom            = getInput($conn, 'qty_uom');
    $outlet             = getInput($conn, 'outlet');
    $qty_return         = getInput($conn, 'qty_return');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO receiving (
            pop_receipt_number, pop_type, receipt_date, po_number,
            item_number, item_description, qty_shipped, qty_invoiced,
            u_of_m, unit_cost, extended_cost, vendor_id, vendor_name,
            posting_status, posted_user_id, item_class_code, clas_flag,
            item_category, qty_uom, outlet, qty_return
        ) VALUES (
            '$pop_receipt_number', '$pop_type', '$receipt_date', '$po_number',
            '$item_number', '$item_description', '$qty_shipped', '$qty_invoiced',
            '$u_of_m', '$unit_cost', '$extended_cost', '$vendor_id', '$vendor_name',
            '$posting_status', '$posted_user_id', '$item_class_code', '$clas_flag',
            '$item_category', '$qty_uom', '$outlet', '$qty_return'
        )",
        $currentPage
    );
}

if (isset($_POST['deleteReceiving'])) {
    $receiving_id = getInput($conn, 'delete_receiving_id');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM receiving WHERE receiving_id='$receiving_id'",
        $currentPage
    );
}

if (isset($_POST['importReceiving'])) {
    if (isset($_FILES['excel_file']) && $_FILES['excel_file']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath   = $_FILES['excel_file']['tmp_name'];
        $fileName      = $_FILES['excel_file']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowedExtensions = ['xlsx', 'xls', 'csv'];

        if (in_array($fileExtension, $allowedExtensions)) {
            try {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($fileTmpPath);
                $worksheet   = $spreadsheet->getActiveSheet();
                $rows        = readWorksheetRows($worksheet);

                $colMap = buildColumnMap(
                    $rows[1] ?? [],
                    [
                        'pop_receipt_number' => ['pop_receipt_number', 'pop_receipt_no', 'receipt_no'],
                        'pop_type'           => ['pop_type'],
                        'receipt_date'       => ['receipt_date'],
                        'po_number'          => ['po_number', 'po_no'],
                        'item_number'        => ['item_number', 'item_no'],
                        'item_description'   => ['item_description', 'item_desc', 'description'],
                        'qty_shipped'        => ['qty_shipped'],
                        'qty_invoiced'       => ['qty_invoiced'],
                        'u_of_m'             => ['u_of_m', 'uom'],
                        'unit_cost'          => ['unit_cost'],
                        'extended_cost'      => ['extended_cost'],
                        'vendor_id'          => ['vendor_id'],
                        'vendor_name'        => ['vendor_name'],
                        'posting_status'     => ['posting_status'],
                        'posted_user_id'     => ['posted_user_id', 'posted_user'],
                        'item_class_code'    => ['item_class_code', 'item_class'],
                        'clas_flag'          => ['clas_flag', 'class_flag'],
                        'item_category'      => ['item_category'],
                        'qty_uom'            => ['qty_uom'],
                        'outlet'             => ['outlet'],
                        'qty_return'         => ['qty_return'],
                    ],
                    [
                        'pop_receipt_number' => 'A',
                        'pop_type'           => 'B',
                        'receipt_date'       => 'C',
                        'po_number'          => 'D',
                        'item_number'        => 'E',
                        'item_description'   => 'F',
                        'qty_shipped'        => 'G',
                        'qty_invoiced'       => 'H',
                        'u_of_m'             => 'I',
                        'unit_cost'          => 'J',
                        'extended_cost'      => 'K',
                        'vendor_id'          => 'L',
                        'vendor_name'        => 'M',
                        'posting_status'     => 'N',
                        'posted_user_id'     => 'O',
                        'item_class_code'    => 'P',
                        'clas_flag'          => 'Q',
                        'item_category'      => 'R',
                        'qty_uom'            => 'S',
                        'outlet'             => 'T',
                        'qty_return'         => 'U',
                    ]
                );

                mysqli_begin_transaction($conn);

                // Replace all existing receiving data inside transaction
                dbQuery($conn, "DELETE FROM receiving");

                foreach ($rows as $rowIndex => $row) {
                    if ($rowIndex === 1) {
                        // Skip header row
                        continue;
                    }

                    $pop_receipt_number = trim((string)($row[$colMap['pop_receipt_number']] ?? ''));
                    $pop_type           = trim((string)($row[$colMap['pop_type']] ?? ''));
                    $receipt_date       = parseExcelDate($row[$colMap['receipt_date']] ?? '');
                    $po_number          = trim((string)($row[$colMap['po_number']] ?? ''));
                    $item_number        = trim((string)($row[$colMap['item_number']] ?? ''));
                    $item_description   = trim((string)($row[$colMap['item_description']] ?? ''));
                    $qty_shipped        = parseExcelFloat($row[$colMap['qty_shipped']] ?? null, 0.0);
                    $qty_invoiced       = parseExcelFloat($row[$colMap['qty_invoiced']] ?? null, 0.0);
                    $u_of_m             = trim((string)($row[$colMap['u_of_m']] ?? ''));
                    $unit_cost          = parseExcelFloat($row[$colMap['unit_cost']] ?? null, 0.0);
                    $parsedExtCost      = parseExcelFloat($row[$colMap['extended_cost']] ?? null, 0.0);
                    $extended_cost      = $parsedExtCost > 0 ? $parsedExtCost : ($qty_invoiced * $unit_cost);

                    $vendor_id          = trim((string)($row[$colMap['vendor_id']] ?? ''));
                    $vendor_name        = trim((string)($row[$colMap['vendor_name']] ?? ''));
                    $posting_status     = trim((string)($row[$colMap['posting_status']] ?? ''));
                    $posted_user_id     = trim((string)($row[$colMap['posted_user_id']] ?? ''));
                    $item_class_code    = trim((string)($row[$colMap['item_class_code']] ?? ''));
                    $clas_flag          = trim((string)($row[$colMap['clas_flag']] ?? ''));
                    $item_category      = trim((string)($row[$colMap['item_category']] ?? ''));
                    $qty_uom            = parseExcelFloat($row[$colMap['qty_uom']] ?? null, 1.0);
                    $outlet             = trim((string)($row[$colMap['outlet']] ?? ''));
                    $qty_return         = parseExcelFloat($row[$colMap['qty_return']] ?? null, 0.0);

                    if (empty($pop_receipt_number) && empty($item_number)) {
                        continue;
                    }

                    $pop_receipt_number_esc = mysqli_real_escape_string($conn, $pop_receipt_number);
                    $pop_type_esc           = mysqli_real_escape_string($conn, $pop_type);
                    $receipt_date_esc       = mysqli_real_escape_string($conn, $receipt_date);
                    $po_number_esc          = mysqli_real_escape_string($conn, $po_number);
                    $item_number_esc        = mysqli_real_escape_string($conn, $item_number);
                    $item_description_esc   = mysqli_real_escape_string($conn, $item_description);
                    $u_of_m_esc             = mysqli_real_escape_string($conn, $u_of_m);
                    $vendor_id_esc          = mysqli_real_escape_string($conn, $vendor_id);
                    $vendor_name_esc        = mysqli_real_escape_string($conn, $vendor_name);
                    $posting_status_esc     = mysqli_real_escape_string($conn, $posting_status);
                    $posted_user_id_esc     = mysqli_real_escape_string($conn, $posted_user_id);
                    $item_class_code_esc    = mysqli_real_escape_string($conn, $item_class_code);
                    $clas_flag_esc          = mysqli_real_escape_string($conn, $clas_flag);
                    $item_category_esc      = mysqli_real_escape_string($conn, $item_category);
                    $outlet_esc             = mysqli_real_escape_string($conn, $outlet);

                    $sqlInsert = "INSERT INTO receiving (
                        pop_receipt_number, pop_type, receipt_date, po_number,
                        item_number, item_description, qty_shipped, qty_invoiced,
                        u_of_m, unit_cost, extended_cost, vendor_id, vendor_name,
                        posting_status, posted_user_id, item_class_code, clas_flag,
                        item_category, qty_uom, outlet, qty_return
                    ) VALUES (
                        '$pop_receipt_number_esc', '$pop_type_esc', '$receipt_date_esc', '$po_number_esc',
                        '$item_number_esc', '$item_description_esc', '$qty_shipped', '$qty_invoiced',
                        '$u_of_m_esc', '$unit_cost', '$extended_cost', '$vendor_id_esc', '$vendor_name_esc',
                        '$posting_status_esc', '$posted_user_id_esc', '$item_class_code_esc', '$clas_flag_esc',
                        '$item_category_esc', '$qty_uom', '$outlet_esc', '$qty_return'
                    )";

                    $result = dbQuery($conn, $sqlInsert);
                    if (!$result) {
                        throw new Exception("Error inserting row $rowIndex: " . mysqli_error($conn));
                    }
                }

                mysqli_commit($conn);
                redirectSuccess($currentPage);
            } catch (Exception $e) {
                mysqli_rollback($conn);
                echo "<script>alert('Failed to import file: " . addslashes($e->getMessage()) . "');</script>";
            }
        } else {
            echo "<script>alert('Invalid file type! Please upload .xlsx, .xls, or .csv');</script>";
        }
    } else {
        echo "<script>alert('Please select a file to upload!');</script>";
    }
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Receiving</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage Receiving Records
                </p>
            </div>

            <!-- New Receiving Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Receiving Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col gap-stack-lg">
                        <div class="w-full space-y-unit px-4">

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">

                                <!-- POP Receipt Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_pop_receipt_number">
                                        POP Receipt Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_pop_receipt_number" placeholder="Enter POP receipt number"
                                        type="text" name="pop_receipt_number" required />
                                </div>

                                <!-- POP Type -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_pop_type">
                                        POP Type
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_pop_type" placeholder="Enter POP type"
                                        type="text" name="pop_type" required />
                                </div>

                                <!-- Receipt Date -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_receipt_date">
                                        Receipt Date
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_receipt_date" type="date" name="receipt_date" required />
                                </div>

                                <!-- PO Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_po_number">
                                        PO Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_po_number" placeholder="Enter PO number"
                                        type="text" name="po_number" required />
                                </div>

                                <!-- Item Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_number">
                                        Item Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_number" placeholder="Enter item number"
                                        type="text" name="item_number" required />
                                </div>

                                <!-- Item Description -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_description">
                                        Item Description
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_description" placeholder="Enter item description"
                                        type="text" name="item_description" required />
                                </div>

                                <!-- Qty Shipped -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_shipped">
                                        Qty Shipped
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_shipped" placeholder="0" type="number"
                                        step="0.0001" name="qty_shipped" />
                                </div>

                                <!-- Qty Invoiced -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_invoiced">
                                        Qty Invoiced
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_invoiced" placeholder="0" type="number"
                                        step="0.0001" name="qty_invoiced" />
                                </div>

                                <!-- U of M -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_u_of_m">
                                        U of M
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_u_of_m" placeholder="e.g. PCS, KG, BOX"
                                        type="text" name="u_of_m" required />
                                </div>

                                <!-- Unit Cost -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_unit_cost">
                                        Unit Cost
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_unit_cost" placeholder="0.00" type="number"
                                        step="0.01" name="unit_cost" />
                                </div>

                                <!-- Extended Cost (Auto-calculated) -->
                                <div class="flex flex-col gap-1">
                                    <label for="input_extended_cost"
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">
                                        Extended Cost
                                    </label>
                                    <input id="input_extended_cost" name="extended_cost" type="number"
                                        step="0.01" disabled
                                        placeholder="Auto-fill: qty invoiced x qty Shipped"
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md transition-all placeholder:text-slate-400 outline-none cursor-not-allowed bg-surface-container-low text-on-surface-variant" />
                                </div>

                                <!-- Vendor ID -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_vendor_id">
                                        Vendor ID
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_vendor_id" placeholder="Enter vendor ID"
                                        type="text" name="vendor_id" required />
                                </div>

                                <!-- Vendor Name -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_vendor_name">
                                        Vendor Name
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_vendor_name" placeholder="Enter vendor name"
                                        type="text" name="vendor_name" required />
                                </div>

                                <!-- Posting Status -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_posting_status">
                                        Posting Status
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_posting_status" placeholder="Enter posting status"
                                        type="text" name="posting_status" required />
                                </div>

                                <!-- Posted User ID -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_posted_user_id">
                                        Posted User ID
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_posted_user_id" placeholder="Enter posted user ID"
                                        type="text" name="posted_user_id" required />
                                </div>

                                <!-- Item Class Code -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_class_code">
                                        Item Class Code
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_class_code" placeholder="Enter item class code"
                                        type="text" name="item_class_code" />
                                </div>

                                <!-- Clas Flag -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_clas_flag">
                                        Class Flag
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_clas_flag" placeholder="Enter class flag"
                                        type="text" name="clas_flag" />
                                </div>

                                <!-- Item Category -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_category">
                                        Item Category
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_category" placeholder="Enter item category"
                                        type="text" name="item_category" />
                                </div>

                                <!-- Qty UOM -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_uom">
                                        Qty UOM
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_uom" placeholder="1.0000" type="number"
                                        step="0.0001" name="qty_uom" value="1" />
                                </div>

                                <!-- Outlet -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_outlet">
                                        Outlet
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_outlet" placeholder="Enter outlet"
                                        type="text" name="outlet" required />
                                </div>

                                <!-- Qty Return -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_return">
                                        Qty Return
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_return" placeholder="0" type="number"
                                        step="0.0001" name="qty_return" value="0" />
                                </div>

                                <!-- Submit & Import Buttons -->
                                <div class="col-span-3 flex justify-end gap-3 mt-2">
                                    <button type="button" id="openImportReceivingModalBtn"
                                        class="bg-emerald-600 text-white h-11 px-6 rounded-lg font-bold hover:bg-emerald-700 transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer">
                                        <span class="material-symbols-outlined text-sm">upload_file</span>
                                        Import Excel
                                    </button>
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addReceiving">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Receiving
                                    </button>
                                </div>
                            </div>

                            <p class="text-[12px] text-on-surface-variant">
                                Helper Text: Extended cost is auto-calculated from Qty Invoiced x Qty Shipped.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Receiving Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <!-- Table Header: title + search + per_page -->
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                style="font-variation-settings: 'FILL' 1">local_shipping</span>
                            Receiving List
                            <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                                <?= number_format($totalRows) ?> records
                            </span>
                        </h3>
                        <!-- Search & per-page form -->
                        <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                            <input type="hidden" name="page" value="receiving" />
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                                <input type="text" name="q" id="receivingSearchInput"
                                    value="<?= htmlspecialchars($searchQuery) ?>"
                                    placeholder="Search receipt / PO / item…"
                                    class="h-9 pl-8 pr-3 w-56 border border-[#CBD5E1] rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none placeholder:text-slate-400" />
                            </div>
                            <select name="per_page" id="perPageSelect"
                                class="h-9 border border-[#CBD5E1] rounded-lg px-2 text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none bg-white cursor-pointer"
                                onchange="this.form.submit()">
                                <?php foreach ([25, 50, 100, 200] as $opt): ?>
                                    <option value="<?= $opt ?>" <?= $perPage == $opt ? 'selected' : '' ?>>
                                        <?= $opt ?> / page
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit"
                                class="h-9 px-4 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-[#001f70] transition-colors">
                                Filter
                            </button>
                            <?php if ($searchQuery !== ''): ?>
                                <a href="?page=receiving&per_page=<?= $perPage ?>"
                                    class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">close</span>
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table id="receivingTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    POP Receipt No.</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    POP Type</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Receipt Date</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    PO Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Description</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Shipped</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Invoiced</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    U of M</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Unit Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Extended Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Vendor ID</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Vendor Name</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Posting Status</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Posted User</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Class</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Class Flag</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Category</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty UOM</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Outlet</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Return</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right whitespace-nowrap">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($getAllReceiving)):
                                $rowCount++;
                            ?>
                                <tr data-receiving-id="<?= htmlspecialchars($row['receiving_id']) ?>">
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['pop_receipt_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['pop_type']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['receipt_date']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['po_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['item_description']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_shipped']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_invoiced']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['u_of_m']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['unit_cost']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['extended_cost']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['vendor_id']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['vendor_name']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['posting_status']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['posted_user_id']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_class_code']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['clas_flag']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_category']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_uom']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['outlet']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_return']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant text-right">
                                        <button type="button"
                                            class="delete-btn text-error hover:text-error/80 cursor-pointer">
                                            <span class="material-symbols-outlined text-3xl!">delete</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="22" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">search_off</span>
                                        No receiving records found<?= $searchQuery !== '' ? ' for &ldquo;' . htmlspecialchars($searchQuery) . '&rdquo;' : '' ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer -->
                <?php
                $firstRow = $totalRows > 0 ? $offset + 1 : 0;
                $lastRow  = min($offset + $perPage, $totalRows);
                $baseParams = 'page=receiving';
                if ($searchQuery !== '') $baseParams .= '&q=' . urlencode($searchQuery);
                $baseParams .= '&per_page=' . $perPage;

                $windowSize = 5;
                $half       = (int)floor($windowSize / 2);
                $startWin   = max(1, min($pageNum - $half, $totalPages - $windowSize + 1));
                $endWin     = min($totalPages, $startWin + $windowSize - 1);
                ?>
                <div class="px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <!-- Info text -->
                    <span class="text-body-sm text-on-surface-variant">
                        Showing <span class="font-semibold text-on-surface"><?= number_format($firstRow) ?></span>
                        &ndash;
                        <span class="font-semibold text-on-surface"><?= number_format($lastRow) ?></span>
                        of
                        <span class="font-semibold text-on-surface"><?= number_format($totalRows) ?></span> records
                        <?php if ($searchQuery !== ''): ?>
                            <span class="text-primary">(filtered)</span>
                        <?php endif; ?>
                    </span>

                    <!-- Page buttons -->
                    <div class="flex items-center gap-1">
                        <!-- Prev -->
                        <?php if ($pageNum > 1): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNum - 1 ?>"
                                class="p-2 rounded hover:bg-white text-on-surface-variant transition-colors">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </a>
                        <?php else: ?>
                            <span class="p-2 rounded text-on-surface-variant opacity-30 cursor-default">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </span>
                        <?php endif; ?>

                        <!-- First page + ellipsis -->
                        <?php if ($startWin > 1): ?>
                            <a href="?<?= $baseParams ?>&p=1"
                                class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors">1</a>
                            <?php if ($startWin > 2): ?>
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">&hellip;</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Window pages -->
                        <?php for ($pg = $startWin; $pg <= $endWin; $pg++): ?>
                            <?php if ($pg === $pageNum): ?>
                                <span class="w-8 h-8 flex items-center justify-center rounded bg-primary text-white font-bold text-xs"><?= $pg ?></span>
                            <?php else: ?>
                                <a href="?<?= $baseParams ?>&p=<?= $pg ?>"
                                    class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors"><?= $pg ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Ellipsis + last page -->
                        <?php if ($endWin < $totalPages): ?>
                            <?php if ($endWin < $totalPages - 1): ?>
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">&hellip;</span>
                            <?php endif; ?>
                            <a href="?<?= $baseParams ?>&p=<?= $totalPages ?>"
                                class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors"><?= $totalPages ?></a>
                        <?php endif; ?>

                        <!-- Next -->
                        <?php if ($pageNum < $totalPages): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNum + 1 ?>"
                                class="p-2 rounded hover:bg-white text-on-surface-variant transition-colors">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </a>
                        <?php else: ?>
                            <span class="p-2 rounded text-on-surface-variant opacity-30 cursor-default">
                                <span class="material-symbols-outlined">chevron_right</span>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="p-stack-lg rounded-xl bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary mb-2">info</span>
                    <h4 class="font-bold text-primary mb-1">Standardization</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Keep all receiving entries consistent across outlets and vendors.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Each receiving record links PO, vendor, and item for full traceability.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Accurate receiving values support inventory and audit reporting.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Delete Confirmation Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteReceivingModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Receiving Record?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete this receiving record?
                <span class="font-bold text-on-surface" id="deleteReceivingLabel"></span>
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_receiving_id" id="delete_receiving_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteReceiving">
                Delete
            </button>
        </form>
    </div>
</div>

<!-- Import Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="importReceivingModal">
    <div class="bg-surface-container-lowest w-full max-w-xl rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50 flex items-center justify-between">
            <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">upload_file</span>
                Import Receiving Excel
            </h3>
            <button type="button" class="close-modal text-on-surface-variant hover:text-primary transition-colors cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="post" action="" enctype="multipart/form-data" class="p-stack-lg space-y-4">
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-body-sm flex gap-3 items-start">
                <span class="material-symbols-outlined text-amber-600 shrink-0">warning</span>
                <div>
                    <span class="font-bold">Perhatian:</span> Mengimpor file ini akan <span class="font-bold underline">menghapus secara permanen seluruh data receiving lama</span> dan menggantikannya dengan isi file Excel baru.
                </div>
            </div>

            <div class="space-y-1">
                <label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                    Pilih File Excel / CSV (.xlsx, .xls, .csv)
                </label>
                <input type="file" name="excel_file" accept=".xlsx, .xls, .csv" required
                    class="w-full border border-[#CBD5E1] rounded-lg p-2.5 focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none bg-white text-body-sm text-on-surface-variant file:mr-4 file:py-1.5 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20 cursor-pointer" />
            </div>

            <div class="bg-surface-container-low p-3.5 rounded-lg border border-outline-variant text-xs text-on-surface-variant space-y-1">
                <div class="font-bold text-primary flex items-center gap-1">
                    <span class="material-symbols-outlined text-sm">info</span> Format Kolom Excel (Baris 1 = Header):
                </div>
                <div class="grid grid-cols-2 gap-x-2 gap-y-1 pl-5 list-disc text-[11px] font-mono">
                    <div>A: POP Receipt No</div>
                    <div>B: POP Type</div>
                    <div>C: Receipt Date (YYYY-MM-DD)</div>
                    <div>D: PO Number</div>
                    <div>E: Item Number</div>
                    <div>F: Item Description</div>
                    <div>G: Qty Shipped</div>
                    <div>H: Qty Invoiced</div>
                    <div>I: U of M</div>
                    <div>J: Unit Cost</div>
                    <div>K: Extended Cost</div>
                    <div>L: Vendor ID</div>
                    <div>M: Vendor Name</div>
                    <div>N: Posting Status</div>
                    <div>O: Posted User ID</div>
                    <div>P: Item Class Code</div>
                    <div>Q: Class Flag</div>
                    <div>R: Item Category</div>
                    <div>S: Qty UOM</div>
                    <div>T: Outlet</div>
                    <div>U: Qty Return</div>
                </div>
            </div>

            <div class="flex justify-end gap-stack-md pt-2 border-t border-outline-variant">
                <button type="button"
                    class="close-modal cursor-pointer px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors">
                    Batal
                </button>
                <button type="submit" name="importReceiving"
                    class="cursor-pointer bg-emerald-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">upload_file</span>
                    Import Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const deleteReceivingModal = document.getElementById("deleteReceivingModal");
    const deleteReceivingLabel = document.getElementById("deleteReceivingLabel");
    const deleteReceivingIdInput = document.getElementById("delete_receiving_id");
    const receivingTableBody = document.querySelector("#receivingTable tbody");

    const qtyShippedInput = document.getElementById("input_qty_shipped");
    const unitCostInput = document.getElementById("input_unit_cost");
    const extendedCostInput = document.getElementById("input_extended_cost");

    const importReceivingModal = document.getElementById("importReceivingModal");
    const openImportReceivingModalBtn = document.getElementById("openImportReceivingModalBtn");

    if (openImportReceivingModalBtn && importReceivingModal) {
        openImportReceivingModalBtn.addEventListener("click", () => {
            openModal(importReceivingModal);
        });
    }

    // Kalkulasi extended cost — logika spesifik halaman ini
    function recalculateExtendedCost() {
        const qty = parseFloat(qtyShippedInput.value) || 0;
        const cost = parseFloat(unitCostInput.value) || 0;
        extendedCostInput.value = (qty * cost).toFixed(2);
    }

    qtyShippedInput.addEventListener("input", recalculateExtendedCost);
    unitCostInput.addEventListener("input", recalculateExtendedCost);

    receivingTableBody.addEventListener("click", function(e) {
        const deleteBtn = e.target.closest(".delete-btn");
        if (!deleteBtn) return;

        const row = e.target.closest("tr");
        const receivingId = row.dataset.receivingId;
        const popReceiptNo = row.cells[0].textContent.trim();

        deleteReceivingIdInput.value = receivingId;
        deleteReceivingLabel.textContent = `#${receivingId} - ${popReceiptNo}`;
        openModal(deleteReceivingModal);
    });

    setupCloseModalButtons([deleteReceivingModal, importReceivingModal]);
    setupEscapeKey([deleteReceivingModal, importReceivingModal]);
</script>