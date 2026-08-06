<?php
include 'connection.php';

// Quick total counts query for summary dashboard
$totalSalesRes     = dbQuery($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(extended_price), 0) AS total_val FROM sales");
$totalSalesData    = mysqli_fetch_assoc($totalSalesRes);

$totalReceivingRes  = dbQuery($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(extended_cost), 0) AS total_val FROM receiving");
$totalReceivingData = mysqli_fetch_assoc($totalReceivingRes);

$totalMovementRes   = dbQuery($conn, "SELECT COUNT(*) AS total FROM movement");
$totalMovementData  = mysqli_fetch_assoc($totalMovementRes);

$totalSohRes        = dbQuery($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(qty), 0) AS total_qty FROM soh");
$totalSohData       = mysqli_fetch_assoc($totalSohRes);

// Filter setup
$reportType = isset($_GET['type']) ? $_GET['type'] : 'sales';
$startDate  = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$endDate    = isset($_GET['end_date']) ? $_GET['end_date'] : '';
$perPage    = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNum    = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;

// Build query based on report type
$whereSQL = '';
if ($reportType === 'sales') {
    if ($startDate !== '') {
        $stEsc = mysqli_real_escape_string($conn, $startDate);
        $whereSQL .= " WHERE tanggal >= '$stEsc'";
    }
    if ($endDate !== '') {
        $enEsc = mysqli_real_escape_string($conn, $endDate);
        $whereSQL .= ($whereSQL !== '' ? " AND" : " WHERE") . " tanggal <= '$enEsc'";
    }

    $countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM sales $whereSQL");
    $totalRows  = (int)mysqli_fetch_assoc($countRes)['total'];
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    $pageNum    = min($pageNum, $totalPages);
    $offset     = ($pageNum - 1) * $perPage;

    $reportData = dbQuery($conn, "SELECT * FROM sales $whereSQL ORDER BY tanggal DESC, sales_id DESC LIMIT $perPage OFFSET $offset");
} elseif ($reportType === 'receiving') {
    if ($startDate !== '') {
        $stEsc = mysqli_real_escape_string($conn, $startDate);
        $whereSQL .= " WHERE receipt_date >= '$stEsc'";
    }
    if ($endDate !== '') {
        $enEsc = mysqli_real_escape_string($conn, $endDate);
        $whereSQL .= ($whereSQL !== '' ? " AND" : " WHERE") . " receipt_date <= '$enEsc'";
    }

    $countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM receiving $whereSQL");
    $totalRows  = (int)mysqli_fetch_assoc($countRes)['total'];
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    $pageNum    = min($pageNum, $totalPages);
    $offset     = ($pageNum - 1) * $perPage;

    $reportData = dbQuery($conn, "SELECT * FROM receiving $whereSQL ORDER BY receipt_date DESC, receiving_id DESC LIMIT $perPage OFFSET $offset");
} elseif ($reportType === 'movement') {
    if ($startDate !== '') {
        $stEsc = mysqli_real_escape_string($conn, $startDate);
        $whereSQL .= " WHERE m.start_date >= '$stEsc'";
    }
    if ($endDate !== '') {
        $enEsc = mysqli_real_escape_string($conn, $endDate);
        $whereSQL .= ($whereSQL !== '' ? " AND" : " WHERE") . " m.end_date <= '$enEsc'";
    }

    $countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM movement m $whereSQL");
    $totalRows  = (int)mysqli_fetch_assoc($countRes)['total'];
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    $pageNum    = min($pageNum, $totalPages);
    $offset     = ($pageNum - 1) * $perPage;

    $reportData = dbQuery($conn, "SELECT m.*, mi.item_number, mi.item_desc, o.outlet_name FROM movement m LEFT JOIN master_item mi ON m.item_id = mi.item_id LEFT JOIN outlet o ON m.outlet_id = o.outlet_id $whereSQL ORDER BY m.movement_id DESC LIMIT $perPage OFFSET $offset");
} else { // soh
    $countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM soh s");
    $totalRows  = (int)mysqli_fetch_assoc($countRes)['total'];
    $totalPages = max(1, (int)ceil($totalRows / $perPage));
    $pageNum    = min($pageNum, $totalPages);
    $offset     = ($pageNum - 1) * $perPage;

    $reportData = dbQuery($conn, "SELECT s.*, mi.item_number, mi.item_desc, o.outlet_name FROM soh s LEFT JOIN master_item mi ON s.item_id = mi.item_id LEFT JOIN outlet o ON s.outlet_id = o.outlet_id ORDER BY s.soh_id DESC LIMIT $perPage OFFSET $offset");
}
?>

