<?php
include 'connection.php';

$getAllItem   = dbQuery($conn, "SELECT item_id, item_number, item_desc FROM master_item ORDER BY item_number");
$getAllOutlet = dbQuery($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");

$allItems   = mysqli_fetch_all($getAllItem, MYSQLI_ASSOC);
$allOutlets = mysqli_fetch_all($getAllOutlet, MYSQLI_ASSOC);

$currentPage = getCurrentPage('sales');

// ── Pagination & Search ──────────────────────────────────────
$perPage     = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNum     = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

$whereClause = '';
if ($searchQuery !== '') {
    $esc = mysqli_real_escape_string($conn, $searchQuery);
    $whereClause = "WHERE no_invoice LIKE '%$esc%' OR item_number LIKE '%$esc%' OR item_description LIKE '%$esc%'";
}

$countResult = dbQuery($conn, "SELECT COUNT(*) as total FROM sales $whereClause");
$totalRows   = (int)mysqli_fetch_assoc($countResult)['total'];
$totalPages  = max(1, (int)ceil($totalRows / $perPage));
$pageNum     = min($pageNum, $totalPages);
$offset      = ($pageNum - 1) * $perPage;

$getAllSales  = dbQuery($conn, "SELECT * FROM sales $whereClause ORDER BY sales_id DESC LIMIT $perPage OFFSET $offset");
// ─────────────────────────────────────────────────────────────

if (isset($_POST['addSale'])) {
    $no_invoice       = getInput($conn, 'no_invoice');
    $item_number      = getInput($conn, 'item_number');
    $item_description = getInput($conn, 'item_description');
    $quantity         = getInput($conn, 'quantity');
    $unit_price       = getInput($conn, 'unit_price');
    $extended_price   = floatval($quantity) * floatval($unit_price);

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO sales (no_invoice, item_number, item_description, quantity, unit_price, extended_price, tanggal) VALUES ('$no_invoice', '$item_number', '$item_description', '$quantity', '$unit_price', '$extended_price', CURDATE())",
        $currentPage
    );
}

if (isset($_POST['deleteSales'])) {
    $sales_id = getInput($conn, 'delete_sales_id');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM sales WHERE sales_id='$sales_id'",
        $currentPage
    );
}

