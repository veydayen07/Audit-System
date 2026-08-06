<?php
include 'connection.php';

$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = mysqli_real_escape_string($conn, $search);

$perPage  = isset($_GET['per_page']) ? max(10, min(200, (int)$_GET['per_page'])) : 50;
$pageNo   = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;

$whereClause = "";
if (!empty($searchEsc)) {
    $whereClause = "WHERE item_category_name LIKE '%{$searchEsc}%' OR item_category_id LIKE '%{$searchEsc}%'";
}

$countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM item_category {$whereClause}");
$countRow   = mysqli_fetch_assoc($countRes);
$totalRows  = intval($countRow['total'] ?? 0);
$totalPages = max(1, (int)ceil($totalRows / $perPage));

if ($pageNo > $totalPages) {
    $pageNo = $totalPages;
}
$offset = max(0, ($pageNo - 1) * $perPage);

// Fetch data kategori item dari database dengan search & pagination
$queryGetCategory = dbQuery($conn, "SELECT * FROM item_category {$whereClause} ORDER BY item_category_id DESC LIMIT {$perPage} OFFSET {$offset}");
$startRow = $totalRows > 0 ? $offset + 1 : 0;
$endRow   = min($offset + $perPage, $totalRows);

// Tambah Category
if (isset($_POST['addCategory'])) {
    $category_name = getInput($conn, 'input_category_name');
    $currentPage   = getCurrentPage('item_category');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO item_category (item_category_name) VALUES ('$category_name')",
        $currentPage
    );
}

// Edit Category
if (isset($_POST['editCategoryName'])) {
    $category_id   = getInput($conn, 'edit_category_id');
    $category_name = getInput($conn, 'edit_category_name');
    $currentPage   = getCurrentPage('item_category');

    dbExecuteAndRedirect(
        $conn,
        "UPDATE item_category SET item_category_name='$category_name' WHERE item_category_id='$category_id'",
        $currentPage
    );
}