<style>
@media print {
    @page {
        size: A4 portrait;
        margin: 10mm 8mm;
    }

    /* Hide navigation, header, filter form, buttons, and pagination controls when printing */
    nav, 
    header, 
    .no-print,
    #reportFilterCard,
    .table-footer {
        display: none !important;
    }

    /* Reset background and layout for clean PDF printing */
    html, body, main, section, div {
        background: #ffffff !important;
        color: #000000 !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: visible !important;
        height: auto !important;
    }

    body {
        font-size: 10pt !important;
    }

    /* Print header styling */
    .print-report-header {
        margin-bottom: 12px !important;
        border-bottom: 2px solid #00288e !important;
        padding-bottom: 6px !important;
    }

    /* Summary cards layout in PDF */
    .bento-summary-grid {
        display: grid !important;
        grid-template-columns: repeat(4, 1fr) !important;
        gap: 8px !important;
        margin-bottom: 16px !important;
        page-break-inside: avoid !important;
    }

    .bento-summary-card {
        border: 1px solid #cbd5e1 !important;
        padding: 8px 10px !important;
        border-radius: 6px !important;
        background: #f8fafc !important;
    }

    .bento-summary-card h3 {
        font-size: 13pt !important;
    }

    /* Detailed Report Table layout in PDF */
    .report-table-card {
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        overflow: visible !important;
    }

    .overflow-x-auto {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        table-layout: fixed !important;
        border-collapse: collapse !important;
    }

    th, td {
        border: 1px solid #cbd5e1 !important;
        padding: 5px 6px !important;
        font-size: 8pt !important;
        color: #000000 !important;
        white-space: normal !important;
        word-wrap: break-word !important;
        word-break: break-word !important;
        overflow-wrap: break-word !important;
    }

    .whitespace-nowrap {
        white-space: normal !important;
    }

    th {
        background-color: #f1f5f9 !important;
        font-weight: bold !important;
        font-size: 8pt !important;
    }

    tr {
        page-break-inside: avoid !important;
    }
}
</style>