if (isset($_POST['importSales'])) {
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
                        'no_invoice'       => ['no_invoice', 'invoice_no', 'invoice_number'],
                        'item_number'      => ['item_number', 'item_no'],
                        'item_description' => ['item_description', 'item_desc', 'description'],
                        'quantity'         => ['quantity', 'qty'],
                        'unit_price'       => ['unit_price'],
                        'extended_price'   => ['extended_price'],
                        'tanggal'          => ['tanggal', 'date'],
                    ],
                    [
                        'no_invoice'       => 'A',
                        'item_number'      => 'B',
                        'item_description' => 'C',
                        'quantity'         => 'D',
                        'unit_price'       => 'E',
                        'extended_price'   => 'F',
                        'tanggal'          => 'G',
                    ]
                );

                mysqli_begin_transaction($conn);

                // Replace all existing sales data inside transaction
                dbQuery($conn, "DELETE FROM sales");

                foreach ($rows as $rowIndex => $row) {
                    if ($rowIndex === 1) {
                        // Skip header row
                        continue;
                    }

                    $no_invoice       = trim((string)($row[$colMap['no_invoice']] ?? ''));
                    $item_number      = trim((string)($row[$colMap['item_number']] ?? ''));
                    $item_description = trim((string)($row[$colMap['item_description']] ?? ''));
                    $quantity         = (int)round(parseExcelFloat($row[$colMap['quantity']] ?? null, 0.0));
                    $unit_price       = parseExcelFloat($row[$colMap['unit_price']] ?? null, 0.0);
                    $parsedExtPrice   = parseExcelFloat($row[$colMap['extended_price']] ?? null, 0.0);
                    $extended_price   = $parsedExtPrice > 0 ? $parsedExtPrice : ($quantity * $unit_price);
                    $tanggal          = parseExcelDate($row[$colMap['tanggal']] ?? '');

                    if (empty($no_invoice) && empty($item_number)) {
                        continue;
                    }

                    $no_invoice_esc       = mysqli_real_escape_string($conn, $no_invoice);
                    $item_number_esc      = mysqli_real_escape_string($conn, $item_number);
                    $item_description_esc = mysqli_real_escape_string($conn, $item_description);
                    $tanggal_esc          = mysqli_real_escape_string($conn, $tanggal);

                    $sqlInsert = "INSERT INTO sales (no_invoice, item_number, item_description, quantity, unit_price, extended_price, tanggal) 
                                  VALUES ('$no_invoice_esc', '$item_number_esc', '$item_description_esc', '$quantity', '$unit_price', '$extended_price', '$tanggal_esc')";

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
                <h2 class="font-h1 text-h1 text-primary">Sales</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage Sales
                </p>
            </div>

            <!-- New SoH Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Sales Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col md:flex-row items-end gap-stack-lg ">
                        <div class="flex-1 w-full space-y-unit px-4">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_no_invoice">
                                        No Invoice
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_no_invoice" placeholder="Enter invoice number" type="text"
                                        name="no_invoice" required />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_number">
                                        Item Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_number" placeholder="Enter item number" type="text"
                                        name="item_number" required />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_description">
                                        Item Description
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_description" placeholder="Enter item description" type="text"
                                        name="item_description" />
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_quantity">
                                        Qty
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_quantity" placeholder="Enter quantity" type="number" min="0" name="quantity"
                                        required />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_unit_price">
                                        Unit Price
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_unit_price" placeholder="Enter unit price" type="number" step="0.01" min="0" name="unit_price"
                                        required />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="extended_price"
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">
                                        Extended Price
                                    </label>
                                    <input id="extended_price" name="extended_price" type="number" step="0.01" disabled placeholder="Auto-fill extended price based on qty & unit price"
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none cursor-not-allowed bg-surface-container-low text-on-surface-variant" />
                                </div>

                                <!-- Action Buttons -->
                                <div class="col-span-1 md:col-span-2 flex justify-end gap-3 mt-2">
                                    <button type="button" id="openImportModalBtn"
                                        class="bg-emerald-600 text-white h-11 px-6 rounded-lg font-bold hover:bg-emerald-700 transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer">
                                        <span class="material-symbols-outlined text-sm">upload_file</span>
                                        Import Excel
                                    </button>
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addSale">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Sale
                                    </button>
                                </div>
                            </div>
                            <p class="text-[12px] text-on-surface-variant">
                                Helper Text: Use standard measurement abbreviations for clear inventory audits.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Sales Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <!-- Table Header: title + search + per_page -->
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary"
                                style="font-variation-settings: 'FILL' 1">inventory_2</span>
                            Sales List
                            <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                                <?= number_format($totalRows) ?> records
                            </span>
                        </h3>
                        <!-- Search & per-page form -->
                        <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                            <input type="hidden" name="page" value="sales" />
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                                <input type="text" name="q" id="salesSearchInput"
                                    value="<?= htmlspecialchars($searchQuery) ?>"
                                    placeholder="Search invoice / item…"
                                    class="h-9 pl-8 pr-3 w-52 border border-[#CBD5E1] rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none placeholder:text-slate-400" />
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
                                <a href="?page=sales&per_page=<?= $perPage ?>"
                                    class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">close</span>
                                </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table id="salesTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    No Invoice</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Description</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Quantity</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Unit Price</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Extended Price</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Tanggal</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($getAllSales)):
                                $rowCount++;
                            ?>
                                <tr data-sales-id="<?= htmlspecialchars($row['sales_id']) ?>">
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['no_invoice']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['item_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['item_description']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars((string)(float)$row['quantity']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['unit_price']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['extended_price']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['tanggal']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5">
                                        <button type="button"
                                            class="delete-btn text-error hover:text-error/80 cursor-pointer">
                                            <span class="material-symbols-outlined text-3xl!">delete</span>
                                        </button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="8" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">search_off</span>
                                        No sales records found<?= $searchQuery !== '' ? ' for "' . htmlspecialchars($searchQuery) . '"' : '' ?>.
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
                // Build base URL params (preserve search & per_page)
                $baseParams = 'page=sales';
                if ($searchQuery !== '') $baseParams .= '&q=' . urlencode($searchQuery);
                $baseParams .= '&per_page=' . $perPage;

                // Window of page buttons to show
                $windowSize = 5;
                $half       = (int)floor($windowSize / 2);
                $startWin   = max(1, min($pageNum - $half, $totalPages - $windowSize + 1));
                $endWin     = min($totalPages, $startWin + $windowSize - 1);
                ?>
                <div class="px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <!-- Info text -->
                    <span class="text-body-sm text-on-surface-variant">
                        Showing <span class="font-semibold text-on-surface"><?= number_format($firstRow) ?></span>
                        –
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
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">…</span>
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
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">…</span>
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
                        Keep all SoH entries consistent across outlets and items.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Each SoH record connects item and outlet data for traceability.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Accurate stock values support inventory and audit reporting.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Delete Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Sales?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete this Sales record?
                <span class="font-bold text-on-surface" id="deleteSalesLabel"></span>
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_sales_id" id="delete_sales_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteSales">
                Delete
            </button>
        </form>
    </div>
</div>

<!-- Import Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="importModal">
    <div class="bg-surface-container-lowest w-full max-w-lg rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50 flex items-center justify-between">
            <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">upload_file</span>
                Import Sales Excel
            </h3>
            <button type="button" class="close-modal text-on-surface-variant hover:text-primary transition-colors cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="post" action="" enctype="multipart/form-data" class="p-stack-lg space-y-4">
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-lg text-amber-800 text-body-sm flex gap-3 items-start">
                <span class="material-symbols-outlined text-amber-600 shrink-0">warning</span>
                <div>
                    <span class="font-bold">Perhatian:</span> Mengimpor file ini akan <span class="font-bold underline">menghapus secara permanen seluruh data sales lama</span> dan menggantikannya dengan isi file Excel baru.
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
                    <div>A: No Invoice</div>
                    <div>B: Item Number</div>
                    <div>C: Item Description</div>
                    <div>D: Quantity</div>
                    <div>E: Unit Price</div>
                    <div>F: Extended Price</div>
                    <div>G: Tanggal (YYYY-MM-DD)</div>
                </div>
            </div>

            <div class="flex justify-end gap-stack-md pt-2 border-t border-outline-variant">
                <button type="button"
                    class="close-modal cursor-pointer px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors">
                    Batal
                </button>
                <button type="submit" name="importSales"
                    class="cursor-pointer bg-emerald-600 text-white px-8 py-2 rounded-lg font-bold hover:bg-emerald-700 transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">upload_file</span>
                    Import Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const deleteModal = document.getElementById("deleteModal");
    const deleteSalesLabel = document.getElementById("deleteSalesLabel");
    const deleteSalesIdInput = document.getElementById("delete_sales_id");
    const itemNumberSelect = document.getElementById("input_item_number");
    const itemDescriptionInput = document.getElementById("input_item_description");
    const salesTableBody = document.querySelector("#salesTable tbody");
    const items = <?php echo json_encode($allItems, JSON_HEX_TAG); ?>;

    const quantityInput = document.getElementById("input_quantity");
    const unitPriceInput = document.getElementById("input_unit_price");
    const extendedPriceInput = document.getElementById("extended_price");

    const importModal = document.getElementById("importModal");
    const openImportModalBtn = document.getElementById("openImportModalBtn");

    if (openImportModalBtn && importModal) {
        openImportModalBtn.addEventListener("click", () => {
            openModal(importModal);
        });
    }

    function recalculateExtendedPrice() {
        const qty = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(unitPriceInput.value) || 0;
        extendedPriceInput.value = (qty * price).toFixed(2);
    }

    quantityInput.addEventListener("input", recalculateExtendedPrice);
    unitPriceInput.addEventListener("input", recalculateExtendedPrice);

    salesTableBody.addEventListener("click", function(e) {
        const deleteBtn = e.target.closest(".delete-btn");
        if (!deleteBtn) return;

        const row = e.target.closest("tr");
        const salesId = row.dataset.salesId;
        const itemNumber = row.cells[1].textContent.trim();

        deleteSalesIdInput.value = salesId;
        deleteSalesLabel.textContent = `#${salesId} - ${itemNumber}`;
        openModal(deleteModal);
    });

    itemNumberSelect.addEventListener("change", () => {
        const selectedItem = findItemById(items, itemNumberSelect.value);
        itemDescriptionInput.value = selectedItem ? selectedItem.item_desc : "";
    });

    setupCloseModalButtons([deleteModal, importModal]);
    setupEscapeKey([deleteModal, importModal]);
</script>
