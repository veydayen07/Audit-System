<?php
include 'connection.php';

// Pagination & Search settings
$perPage   = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNo    = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = mysqli_real_escape_string($conn, $search);

$whereClause = "";
if (!empty($searchEsc)) {
    $whereClause = "WHERE r.item_resep_code LIKE '%{$searchEsc}%'
        OR r.resep_desc LIKE '%{$searchEsc}%'
        OR mi.item_number LIKE '%{$searchEsc}%'
        OR mi.item_desc LIKE '%{$searchEsc}%'
        OR u.uom_name LIKE '%{$searchEsc}%'";
}

$countRes  = dbQuery($conn, "
    SELECT COUNT(*) as total
    FROM resep r
    LEFT JOIN master_item mi ON r.item_id = mi.item_id
    LEFT JOIN uom u ON r.uom_id = u.uom_id
    {$whereClause}
");
$countRow  = mysqli_fetch_assoc($countRes);
$totalRows = intval($countRow['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalRows / $perPage));

if ($pageNo > $totalPages) {
    $pageNo = $totalPages;
}
$offset = max(0, ($pageNo - 1) * $perPage);

// Fetch recipe records using the specified query + pagination
$getAllResep = dbQuery($conn, "
    SELECT
        r.resep_id,
        r.item_resep_code,
        r.resep_desc,
        mi.item_number,
        mi.item_desc,
        r.final_weight,
        r.initial_weight,
        r.waste,
        u.uom_name,
        COALESCE(s.total_qty, 0) AS qty_sold,
        (COALESCE(s.total_qty, 0) * r.initial_weight) AS ext_qty
    FROM
        resep r
    LEFT JOIN
        master_item mi ON r.item_id = mi.item_id
    LEFT JOIN
        uom u ON r.uom_id = u.uom_id
    LEFT JOIN (
        SELECT
            item_number,
            SUM(quantity) AS total_qty
        FROM
            sales
        GROUP BY
            item_number
    ) s ON r.item_resep_code = s.item_number
    {$whereClause}
    ORDER BY r.resep_id DESC
    LIMIT {$perPage} OFFSET {$offset}
");

// Get unique item_numbers from sales for item_resep_code dropdown
$getSalesItems = dbQuery($conn, "SELECT DISTINCT item_number, item_description FROM sales ORDER BY item_number");
$allSalesItems = mysqli_fetch_all($getSalesItems, MYSQLI_ASSOC);

// Get all master items for item_id dropdown (like soh.php)
$getAllItem = dbQuery($conn, "SELECT item_id, item_number, item_desc FROM master_item ORDER BY item_number");
$allItems  = mysqli_fetch_all($getAllItem, MYSQLI_ASSOC);

// Get all UOM for dropdown
$getAllUom = dbQuery($conn, "SELECT uom_id, uom_name FROM uom ORDER BY uom_name");
$allUoms   = mysqli_fetch_all($getAllUom, MYSQLI_ASSOC);

// Add Recipe
if (isset($_POST['addResep'])) {
    $item_resep_code = getInput($conn, 'input_item_resep_code');
    $resep_desc      = getInput($conn, 'input_resep_desc');
    $item_id         = getInput($conn, 'input_item_id');
    $initial_weight  = getInput($conn, 'input_initial_weight');
    $final_weight    = getInput($conn, 'input_final_weight');
    $waste           = getInput($conn, 'input_waste');
    $uom_id          = getInput($conn, 'input_uom_id');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO resep (item_resep_code, resep_desc, item_id, initial_weight, final_weight, waste, uom_id)
         VALUES ('$item_resep_code', '$resep_desc', '$item_id', '$initial_weight', '$final_weight', '$waste', '$uom_id')",
        'recipe'
    );
}

// Edit Recipe
if (isset($_POST['editResep'])) {
    $resep_id        = getInput($conn, 'edit_resep_id');
    $item_resep_code = getInput($conn, 'edit_item_resep_code');
    $resep_desc      = getInput($conn, 'edit_resep_desc');
    $item_id         = getInput($conn, 'edit_item_id');
    $initial_weight  = getInput($conn, 'edit_initial_weight');
    $final_weight    = getInput($conn, 'edit_final_weight');
    $waste           = getInput($conn, 'edit_waste');
    $uom_id          = getInput($conn, 'edit_uom_id');

    dbExecuteAndRedirect(
        $conn,
        "UPDATE resep SET
            item_resep_code='$item_resep_code',
            resep_desc='$resep_desc',
            item_id='$item_id',
            initial_weight='$initial_weight',
            final_weight='$final_weight',
            waste='$waste',
            uom_id='$uom_id'
         WHERE resep_id='$resep_id'",
        'recipe'
    );
}

// Delete Recipe
if (isset($_POST['deleteResep'])) {
    $resep_id = getInput($conn, 'delete_resep_id');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM resep WHERE resep_id='$resep_id'",
        'recipe'
    );
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">

            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Recipe</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Kelola data resep item, berat awal, berat akhir, dan persentase waste untuk analisis bahan baku.
                </p>
            </div>

            <!-- Success / Error Notification -->
            <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm font-medium">
                <span class="material-symbols-outlined text-green-600">check_circle</span>
                Data recipe berhasil disimpan.
            </div>
            <?php endif; ?>

            <!-- New Recipe Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Recipe
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" id="addResepForm">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5 px-4">

                            <!-- 1. Item Resep Code (unique dropdown dari sales.item_number) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_resep_code">
                                    Item Resep Code
                                </label>
                                <select
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                    id="input_item_resep_code" name="input_item_resep_code" required>
                                    <option value="" disabled selected hidden>Select Item Resep Code</option>
                                    <?php foreach ($allSalesItems as $salesItem): ?>
                                    <option value="<?= htmlspecialchars($salesItem['item_number']) ?>"
                                        data-desc="<?= htmlspecialchars($salesItem['item_description']) ?>"
                                        class="text-slate-700">
                                        <?= htmlspecialchars($salesItem['item_number']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 2. Item Description (autofill dari item_resep_code) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_resep_desc">
                                    Item Description
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                    id="input_resep_desc" name="input_resep_desc"
                                    placeholder="Auto-fill berdasarkan Item Resep Code" type="text"
                                    readonly value="">
                            </div>

                            <!-- 3. Item ID: dropdown item_number + autofill item_desc (seperti soh.php) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">
                                    Item (Master Item)
                                </label>
                                <div class="flex gap-2">
                                    <select
                                        class="flex-1 h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_number_select" required>
                                        <option value="" disabled selected hidden>Item Number</option>
                                        <?php foreach ($allItems as $itemRow): ?>
                                        <option value="<?= htmlspecialchars($itemRow['item_id']) ?>"
                                            data-desc="<?= htmlspecialchars($itemRow['item_desc']) ?>"
                                            class="text-slate-700">
                                            <?= htmlspecialchars($itemRow['item_number']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" name="input_item_id" id="input_item_id" value="">
                                    <input
                                        class="flex-1 h-11 border border-[#CBD5E1] rounded-lg px-stack-md placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed text-sm"
                                        id="input_master_item_desc"
                                        placeholder="Item Description" type="text"
                                        readonly value="">
                                </div>
                            </div>

                            <!-- 4. Initial Weight -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_initial_weight">
                                    Initial Weight
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                    id="input_initial_weight" placeholder="0.00" type="number" step="0.0001" min="0"
                                    name="input_initial_weight" required />
                            </div>

                            <!-- 5. Final Weight -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_final_weight">
                                    Final Weight
                                </label>
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                    id="input_final_weight" placeholder="0.00" type="number" step="0.0001" min="0"
                                    name="input_final_weight" required />
                            </div>

                            <!-- 6. Waste (autofill: (initial - final) / 100) -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_waste">
                                    Waste (%)
                                </label>
                                <div class="relative">
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md pr-10 placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                        id="input_waste" name="input_waste"
                                        placeholder="Auto-fill" type="number" step="0.01"
                                        readonly value="">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm font-semibold">%</span>
                                </div>
                                <p class="text-[11px] text-on-surface-variant px-2">Auto-fill: (Initial - Final) / 100</p>
                            </div>

                            <!-- 7. UOM -->
                            <div class="flex flex-col gap-1">
                                <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_uom_id">
                                    UOM
                                </label>
                                <select
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                    id="input_uom_id" name="input_uom_id" required>
                                    <option value="" disabled selected hidden>Select UOM</option>
                                    <?php foreach ($allUoms as $uomRow): ?>
                                    <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>"
                                        class="text-slate-700">
                                        <?= htmlspecialchars($uomRow['uom_name']) ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <div class="col-span-1 md:col-span-2 lg:col-span-3 flex justify-end mt-2">
                                <button
                                    class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                    type="submit" name="addResep">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                    Add Recipe
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Recipe Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">menu_book</span>
                        Recipe Records
                        <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                            <?= number_format($totalRows) ?> records
                        </span>
                    </h3>
                    <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                        <input type="hidden" name="page" value="recipe">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search resep, item..."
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
                            <a href="?page=recipe&per_page=<?= $perPage ?>"
                                class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="overflow-x-auto w-full">
                    <table id="resepTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Resep Code</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Resep Desc</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Item Description</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Initial Weight</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Final Weight</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Waste (%)</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">UOM</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Qty Sold</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">Ext Qty</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right whitespace-nowrap">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($getAllResep)):
                                $rowCount++;
                            ?>
                            <tr data-id="<?= htmlspecialchars($row['resep_id']) ?>"
                                data-item-resep-code="<?= htmlspecialchars($row['item_resep_code']) ?>"
                                data-resep-desc="<?= htmlspecialchars($row['resep_desc']) ?>"
                                data-item-number="<?= htmlspecialchars($row['item_number']) ?>"
                                data-item-desc="<?= htmlspecialchars($row['item_desc']) ?>"
                                data-initial-weight="<?= htmlspecialchars($row['initial_weight']) ?>"
                                data-final-weight="<?= htmlspecialchars($row['final_weight']) ?>"
                                data-waste="<?= htmlspecialchars($row['waste']) ?>"
                                data-uom-name="<?= htmlspecialchars($row['uom_name']) ?>"
                                class="hover:bg-surface-container-lowest">
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap font-medium"><?= htmlspecialchars($row['item_resep_code']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['resep_desc']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['item_number']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant"><?= htmlspecialchars($row['item_desc']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['initial_weight'], 4) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['final_weight'], 4) ?></td>
                                <td class="px-stack-lg py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold
                                        <?= floatval($row['waste']) > 10
                                            ? 'bg-red-100 text-red-700'
                                            : (floatval($row['waste']) > 5 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') ?>">
                                        <?= number_format($row['waste'], 2) ?>%
                                    </span>
                                </td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= htmlspecialchars($row['uom_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['qty_sold'], 0) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap"><?= number_format($row['ext_qty'], 4) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" class="edit-btn text-primary hover:text-primary/80 cursor-pointer">
                                            <span class="material-symbols-outlined !text-3xl">edit</span>
                                        </button>
                                        <button type="button" class="delete-btn text-error hover:text-error/80 cursor-pointer">
                                            <span class="material-symbols-outlined !text-3xl">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="11" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">search_off</span>
                                        No recipe records found<?= !empty($search) ? ' for &ldquo;' . htmlspecialchars($search) . '&rdquo;' : '' ?>.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination/Footer -->
                <?php
                $firstRow   = $totalRows > 0 ? $offset + 1 : 0;
                $lastRow    = min($offset + $perPage, $totalRows);
                $baseParams = 'page=recipe';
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
                    <span class="material-symbols-outlined text-primary mb-2">restaurant</span>
                    <h4 class="font-bold text-primary mb-1">Resep & Bahan Baku</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Setiap resep menghubungkan item menu dengan bahan baku yang digunakan untuk produksi.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">scale</span>
                    <h4 class="font-bold text-secondary mb-1">Initial vs Final Weight</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Initial weight adalah berat bahan sebelum proses, final weight adalah berat setelah proses produksi.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">calculate</span>
                    <h4 class="font-bold text-primary mb-1">Waste & Ext Qty</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Waste dihitung otomatis (Initial - Final) / 100. Ext Qty = Qty Sold x Initial Weight.
                    </p>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- Edit Modal -->
<div id="editResepModal"
    class="fixed inset-0 z-100 hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div class="w-full max-w-3xl overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Recipe
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer" type="button">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="post" class="space-y-6 p-6">
            <input type="hidden" name="edit_resep_id" id="edit_resep_id" />
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">

                <!-- Edit: Item Resep Code -->
                <div class="flex flex-col gap-1">
                    <label for="edit_item_resep_code"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item Resep Code</label>
                    <select id="edit_item_resep_code" name="edit_item_resep_code" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 cursor-pointer">
                        <option value="" disabled hidden>Select Item Resep Code</option>
                        <?php foreach ($allSalesItems as $salesItem): ?>
                        <option value="<?= htmlspecialchars($salesItem['item_number']) ?>"
                            data-desc="<?= htmlspecialchars($salesItem['item_description']) ?>">
                            <?= htmlspecialchars($salesItem['item_number']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Edit: Resep Desc (autofill) -->
                <div class="flex flex-col gap-1">
                    <label for="edit_resep_desc"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item Description</label>
                    <input id="edit_resep_desc" name="edit_resep_desc" type="text" readonly
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed" />
                </div>

                <!-- Edit: Item (master item dropdown + description) -->
                <div class="flex flex-col gap-1">
                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item (Master Item)</label>
                    <div class="flex gap-2">
                        <select id="edit_item_number_select"
                            class="flex-1 h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 cursor-pointer">
                            <option value="" disabled hidden>Item Number</option>
                            <?php foreach ($allItems as $itemRow): ?>
                            <option value="<?= htmlspecialchars($itemRow['item_id']) ?>"
                                data-desc="<?= htmlspecialchars($itemRow['item_desc']) ?>">
                                <?= htmlspecialchars($itemRow['item_number']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="edit_item_id" id="edit_item_id" value="">
                        <input id="edit_master_item_desc" type="text" readonly
                            class="flex-1 h-11 border border-[#CBD5E1] rounded-lg px-stack-md outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed text-sm"
                            placeholder="Item Description" />
                    </div>
                </div>

                <!-- Edit: Initial Weight -->
                <div class="flex flex-col gap-1">
                    <label for="edit_initial_weight"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Initial Weight</label>
                    <input id="edit_initial_weight" name="edit_initial_weight" type="number" step="0.0001" min="0" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none" />
                </div>

                <!-- Edit: Final Weight -->
                <div class="flex flex-col gap-1">
                    <label for="edit_final_weight"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Final Weight</label>
                    <input id="edit_final_weight" name="edit_final_weight" type="number" step="0.0001" min="0" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all outline-none" />
                </div>

                <!-- Edit: Waste (autofill) -->
                <div class="flex flex-col gap-1">
                    <label for="edit_waste"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Waste (%)</label>
                    <div class="relative">
                        <input id="edit_waste" name="edit_waste" type="number" step="0.01" readonly
                            class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md pr-10 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed" />
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-sm font-semibold">%</span>
                    </div>
                </div>

                <!-- Edit: UOM -->
                <div class="flex flex-col gap-1">
                    <label for="edit_uom_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">UOM</label>
                    <select id="edit_uom_id" name="edit_uom_id" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 cursor-pointer">
                        <option value="" disabled hidden>Select UOM</option>
                        <?php foreach ($allUoms as $uomRow): ?>
                        <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>">
                            <?= htmlspecialchars($uomRow['uom_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button name="editResep" type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteResepModal">
    <div class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">Delete Recipe?</h3>
            <p class="text-on-surface-variant text-body-sm">Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteResepName">#</span>? This action cannot be undone.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_resep_id" id="delete_resep_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">Cancel</button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteResep">Delete</button>
        </form>
    </div>
</div>

<script>
const editResepModal     = document.getElementById("editResepModal");
const deleteResepModal   = document.getElementById("deleteResepModal");
const deleteResepName    = document.getElementById("deleteResepName");
const deleteResepIdInput = document.getElementById("delete_resep_id");
const resepTableBody     = document.querySelector("#resepTable tbody");

// ---- Add Form Elements ----
const addResepCodeSelect  = document.getElementById("input_item_resep_code");
const addResepDescInput   = document.getElementById("input_resep_desc");
const addItemNumberSelect = document.getElementById("input_item_number_select");
const addItemIdHidden     = document.getElementById("input_item_id");
const addMasterItemDesc   = document.getElementById("input_master_item_desc");
const addInitialWeight    = document.getElementById("input_initial_weight");
const addFinalWeight      = document.getElementById("input_final_weight");
const addWasteInput       = document.getElementById("input_waste");

// ---- Edit Form Elements ----
const editResepIdInput       = document.getElementById("edit_resep_id");
const editResepCodeSelect    = document.getElementById("edit_item_resep_code");
const editResepDescInput     = document.getElementById("edit_resep_desc");
const editItemNumberSelect   = document.getElementById("edit_item_number_select");
const editItemIdHidden       = document.getElementById("edit_item_id");
const editMasterItemDesc     = document.getElementById("edit_master_item_desc");
const editInitialWeightInput = document.getElementById("edit_initial_weight");
const editFinalWeightInput   = document.getElementById("edit_final_weight");
const editWasteInput         = document.getElementById("edit_waste");
const editUomSelect          = document.getElementById("edit_uom_id");

// ---- Waste calculation helper: (initial - final) / 100 ----
function calcWaste(initial, final) {
    const i = parseFloat(initial);
    const f = parseFloat(final);
    if (isNaN(i) || isNaN(f)) return "";
    return ((i - f) / 100).toFixed(2);
}

// ---- Add Form: Autofill resep_desc from item_resep_code ----
addResepCodeSelect.addEventListener("change", () => {
    const opt = addResepCodeSelect.options[addResepCodeSelect.selectedIndex];
    addResepDescInput.value = opt.dataset.desc || "";
});

// ---- Add Form: Autofill master item description ----
addItemNumberSelect.addEventListener("change", () => {
    const opt = addItemNumberSelect.options[addItemNumberSelect.selectedIndex];
    addItemIdHidden.value   = opt.value;
    addMasterItemDesc.value = opt.dataset.desc || "";
});

// ---- Add Form: Waste autofill ----
addInitialWeight.addEventListener("input", () => {
    addWasteInput.value = calcWaste(addInitialWeight.value, addFinalWeight.value);
});
addFinalWeight.addEventListener("input", () => {
    addWasteInput.value = calcWaste(addInitialWeight.value, addFinalWeight.value);
});

// ---- Edit Form: Autofill resep_desc from item_resep_code ----
editResepCodeSelect.addEventListener("change", () => {
    const opt = editResepCodeSelect.options[editResepCodeSelect.selectedIndex];
    editResepDescInput.value = opt.dataset.desc || "";
});

// ---- Edit Form: Autofill master item description ----
editItemNumberSelect.addEventListener("change", () => {
    const opt = editItemNumberSelect.options[editItemNumberSelect.selectedIndex];
    editItemIdHidden.value   = opt.value;
    editMasterItemDesc.value = opt.dataset.desc || "";
});

// ---- Edit Form: Waste autofill ----
editInitialWeightInput.addEventListener("input", () => {
    editWasteInput.value = calcWaste(editInitialWeightInput.value, editFinalWeightInput.value);
});
editFinalWeightInput.addEventListener("input", () => {
    editWasteInput.value = calcWaste(editInitialWeightInput.value, editFinalWeightInput.value);
});

// ---- Master items JSON for lookup in edit modal ----
const masterItems = <?php echo json_encode($allItems, JSON_HEX_TAG); ?>;

// ---- Table row actions (edit + delete) ----
resepTableBody.addEventListener("click", function(e) {
    const editBtn   = e.target.closest(".edit-btn");
    const deleteBtn = e.target.closest(".delete-btn");
    if (!editBtn && !deleteBtn) return;

    const row           = e.target.closest("tr");
    const resepId       = row.dataset.id;
    const resepCode     = row.dataset.itemResepCode;
    const resepDesc     = row.dataset.resepDesc;
    const itemNumber    = row.dataset.itemNumber;
    const itemDesc      = row.dataset.itemDesc;
    const initialWeight = row.dataset.initialWeight;
    const finalWeight   = row.dataset.finalWeight;
    const waste         = row.dataset.waste;
    const uomName       = row.dataset.uomName;

    if (editBtn) {
        editResepIdInput.value = resepId;

        // Set item_resep_code dropdown
        for (let i = 0; i < editResepCodeSelect.options.length; i++) {
            if (editResepCodeSelect.options[i].value === resepCode) {
                editResepCodeSelect.selectedIndex = i;
                editResepDescInput.value = editResepCodeSelect.options[i].dataset.desc || resepDesc;
                break;
            }
        }

        // Set master item dropdown by item_number
        const matchedItem = masterItems.find(mi => mi.item_number === itemNumber);
        if (matchedItem) {
            editItemNumberSelect.value = matchedItem.item_id;
            editItemIdHidden.value     = matchedItem.item_id;
            editMasterItemDesc.value   = matchedItem.item_desc;
        } else {
            editMasterItemDesc.value = itemDesc;
        }

        editInitialWeightInput.value = initialWeight;
        editFinalWeightInput.value   = finalWeight;
        editWasteInput.value         = waste;

        // Set UOM dropdown by uom_name
        for (let i = 0; i < editUomSelect.options.length; i++) {
            if (editUomSelect.options[i].text.trim() === uomName.trim()) {
                editUomSelect.selectedIndex = i;
                break;
            }
        }

        openModal(editResepModal);
    }

    if (deleteBtn) {
        deleteResepIdInput.value    = resepId;
        deleteResepName.textContent = `#${resepId} - ${resepCode}`;
        openModal(deleteResepModal);
    }
});

setupCloseModalButtons([editResepModal, deleteResepModal]);
setupEscapeKey([editResepModal, deleteResepModal]);
</script>