<main class="flex-1 flex flex-col overflow-hidden">
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            
            <!-- Page Title -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 print-report-header">
                <div>
                    <h2 class="font-h1 text-h1 text-primary">System Reports & Analytics</h2>
                    <p class="font-body-md text-on-surface-variant mt-unit">
                        Comprehensive summary of sales, receiving, inventory movement, and stock levels.
                    </p>
                </div>
                <button onclick="window.print()" class="no-print bg-primary text-white h-11 px-6 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer self-start md:self-auto">
                    <span class="material-symbols-outlined text-sm">print</span>
                    Print / Export Report
                </button>
            </div>

            <!-- Bento Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-stack-md bento-summary-grid">
                <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant shadow-sm relative overflow-hidden bento-summary-card">
                    <p class="text-body-sm text-on-surface-variant font-medium mb-1">Total Sales Amount</p>
                    <h3 class="font-h2 text-h2 text-primary mb-1">Rp <?= number_format($totalSalesData['total_val'], 0, ',', '.') ?></h3>
                    <p class="text-xs text-on-surface-variant"><?= number_format($totalSalesData['total']) ?> sales transactions</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant shadow-sm relative overflow-hidden bento-summary-card">
                    <p class="text-body-sm text-on-surface-variant font-medium mb-1">Total Receiving Value</p>
                    <h3 class="font-h2 text-h2 text-emerald-700 mb-1">Rp <?= number_format($totalReceivingData['total_val'], 0, ',', '.') ?></h3>
                    <p class="text-xs text-on-surface-variant"><?= number_format($totalReceivingData['total']) ?> receipts recorded</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant shadow-sm relative overflow-hidden bento-summary-card">
                    <p class="text-body-sm text-on-surface-variant font-medium mb-1">Stock Movements</p>
                    <h3 class="font-h2 text-h2 text-blue-700 mb-1"><?= number_format($totalMovementData['total']) ?></h3>
                    <p class="text-xs text-on-surface-variant">Movement logs registered</p>
                </div>
                <div class="bg-surface-container-lowest rounded-xl p-stack-lg border border-outline-variant shadow-sm relative overflow-hidden bento-summary-card">
                    <p class="text-body-sm text-on-surface-variant font-medium mb-1">Stock On Hand Qty</p>
                    <h3 class="font-h2 text-h2 text-amber-700 mb-1"><?= number_format($totalSohData['total_qty'], 0, ',', '.') ?></h3>
                    <p class="text-xs text-on-surface-variant">Total active items in stock</p>
                </div>
            </div>

            <!-- Report Filter Card -->
            <div id="reportFilterCard" class="no-print bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm p-stack-lg">
                <form method="get" action="" class="flex flex-col md:flex-row items-end gap-4">
                    <input type="hidden" name="page" value="dashboard" />
                    
                    <div class="flex-1 w-full grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">Report Module</label>
                            <select name="type" class="w-full h-11 border border-[#CBD5E1] rounded-lg px-3 bg-white text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                                <option value="sales" <?= $reportType === 'sales' ? 'selected' : '' ?>>Sales Report</option>
                                <option value="receiving" <?= $reportType === 'receiving' ? 'selected' : '' ?>>Receiving Report</option>
                                <option value="movement" <?= $reportType === 'movement' ? 'selected' : '' ?>>Stock Movement Report</option>
                                <option value="soh" <?= $reportType === 'soh' ? 'selected' : '' ?>>Stock on Hand Report</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">Start Date</label>
                            <input type="date" name="start_date" value="<?= htmlspecialchars($startDate) ?>" class="w-full h-11 border border-[#CBD5E1] rounded-lg px-3 bg-white text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                        <div>
                            <label class="block font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider mb-1">End Date</label>
                            <input type="date" name="end_date" value="<?= htmlspecialchars($endDate) ?>" class="w-full h-11 border border-[#CBD5E1] rounded-lg px-3 bg-white text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none" />
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <select name="per_page" onchange="this.form.submit()" class="h-11 border border-[#CBD5E1] rounded-lg px-3 bg-white text-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none">
                            <?php foreach ([25, 50, 100, 200] as $opt): ?>
                                <option value="<?= $opt ?>" <?= $perPage == $opt ? 'selected' : '' ?>><?= $opt ?> / page</option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="h-11 px-6 bg-primary text-white font-bold rounded-lg hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer">
                            <span class="material-symbols-outlined text-sm">filter_alt</span>
                            Generate Report
                        </button>
                    </div>
                </form>
            </div>

            <!-- Report Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden report-table-card">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50 flex items-center justify-between">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2 capitalize">
                        <span class="material-symbols-outlined text-primary no-print">assessment</span>
                        <?= htmlspecialchars($reportType) ?> Detailed Report
                        <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full no-print">
                            <?= number_format($totalRows) ?> records
                        </span>
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <?php if ($reportType === 'sales'): ?>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">No Invoice</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Number</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Description</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Quantity</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Unit Price</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Extended Price</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Date</th>
                                <?php elseif ($reportType === 'receiving'): ?>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Receipt No</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Date</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">PO Number</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Number</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Description</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Qty Invoiced</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Extended Cost</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Vendor</th>
                                <?php elseif ($reportType === 'movement'): ?>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Period</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Number</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Description</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Qty</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Remark</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Outlet</th>
                                <?php else: ?>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">SOH ID</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Number</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Item Description</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Outlet</th>
                                    <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">Stock Qty</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($reportData)):
                                $rowCount++;
                            ?>
                                <tr>
                                    <?php if ($reportType === 'sales'): ?>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['no_invoice']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_description']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= number_format($row['quantity'], 2) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant">Rp <?= number_format($row['unit_price'], 2, ',', '.') ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant">Rp <?= number_format($row['extended_price'], 2, ',', '.') ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['tanggal']) ?></td>
                                    <?php elseif ($reportType === 'receiving'): ?>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['pop_receipt_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['receipt_date']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['po_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['item_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_description']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['qty_invoiced'], 2) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">Rp <?= number_format($row['extended_cost'], 2, ',', '.') ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['vendor_name']) ?></td>
                                    <?php elseif ($reportType === 'movement'): ?>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['start_date']) ?> - <?= htmlspecialchars($row['end_date']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['item_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_desc']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['qty'], 2) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['remark']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['outlet_name']) ?></td>
                                    <?php else: ?>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['soh_id']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_number']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_desc']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['outlet_name']) ?></td>
                                        <td class="px-stack-lg py-4 text-on-surface-variant"><?= number_format($row['qty'], 2) ?></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="10" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">content_paste_off</span>
                                        No report records found for the selected criteria.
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
                $baseParams = 'page=dashboard&type=' . urlencode($reportType) . '&start_date=' . urlencode($startDate) . '&end_date=' . urlencode($endDate) . '&per_page=' . $perPage;

                $windowSize = 5;
                $half       = (int)floor($windowSize / 2);
                $startWin   = max(1, min($pageNum - $half, $totalPages - $windowSize + 1));
                $endWin     = min($totalPages, $startWin + $windowSize - 1);
                ?>
                <div class="table-footer px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl no-print">
                    <span class="text-body-sm text-on-surface-variant">
                        Showing <span class="font-semibold text-on-surface"><?= number_format($firstRow) ?></span>
                        &ndash;
                        <span class="font-semibold text-on-surface"><?= number_format($lastRow) ?></span>
                        of
                        <span class="font-semibold text-on-surface"><?= number_format($totalRows) ?></span> records
                    </span>

                    <div class="flex items-center gap-1">
                        <!-- Prev -->
                        <?php if ($pageNum > 1): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNum - 1 ?>" class="p-2 rounded hover:bg-white text-on-surface-variant transition-colors">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </a>
                        <?php else: ?>
                            <span class="p-2 rounded text-on-surface-variant opacity-30 cursor-default">
                                <span class="material-symbols-outlined">chevron_left</span>
                            </span>
                        <?php endif; ?>

                        <!-- First page + ellipsis -->
                        <?php if ($startWin > 1): ?>
                            <a href="?<?= $baseParams ?>&p=1" class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors">1</a>
                            <?php if ($startWin > 2): ?>
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">&hellip;</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <!-- Window pages -->
                        <?php for ($pg = $startWin; $pg <= $endWin; $pg++): ?>
                            <?php if ($pg === $pageNum): ?>
                                <span class="w-8 h-8 flex items-center justify-center rounded bg-primary text-white font-bold text-xs"><?= $pg ?></span>
                            <?php else: ?>
                                <a href="?<?= $baseParams ?>&p=<?= $pg ?>" class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors"><?= $pg ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <!-- Ellipsis + last page -->
                        <?php if ($endWin < $totalPages): ?>
                            <?php if ($endWin < $totalPages - 1): ?>
                                <span class="w-8 h-8 flex items-center justify-center text-xs text-on-surface-variant">&hellip;</span>
                            <?php endif; ?>
                            <a href="?<?= $baseParams ?>&p=<?= $totalPages ?>" class="w-8 h-8 flex items-center justify-center rounded text-xs font-bold hover:bg-white text-on-surface-variant transition-colors"><?= $totalPages ?></a>
                        <?php endif; ?>

                        <!-- Next -->
                        <?php if ($pageNum < $totalPages): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNum + 1 ?>" class="p-2 rounded hover:bg-white text-on-surface-variant transition-colors">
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

        </div>
    </section>
</main>
