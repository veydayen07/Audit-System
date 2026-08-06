<?php
include 'connection.php';

// Pagination & Search settings
$perPage     = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNo      = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$search      = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc   = mysqli_real_escape_string($conn, $search);

$whereClause = "";
if (!empty($searchEsc)) {
    $whereClause = "WHERE mi.item_number LIKE '%{$searchEsc}%' OR mi.item_desc LIKE '%{$searchEsc}%' OR o.outlet_name LIKE '%{$searchEsc}%' OR m.note LIKE '%{$searchEsc}%' OR m.remark LIKE '%{$searchEsc}%'";
}

$countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM movement m LEFT JOIN master_item mi ON m.item_id = mi.item_id LEFT JOIN outlet o ON m.outlet_id = o.outlet_id {$whereClause}");
$countRow   = mysqli_fetch_assoc($countRes);
$totalRows  = intval($countRow['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalRows / $perPage));

if ($pageNo > $totalPages) {
    $pageNo = $totalPages;
}
$offset = max(0, ($pageNo - 1) * $perPage);

// Fetch movement records with JOIN & pagination
$getAllMovement = dbQuery($conn, "SELECT 
    m.movement_id,
    m.item_id,
    m.outlet_id,
    m.start_date,
    m.end_date,
    CONCAT(m.start_date, ' - ', m.end_date) AS periode_tanggal,
    mi.item_number,
    mi.item_desc,
    m.qty,
    u.uom_name,
    m.note AS keterangan,
    m.remark,
    mi.current_cost AS unit_cost,
    (mi.current_cost * m.qty) AS extended_cost,
    o.outlet_name
FROM 
    movement m
LEFT JOIN 
    master_item mi ON m.item_id = mi.item_id
LEFT JOIN 
    uom u ON mi.base_uom_id = u.uom_id
LEFT JOIN 
    outlet o ON m.outlet_id = o.outlet_id
{$whereClause}
ORDER BY m.movement_id DESC LIMIT {$perPage} OFFSET {$offset}");

$getAllItem   = dbQuery($conn, "SELECT mi.item_id, mi.item_number, mi.item_desc, u.uom_name AS base_uom_name FROM master_item mi LEFT JOIN uom u ON mi.base_uom_id = u.uom_id ORDER BY mi.item_number");
$getAllOutlet = dbQuery($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");

$allItems   = mysqli_fetch_all($getAllItem,   MYSQLI_ASSOC);
$allOutlets = mysqli_fetch_all($getAllOutlet, MYSQLI_ASSOC);

// Add Movement
if (isset($_POST['addMovement'])) {
    $item_id    = getInput($conn, 'input_item_id');
    $outlet_id  = getInput($conn, 'input_outlet');
    $start_date = getInput($conn, 'input_start_date');
    $end_date   = getInput($conn, 'input_end_date');
    $qty        = getInput($conn, 'input_qty');
    $note       = getInput($conn, 'input_note');
    $remark     = getInput($conn, 'input_remark');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO movement (item_id, outlet_id, start_date, end_date, qty, note, remark) VALUES ('$item_id', '$outlet_id', '$start_date', '$end_date', '$qty', '$note', '$remark')",
        'movement'
    );
}

// Delete Movement
if (isset($_POST['deleteMovement'])) {
    $movement_id = getInput($conn, 'delete_movement_id');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM movement WHERE movement_id='$movement_id'",
        'movement'
    );
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Movement</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Kelola data pergerakan item (Waste & Pemakaian) beserta periode dan biaya terkait.
                </p>
            </div>

            <!-- Success / Error Notification -->
            <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                Data movement berhasil disimpan.
            </div>
            <?php endif; ?>

            <!-- New Movement Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Movement
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" id="addMovementForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 px-4">

                            <!-- Item Number -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_number">
                                    Item Number
                                </label>
                                <select
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                    id="input_item_number" name="input_item_number" required>
                                    <option value="" disabled selected hidden>Select Item Number</option>
                                    <?php foreach ($allItems as $itemRow): ?>
                                    <option value="<?= htmlspecialchars($itemRow['item_id']) ?>"
                                        data-desc="<?= htmlspecialchars($itemRow['item_desc']) ?>"
                                        data-uom="<?= htmlspecialchars($itemRow['base_uom_name']) ?>"
                                        class="text-slate-700">
                                        <?= htmlspecialchars($itemRow['item_number']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <!-- Hidden field to submit item_id -->
                                <input type="hidden" name="input_item_id" id="input_item_id" value="">
                            </div>

                            <!-- Item Description (auto-fill, disabled) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_description">
                                    Item Description
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                    id="input_item_description"
                                    placeholder="Auto-fill berdasarkan Item Number" type="text"
                                    disabled value="">
                            </div>

                            <!-- UoM (auto-fill, disabled) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_uom">
                                    UoM
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                    id="input_uom" name="input_uom"
                                    placeholder="Auto-fill UoM" type="text"
                                    disabled readonly value="" />
                            </div>

                            <!-- Start Date -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_start_date">
                                    Start Date
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                                    id="input_start_date" type="date"
                                    name="input_start_date" required />
                            </div>

                            <!-- End Date -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_end_date">
                                    End Date
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none"
                                    id="input_end_date" type="date"
                                    name="input_end_date" required />
                            </div>

                            <!-- Outlet -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_outlet">
                                    Outlet
                                </label>
                                <select
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                    id="input_outlet" name="input_outlet" required>
                                    <option value="" disabled selected hidden>Select Outlet</option>
                                    <?php foreach ($allOutlets as $outletRow): ?>
                                    <option value="<?= htmlspecialchars($outletRow['outlet_id']) ?>"
                                        class="text-slate-700"><?= htmlspecialchars($outletRow['outlet_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Qty (auto-fill dari data_usage) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_qty">
                                    Qty
                                    <span id="qty_loading" class="hidden text-primary text-xs ml-1 animate-pulse">(memuat...)</span>
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                        id="input_qty" placeholder="Auto-fill dari Data Usage" type="number" step="0.01"
                                        name="input_qty" readonly />
                                    <button type="button" id="btn_fetch_qty"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 text-primary hover:text-primary/70 transition"
                                        title="Ambil total qty dari Data Usage">
                                        <span class="material-symbols-outlined text-xl">refresh</span>
                                    </button>
                                </div>
                                <p class="text-[11px] text-on-surface-variant px-2">Auto-fill dari total qty Data Usage sesuai periode, item & outlet.</p>
                            </div>

                            <!-- Note / Keterangan -->
                            <div class="flex flex-col gap-1 lg:col-span-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_note">
                                    Note / Keterangan
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                    id="input_note" placeholder="Keterangan tambahan" type="text"
                                    name="input_note" />
                            </div>

                            <!-- Remark (dropdown WASTE / PEMAKAIAN) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_remark">
                                    Remark
                                </label>
                                <select
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                    id="input_remark" name="input_remark" required>
                                    <option value="" disabled selected hidden>Pilih Remark</option>
                                    <option value="Waste" class="text-slate-700">WASTE</option>
                                    <option value="Pemakaian" class="text-slate-700">PEMAKAIAN</option>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-span-3 flex justify-end mt-2">
                                <button
                                    class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                    type="submit" name="addMovement">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                    Add Movement
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Movement Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">swap_horiz</span>
                        Existing Movement Records
                        <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                            <?= number_format($totalRows) ?> records
                        </span>
                    </h3>
                    <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                        <input type="hidden" name="page" value="movement">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search item, outlet, note..."
                                class="h-9 pl-8 pr-3 w-56 border border-[#CBD5E1] rounded-lg text-sm focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none placeholder:text-slate-400">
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
                        <button type="submit" class="h-9 px-4 bg-primary text-white text-sm font-bold rounded-lg hover:bg-[#001f70] transition-colors cursor-pointer">Filter</button>
                        <?php if (!empty($search)): ?>
                            <a href="?page=movement&per_page=<?= $perPage ?>"
                                class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="overflow-x-auto w-full">
                    <table id="movementTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Periode</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Description</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Qty</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">UoM</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Keterangan</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Remark</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Unit Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Extended Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Outlet</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($getAllMovement)):
                                $rowCount++;
                            ?>
                            <tr data-id="<?= htmlspecialchars($row['movement_id']) ?>"
                                data-item-number="<?= htmlspecialchars($row['item_number']) ?>"
                                class="hover:bg-surface-container-lowest">
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['periode_tanggal']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['item_number']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_desc']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['qty'], 2) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['uom_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['keterangan']) ?></td>
                                <td class="px-stack-lg py-4 whitespace-nowrap">
                                    <?php if ($row['remark'] === 'Waste'): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        <span class="material-symbols-outlined text-sm" style="font-size:14px">delete_sweep</span>
                                        WASTE
                                    </span>
                                    <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                                        <span class="material-symbols-outlined text-sm" style="font-size:14px">inventory_2</span>
                                        PEMAKAIAN
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">Rp <?= number_format($row['unit_cost'], 2, ',', '.') ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">Rp <?= number_format($row['extended_cost'], 2, ',', '.') ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['outlet_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant text-right">
                                    <button type="button"
                                        class="delete-btn text-error hover:text-error/80 cursor-pointer">
                                        <span class="material-symbols-outlined !text-3xl">delete</span>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="11" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">search_off</span>
                                        No movement records found<?= !empty($search) ? ' for &ldquo;' . htmlspecialchars($search) . '&rdquo;' : '' ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination/Footer -->
                <?php
                $firstRow = $totalRows > 0 ? $offset + 1 : 0;
                $lastRow  = min($offset + $perPage, $totalRows);
                $baseParams = 'page=movement';
                if (!empty($search)) $baseParams .= '&search=' . urlencode($search);
                $baseParams .= '&per_page=' . $perPage;

                $windowSize = 5;
                $half       = (int)floor($windowSize / 2);
                $startWin   = max(1, min($pageNo - $half, $totalPages - $windowSize + 1));
                $endWin     = min($totalPages, $startWin + $windowSize - 1);
                ?>
                <div class="table-footer px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <span class="text-body-sm text-on-surface-variant">
                        Showing <span class="font-semibold text-on-surface"><?= number_format($firstRow) ?></span>
                        &ndash;
                        <span class="font-semibold text-on-surface"><?= number_format($lastRow) ?></span>
                        of
                        <span class="font-semibold text-on-surface"><?= number_format($totalRows) ?></span> records
                        <?php if (!empty($search)): ?>
                            <span class="text-primary">(filtered)</span>
                        <?php endif; ?>
                    </span>

                    <div class="flex items-center gap-1">
                        <!-- Prev -->
                        <?php if ($pageNo > 1): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNo - 1 ?>"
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
                            <?php if ($pg === $pageNo): ?>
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
                        <?php if ($pageNo < $totalPages): ?>
                            <a href="?<?= $baseParams ?>&p=<?= $pageNo + 1 ?>"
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

            <!-- Informational Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="p-stack-lg rounded-xl bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary mb-2">info</span>
                    <h4 class="font-bold text-primary mb-1">Periode</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Setiap record movement mencakup periode start date hingga end date untuk pelaporan akurat.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">delete_sweep</span>
                    <h4 class="font-bold text-secondary mb-1">Waste vs Pemakaian</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Waste mencatat barang yang terbuang/rusak, Pemakaian mencatat penggunaan operasional harian.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">calculate</span>
                    <h4 class="font-bold text-primary mb-1">Extended Cost</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Extended Cost dihitung otomatis dari Current Cost × Qty untuk analisis biaya movement.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Delete Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">Delete Movement?</h3>
            <p class="text-on-surface-variant text-body-sm">Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteMovementName">#</span>? This action cannot be undone.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_movement_id" id="delete_movement_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">Cancel</button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteMovement">Delete</button>
        </form>
    </div>
</div>

<script>
const deleteModal       = document.getElementById("deleteModal");
const deleteMovementName = document.getElementById("deleteMovementName");
const deleteMovementId  = document.getElementById("delete_movement_id");
const movementTbody     = document.querySelector("#movementTable tbody");

// Form add elements
const itemNumberSelect   = document.getElementById("input_item_number");
const itemIdHidden       = document.getElementById("input_item_id");
const itemDescInput      = document.getElementById("input_item_description");
const itemUomInput       = document.getElementById("input_uom");
const startDateInput     = document.getElementById("input_start_date");
const endDateInput       = document.getElementById("input_end_date");
const outletSelect       = document.getElementById("input_outlet");
const qtyInput           = document.getElementById("input_qty");
const qtyLoading         = document.getElementById("qty_loading");
const btnFetchQty        = document.getElementById("btn_fetch_qty");

// Autofill item desc & UoM ketika item number berubah
itemNumberSelect.addEventListener("change", () => {
    const selectedOption = itemNumberSelect.options[itemNumberSelect.selectedIndex];
    itemIdHidden.value    = selectedOption.value;
    itemDescInput.value   = selectedOption.dataset.desc || "";
    itemUomInput.value    = selectedOption.dataset.uom  || "";
    fetchQtyFromUsage();
});

// Fetch qty total dari data_usage via AJAX
function fetchQtyFromUsage() {
    const itemId    = itemIdHidden.value;
    const outletId  = outletSelect.value;
    const startDate = startDateInput.value;
    const endDate   = endDateInput.value;

    if (!itemId || !outletId || !startDate || !endDate) {
        return;
    }

    qtyLoading.classList.remove("hidden");
    qtyInput.classList.add("animate-pulse");

    fetch(`./ajax/get_movement_qty.php?item_id=${encodeURIComponent(itemId)}&outlet_id=${encodeURIComponent(outletId)}&start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}`)
        .then(res => res.json())
        .then(data => {
            qtyInput.value = data.total_qty ?? 0;
            qtyLoading.classList.add("hidden");
            qtyInput.classList.remove("animate-pulse");
        })
        .catch(() => {
            qtyLoading.classList.add("hidden");
            qtyInput.classList.remove("animate-pulse");
        });
}

// Trigger fetch saat outlet/tanggal berubah
outletSelect.addEventListener("change",    fetchQtyFromUsage);
startDateInput.addEventListener("change",  fetchQtyFromUsage);
endDateInput.addEventListener("change",    fetchQtyFromUsage);

// Manual refresh button
btnFetchQty.addEventListener("click", fetchQtyFromUsage);

// Table row actions (delete)
movementTbody.addEventListener("click", function(e) {
    const deleteBtn = e.target.closest(".delete-btn");
    if (!deleteBtn) return;

    const row         = e.target.closest("tr");
    const movementId  = row.dataset.id;
    const itemNumber  = row.dataset.itemNumber;

    deleteMovementId.value          = movementId;
    deleteMovementName.textContent  = `#${movementId} - ${itemNumber}`;
    openModal(deleteModal);
});

setupCloseModalButtons([deleteModal]);
setupEscapeKey([deleteModal]);
</script>