// Delete Category
if (isset($_POST['deleteCategory'])) {
    $category_id = getInput($conn, 'delete_category_id');
    $currentPage = getCurrentPage('item_category');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM item_category WHERE item_category_id='$category_id'",
        $currentPage
    );
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Item Category</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage your item categories and their associated items here.
                </p>
            </div>

            <!-- New Category Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Category Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col md:flex-row items-end gap-stack-lg max-w-2xl">
                        <div class="flex-1 w-full space-y-unit">
                            <label
                                class="font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                for="input_category_name">
                                Category Name
                            </label>
                            <div class="flex gap-6">
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                    id="input_category_name"
                                    placeholder="e.g. Electronics, Office Supplies, Hardware..." type="text"
                                    name="input_category_name" required />
                                <button
                                    class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                    type="submit" name="addCategory">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                    Add Category
                                </button>
                            </div>
                            <p class="text-[12px] text-on-surface-variant">
                                Helper Text: Use standardized industry naming conventions for audit clarity.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Categories Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory</span>
                        Existing Categories
                        <span class="ml-1 text-xs font-normal bg-primary/10 text-primary px-2 py-0.5 rounded-full">
                            <?= number_format($totalRows) ?> records
                        </span>
                    </h3>
                    <form method="get" action="" class="flex items-center gap-2" id="searchFilterForm">
                        <input type="hidden" name="page" value="item_category">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px] pointer-events-none">search</span>
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search category name or ID..."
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
                            <a href="?page=item_category&per_page=<?= $perPage ?>"
                                class="h-9 px-3 flex items-center rounded-lg border border-outline-variant text-sm text-on-surface-variant hover:bg-surface-container-high transition-colors">
                                <span class="material-symbols-outlined text-[16px]">close</span>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table id="categoryTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Category ID
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Category Name
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Created Date
                                </th>
                                <th
                                    class="px-stack-lg text-end py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php if ($totalRows === 0): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-on-surface-variant italic">No categories found.</td>
                                </tr>
                            <?php else: ?>
                                <?php
                                while ($row = mysqli_fetch_assoc($queryGetCategory)) {
                                    echo "<tr>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . htmlspecialchars($row['item_category_id']) . "</td>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . htmlspecialchars($row['item_category_name']) . "</td>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . htmlspecialchars($row['created_at']) . "</td>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5'>";
                                    echo "<button class='edit-btn text-primary hover:text-primary/80 cursor-pointer'>";
                                    echo "<span class='material-symbols-outlined !text-3xl'>edit</span>";
                                    echo "</button>";
                                    echo "<button class='delete-btn text-error hover:text-error/80 cursor-pointer'>";
                                    echo "<span class='material-symbols-outlined !text-3xl'>delete</span>";
                                    echo "</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                                ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination/Footer -->
                <?php
                $firstRow = $totalRows > 0 ? $offset + 1 : 0;
                $lastRow  = min($offset + $perPage, $totalRows);
                $baseParams = 'page=item_category';
                if (!empty($search)) $baseParams .= '&search=' . urlencode($search);
                $baseParams .= '&per_page=' . $perPage;

                $windowSize = 5;
                $half       = (int)floor($windowSize / 2);
                $startWin   = max(1, min($pageNo - $half, $totalPages - $windowSize + 1));
                $endWin     = min($totalPages, $startWin + $windowSize - 1);
                ?>
                <div
                    class="table-footer px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl">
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
                    <h4 class="font-bold text-primary mb-1">Hierarchy Rules</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Item categories organize inventory items into logical groupings for reporting and inventory
                        audits.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Every modification to an Item Category is recorded with a timestamp and system logs.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        New categories become immediately available for Item Master categorization and tracking.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Edit Modal -->
<div id="editModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div
        class="w-full max-w-md overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Item Category
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Body -->
        <form method="post" class="space-y-6 p-6">
            <div class="space-y-1">
                <label for="edit_category_name"
                    class="block text-[12px] font-semibold uppercase tracking-[1px] text-on-surface-variant">
                    Category Name
                </label>
                <input id="edit_category_name" name="edit_category_name" type="text"
                    class="h-11 w-full rounded-lg border border-[#CBD5E1] px-4 transition focus:border-primary focus:ring-1 focus:ring-primary"
                    required />
                <input type="hidden" name="edit_category_id" id="edit_category_id" />
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 pt-2">
                <button type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button name="editCategoryName" type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="fixed inset-0 z-[100] hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Item Category?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteCategoryName">Category Name</span>? This action cannot
                be undone and may affect downstream audit data.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_category_id" id="delete_category_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteCategory">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");
const editCategoryNameInput = document.getElementById("edit_category_name");
const editCategoryIdInput = document.getElementById("edit_category_id");
const deleteCategoryName = document.getElementById("deleteCategoryName");
const deleteCategoryIdInput = document.getElementById("delete_category_id");

document.querySelector("#categoryTable tbody").addEventListener("click", function(e) {
    const editBtn = e.target.closest(".edit-btn");
    const deleteBtn = e.target.closest(".delete-btn");

    if (!editBtn && !deleteBtn) return;

    const row = e.target.closest("tr");

    if (editBtn) {
        const categoryId = row.cells[0].textContent.trim();
        const categoryName = row.cells[1].textContent.trim();

        editCategoryNameInput.value = categoryName;
        editCategoryIdInput.value = categoryId;
        openModal(editModal);
    }

    if (deleteBtn) {
        const categoryId = row.cells[0].textContent.trim();
        const categoryName = row.cells[1].textContent.trim();

        deleteCategoryName.textContent = categoryName;
        deleteCategoryIdInput.value = categoryId;
        openModal(deleteModal);
    }
});

setupCloseModalButtons([editModal, deleteModal]);
setupEscapeKey([editModal, deleteModal]);
</script>