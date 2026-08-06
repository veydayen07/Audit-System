<?php
include 'connection.php';

// Pagination & Search settings
$perPage     = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNo      = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$search      = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc   = mysqli_real_escape_string($conn, $search);

$whereClause = "";
if (!empty($searchEsc)) {
    $whereClause = "WHERE mi.item_number LIKE '%{$searchEsc}%' OR mi.item_desc LIKE '%{$searchEsc}%' OR o.outlet_name LIKE '%{$searchEsc}%' OR u.uom_name LIKE '%{$searchEsc}%' OR du.du_id LIKE '%{$searchEsc}%'";
}

$countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM data_usage AS du LEFT JOIN master_item AS mi ON du.item_id = mi.item_id LEFT JOIN uom AS u ON mi.base_uom_id = u.uom_id LEFT JOIN outlet AS o ON du.outlet_id = o.outlet_id {$whereClause}");
$countRow   = mysqli_fetch_assoc($countRes);
$totalRows  = intval($countRow['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalRows / $perPage));

if ($pageNo > $totalPages) {
    $pageNo = $totalPages;
}
$offset = max(0, ($pageNo - 1) * $perPage);

// Fetch data_usage with related metadata
$getAllDataUsage = dbQuery($conn, "SELECT
    du.du_id,
    du.item_id   AS item_id,
    du.outlet_id AS outlet_id,
    mi.item_number,
    mi.item_desc,
    u.uom_name,
    du.qty,
    o.outlet_name,
    du.usage_date
FROM data_usage AS du
LEFT JOIN master_item AS mi
    ON du.item_id = mi.item_id
LEFT JOIN uom AS u
    ON mi.base_uom_id = u.uom_id
LEFT JOIN outlet AS o
    ON du.outlet_id = o.outlet_id
{$whereClause}
ORDER BY du.du_id DESC
LIMIT {$perPage} OFFSET {$offset}");

$getAllItem   = dbQuery($conn, "SELECT mi.item_id, mi.item_number, mi.item_desc, u.uom_name AS base_uom_name FROM master_item mi LEFT JOIN uom u ON mi.base_uom_id = u.uom_id ORDER BY mi.item_number");
$getAllOutlet = dbQuery($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");

$allItems   = mysqli_fetch_all($getAllItem, MYSQLI_ASSOC);
$allOutlets = mysqli_fetch_all($getAllOutlet, MYSQLI_ASSOC);

// Add Data Usage
if (isset($_POST['addDataUsage'])) {
    $item_id    = getInput($conn, 'input_item_number');
    $outlet_id  = getInput($conn, 'input_outlet');
    $qty        = getInput($conn, 'input_qty_usage');
    $usage_date = getInput($conn, 'input_usage_date');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO data_usage (item_id, outlet_id, qty, usage_date) VALUES ('$item_id', '$outlet_id', '$qty', '$usage_date')",
        'dataUsage'
    );
}

// Edit Data Usage
if (isset($_POST['editDataUsage'])) {
    $du_id      = getInput($conn, 'edit_du_id');
    $item_id    = getInput($conn, 'edit_item_id');
    $outlet_id  = getInput($conn, 'edit_outlet_id');
    $qty        = getInput($conn, 'edit_qty_usage');
    $usage_date = getInput($conn, 'edit_usage_date');

    dbExecuteAndRedirect(
        $conn,
        "UPDATE data_usage SET item_id='$item_id', outlet_id='$outlet_id', qty='$qty', usage_date='$usage_date' WHERE du_id='$du_id'",
        'dataUsage'
    );
}

// Delete Data Usage
if (isset($_POST['deleteDataUsage'])) {
    $du_id = getInput($conn, 'delete_du_id');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM data_usage WHERE du_id='$du_id'",
        'dataUsage'
    );
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Data Usage</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage data usage records and their associated details.
                </p>
            </div>

            <!-- New Data Usage Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Data Usage
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col md:flex-row items-end gap-stack-lg ">
                        <div class="flex-1 w-full space-y-unit px-4">

                            <div class="grid grid-cols-2 gap-x-6 gap-y-5">

                                <!-- Item Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_number">
                                        Item Number
                                    </label>
                                    <select
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_number" name="input_item_number" required>

                                        <option value="" disabled selected hidden>Select Item Number</option>
                                        <?php foreach ($allItems as $itemRow): ?>
                                        <option value="<?= htmlspecialchars($itemRow['item_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($itemRow['item_number']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Item Description -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_description">
                                        Item Description
                                    </label>
                                    <!-- <input class="w-full h-11 border border-[#CBD5E1] opacity-70 rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none disabled:bg-surface-container-low disabled:text-on-surface-variant disabled:cursor-not-allowed" -->
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                        id="input_item_description"
                                        placeholder="Auto-fill item description based on item number" type="text"
                                        name="input_item_description" disabled value="">
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_uom">
                                        UoM
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md transition-all placeholder:text-slate-400 outline-none bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                                        id="input_uom" name="input_uom"
                                        placeholder="Auto-fill UoM based on item" type="text"
                                        disabled readonly value="" />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_usage">
                                        Qty
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_usage" placeholder="Qty" type="number" step="0.01"
                                        name="input_qty_usage" required />
                                </div>

                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_outlet">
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

                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_usage_date">
                                        Usage Date
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_usage_date" placeholder="Usage Date" type="date"
                                        name="input_usage_date" required />
                                </div>


                                <!-- Submit Button -->
                                <div class="col-span-2 flex justify-end mt-2 ">
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addDataUsage">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Data Usage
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

            <!-- Existing UOM Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory_2</span>
                        Existing Data Usage Records
                        <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                            <?= number_format($totalRows) ?> records
                        </span>
                    </h3>
                    <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                        <input type="hidden" name="page" value="dataUsage">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search item, outlet..."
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
                            <a href="?page=dataUsage&per_page=<?= $perPage ?>"
                                class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <!-- Pastikan div pembungkus memiliki lebar maksimal sesuai parent-nya (w-full) -->
                <div class="overflow-x-auto w-full">
                    <!-- Tambahkan min-w-max dan whitespace-nowrap di sini -->
                    <table id="dataUsageTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    du ID</th>

                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Number</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Description</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    UoM</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Qty
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Outlet
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Usage Date
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php
                            $rowCount = 0;
                            while ($row = mysqli_fetch_assoc($getAllDataUsage)):
                                $rowCount++;
                            ?>
                            <tr data-id="<?= htmlspecialchars($row['du_id']) ?>"
                                data-item-id="<?= htmlspecialchars($row['item_id']) ?>"
                                data-outlet-id="<?= htmlspecialchars($row['outlet_id']) ?>"
                                data-qty="<?= htmlspecialchars($row['qty']) ?>"
                                data-usage-date="<?= htmlspecialchars($row['usage_date']) ?>"
                                class="hover:bg-surface-container-lowest">
                                <td class="px-stack-lg py-4 text-on-surface-variant font-medium">
                                    <?= htmlspecialchars($row['du_id']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['item_number']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['item_desc']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['uom_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant font-semibold">
                                    <?= htmlspecialchars($row['qty']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['outlet_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['usage_date']) ?></td>
                                <td
                                    class="px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5">
                                    <button type="button"
                                        class="edit-btn text-primary hover:text-primary/80 cursor-pointer">
                                        <span class="material-symbols-outlined !text-3xl">edit</span>
                                    </button>
                                    <button type="button"
                                        class="delete-btn text-error hover:text-error/80 cursor-pointer">
                                        <span class="material-symbols-outlined !text-3xl">delete</span>
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if ($rowCount === 0): ?>
                                <tr>
                                    <td colspan="8" class="px-stack-lg py-12 text-center text-on-surface-variant">
                                        <span class="material-symbols-outlined text-4xl block mb-2 opacity-40">search_off</span>
                                        No data usage records found<?= !empty($search) ? ' for &ldquo;' . htmlspecialchars($search) . '&rdquo;' : '' ?>.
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
                $baseParams = 'page=dataUsage';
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
                    <h4 class="font-bold text-primary mb-1">Standardization</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Ensure standard units are defined to prevent confusion during stock counts and audit
                        verifications.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Every modification to a UOM is recorded with a timestamp and system logs.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Units of Measurement defined here are referenced across Item Master records and transaction
                        logs.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<div id="editModal"
    class="fixed inset-0 z-100 hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div
        class="w-full max-w-2xl overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Data Usage
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="post" class="space-y-6 p-6">
            <input type="hidden" name="edit_du_id" id="edit_du_id" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="flex flex-col gap-1">
                    <label for="edit_item_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Number</label>
                    <select id="edit_item_id" name="edit_item_id" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md">
                        <option value="" disabled hidden>Select Item</option>
                        <?php foreach ($allItems as $itemRow): ?>
                        <option value="<?= htmlspecialchars($itemRow['item_id']) ?>">
                            <?= htmlspecialchars($itemRow['item_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_item_description"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item Description</label>
                    <input id="edit_item_description" name="edit_item_description" type="text"
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                        placeholder="Auto-fill item description based on item" disabled readonly />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_uom_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">UoM</label>
                    <input id="edit_uom_id" name="edit_uom_id" type="text"
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md bg-surface-container-low text-on-surface-variant cursor-not-allowed"
                        placeholder="Auto-fill UoM based on item" disabled readonly />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_qty_usage"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Qty</label>
                    <input id="edit_qty_usage" name="edit_qty_usage" type="number" step="0.01" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_outlet_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Outlet</label>
                    <select id="edit_outlet_id" name="edit_outlet_id" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md">
                        <option value="" disabled hidden>Select Outlet</option>
                        <?php foreach ($allOutlets as $outletRow): ?>
                        <option value="<?= htmlspecialchars($outletRow['outlet_id']) ?>">
                            <?= htmlspecialchars($outletRow['outlet_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_usage_date"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Usage
                        Date</label>
                    <input id="edit_usage_date" name="edit_usage_date" type="date" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md" />
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">Cancel</button>
                <button name="editDataUsage" type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">Save
                    Changes</button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">Delete Data Usage?</h3>
            <p class="text-on-surface-variant text-body-sm">Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteUsageName">#</span>? This action cannot be undone.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_du_id" id="delete_du_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">Cancel</button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteDataUsage">Delete</button>
        </form>
    </div>
</div>

<script>
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");
const deleteUsageName = document.getElementById("deleteUsageName");
const deleteDuIdInput = document.getElementById("delete_du_id");
const editDuIdInput = document.getElementById("edit_du_id");
const editItemSelect = document.getElementById("edit_item_id");
const editItemDescInput = document.getElementById("edit_item_description");
const editUomInput = document.getElementById("edit_uom_id");
const editOutletSelect = document.getElementById("edit_outlet_id");
const editQtyInput = document.getElementById("edit_qty_usage");
const editUsageDate = document.getElementById("edit_usage_date");
const itemNumberSelect = document.getElementById("input_item_number");
const itemDescriptionInput = document.getElementById("input_item_description");
const itemUomInput = document.getElementById("input_uom");
const dataUsageTbody = document.querySelector("#dataUsageTable tbody");
const items = <?php echo json_encode($allItems, JSON_HEX_TAG); ?>;

dataUsageTbody.addEventListener("click", function(e) {
    const editBtn = e.target.closest(".edit-btn");
    const deleteBtn = e.target.closest(".delete-btn");
    if (!editBtn && !deleteBtn) return;

    const row = e.target.closest("tr");
    const duId = row.dataset.id;
    const itemId = row.dataset.itemId;
    const outletId = row.dataset.outletId;
    const qty = row.dataset.qty;
    const usageDate = row.dataset.usageDate;
    const itemNumber = row.cells[1].textContent.trim();

    if (editBtn) {
        editDuIdInput.value = duId;
        editItemSelect.value = itemId || "";
        autofillItemFields(items, itemId, editItemDescInput, editUomInput);
        editOutletSelect.value = outletId || "";
        editQtyInput.value = qty || "";
        editUsageDate.value = usageDate || "";
        openModal(editModal);
    }

    if (deleteBtn) {
        deleteDuIdInput.value = duId;
        deleteUsageName.textContent = `#${duId} - ${itemNumber}`;
        openModal(deleteModal);
    }
});

// Autofill Item Description & UoM saat item berubah di edit modal
editItemSelect.addEventListener("change", () => {
    autofillItemFields(items, editItemSelect.value, editItemDescInput, editUomInput);
});

// Autofill Item Description & UoM saat item dipilih di form Add
itemNumberSelect.addEventListener("change", () => {
    const selectedItem = findItemById(items, itemNumberSelect.value);
    if (selectedItem) {
        itemDescriptionInput.value = selectedItem.item_desc;
        itemDescriptionInput.classList.remove("bg-surface-container-low", "text-on-surface-variant");
        itemUomInput.value = selectedItem.base_uom_name;
    } else {
        itemDescriptionInput.value = "";
        itemDescriptionInput.classList.add("bg-surface-container-low", "text-on-surface-variant");
        itemUomInput.value = "";
    }
});

setupCloseModalButtons([editModal, deleteModal]);
setupEscapeKey([editModal, deleteModal]);
</script>