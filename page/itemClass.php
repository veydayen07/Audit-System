<?php
include 'connection.php';

$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = mysqli_real_escape_string($conn, $search);

$pageNo  = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
$perPage = 50;

$whereClause = "";
if (!empty($searchEsc)) {
    $whereClause = "WHERE itemclass_name LIKE '%{$searchEsc}%' OR itemclass_id LIKE '%{$searchEsc}%'";
}

$countRes   = dbQuery($conn, "SELECT COUNT(*) as total FROM item_class {$whereClause}");
$countRow   = mysqli_fetch_assoc($countRes);
$totalRows  = intval($countRow['total'] ?? 0);
$totalPages = max(1, ceil($totalRows / $perPage));

if ($pageNo > $totalPages) {
    $pageNo = $totalPages;
}
$offset = max(0, ($pageNo - 1) * $perPage);

$queryGetClass = dbQuery($conn, "SELECT * FROM item_class {$whereClause} ORDER BY itemclass_id DESC LIMIT {$perPage} OFFSET {$offset}");
$startRow = $totalRows > 0 ? $offset + 1 : 0;
$endRow   = min($offset + $perPage, $totalRows);

if (isset($_POST['addClass'])) {
    $itemclass_name = getInput($conn, 'inputClass');
    $currentPage    = getCurrentPage('itemClass');

    dbExecuteAndRedirect(
        $conn,
        "INSERT INTO item_class (itemclass_name) VALUES ('$itemclass_name')",
        $currentPage
    );
}

if (isset($_POST['editClass'])) {
    $itemclass_id   = getInput($conn, 'edit_class_id');
    $itemclass_name = getInput($conn, 'edit_class_name');
    $currentPage    = getCurrentPage('itemClass');

    dbExecuteAndRedirect(
        $conn,
        "UPDATE item_class SET itemclass_name='$itemclass_name' WHERE itemclass_id='$itemclass_id'",
        $currentPage
    );
}

if (isset($_POST['deleteClass'])) {
    $itemclass_id = getInput($conn, 'delete_class_id');
    $currentPage  = getCurrentPage('itemClass');

    dbExecuteAndRedirect(
        $conn,
        "DELETE FROM item_class WHERE itemclass_id='$itemclass_id'",
        $currentPage
    );
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section
        class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Item Class</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage and categorize audit items through hierarchical class
                    structures.
                </p>
            </div>
            <!-- New Class Registration Card -->
            <div
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3
                        class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span
                            class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Class Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action=""
                        class="flex flex-col md:flex-row items-end gap-stack-lg max-w-2xl">
                        <div class="flex-1 w-full space-y-unit">
                            <label
                                class="font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                for="item_class_name">Item Class Name</label>
                            <div class="flex gap-6">
                                <input
                                    class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                    id="item_class_name"
                                    placeholder="e.g. Laboratory Equipment, IT Assets..."
                                    type="text"

                                    name="inputClass" />
                                <button
                                    class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                    type="submit" name="addClass">
                                    <span class="material-symbols-outlined text-sm">add</span>
                                    Add Class
                                </button>
                            </div>
                            <p class="text-[12px] text-on-surface-variant">
                                Helper Text: Use standardized industry naming conventions
                                for audit clarity.
                            </p>
                        </div>

                    </form>
                </div>
            </div>
            <!-- Existing Classes Table Card -->
            <div
                class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-4 bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory</span>
                        Existing Item Classes <span class="text-xs font-normal text-on-surface-variant">(Total: <?= number_format($totalRows) ?> items)</span>
                    </h3>
                    <form method="get" action="" class="flex items-center gap-2 w-full sm:w-auto">
                        <input type="hidden" name="page" value="itemClass">
                        <div class="relative flex-1 sm:w-64">
                            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search class name or ID..."
                                class="w-full h-9 pl-9 pr-3 text-xs border border-[#CBD5E1] rounded-lg focus:border-primary focus:ring-1 focus:ring-primary outline-none bg-white">
                            <span class="material-symbols-outlined absolute left-2.5 top-2 text-slate-400 text-sm">search</span>
                        </div>
                        <?php if (!empty($search)): ?>
                            <a href="?page=itemClass" class="px-3 py-1.5 text-xs bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition-colors">Reset</a>
                        <?php endif; ?>
                        <button type="submit" class="px-4 py-1.5 text-xs bg-primary text-white font-bold rounded-lg hover:bg-[#001f70] transition-colors cursor-pointer">Search</button>
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table id="itemTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Class ID
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Class Name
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
                                    <td colspan="4" class="text-center py-8 text-on-surface-variant italic">No item classes found.</td>
                                </tr>
                            <?php else: ?>
                                <?php
                                while ($row = mysqli_fetch_assoc($queryGetClass)) {
                                    echo "<tr>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . htmlspecialchars($row['itemclass_id']) . "</td>";
                                    echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . htmlspecialchars($row['itemclass_name']) . "</td>";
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
                <div
                    class="table-footer px-stack-lg py-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <span class="text-body-sm text-on-surface-variant">
                        Showing <span class="font-bold text-primary"><?= number_format($startRow) ?></span> to <span class="font-bold text-primary"><?= number_format($endRow) ?></span> of <span class="font-bold text-primary"><?= number_format($totalRows) ?></span> records
                    </span>
                    <?php if ($totalPages > 1): ?>
                        <div class="flex items-center gap-1">
                            <?php if ($pageNo > 1): ?>
                                <a href="?page=itemClass&p=<?= $pageNo - 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                                    class="p-2 rounded hover:bg-white text-on-surface-variant flex items-center justify-center">
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </a>
                            <?php else: ?>
                                <button class="p-2 rounded opacity-30 cursor-not-allowed text-on-surface-variant" disabled>
                                    <span class="material-symbols-outlined">chevron_left</span>
                                </button>
                            <?php endif; ?>

                            <?php
                            $startP = max(1, $pageNo - 2);
                            $endP   = min($totalPages, $pageNo + 2);
                            if ($startP > 1) echo '<span class="px-1 text-xs text-slate-400">...</span>';
                            for ($p = $startP; $p <= $endP; $p++):
                            ?>
                                <a href="?page=itemClass&p=<?= $p ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                                    class="w-8 h-8 rounded flex items-center justify-center text-xs font-bold transition-colors <?= $p === $pageNo ? 'bg-primary text-white' : 'hover:bg-white text-on-surface-variant border border-slate-200' ?>">
                                    <?= $p ?>
                                </a>
                            <?php endfor; ?>
                            <?php if ($endP < $totalPages) echo '<span class="px-1 text-xs text-slate-400">...</span>'; ?>

                            <?php if ($pageNo < $totalPages): ?>
                                <a href="?page=itemClass&p=<?= $pageNo + 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>"
                                    class="p-2 rounded hover:bg-white text-on-surface-variant flex items-center justify-center">
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </a>
                            <?php else: ?>
                                <button class="p-2 rounded opacity-30 cursor-not-allowed text-on-surface-variant" disabled>
                                    <span class="material-symbols-outlined">chevron_right</span>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <!-- Informational Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div
                    class="p-stack-lg rounded-xl bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary mb-2">info</span>
                    <h4 class="font-bold text-primary mb-1">Hierarchy Rules</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Class names must be unique within the organization registry.
                        Changes to class IDs require system administrator approval.
                    </p>
                </div>
                <div
                    class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Every modification to an Item Class is recorded with a
                        timestamp and the user ID of the modifying auditor.
                    </p>
                </div>
                <div
                    class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        New classes become immediately available for Item Master
                        categorization and Risk Assessment protocols.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Edit Modal -->
<div
    id="editModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div
        class="w-full max-w-md overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">
                    edit
                </span>
                Edit Item Class
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer">
                <span class="material-symbols-outlined">
                    close
                </span>
            </button>
        </div>
        <!-- Body -->
        <form method="post" class="space-y-6 p-6">
            <div class="space-y-1">
                <label
                    for="edit_class_name"
                    class="block text-[12px] font-semibold uppercase tracking-[1px] text-on-surface-variant">
                    Item Class Name
                </label>
                <input
                    id="edit_class_name"
                    name="edit_class_name"
                    type="text"
                    class="h-11 w-full rounded-lg border border-[#CBD5E1] px-4 transition focus:border-primary focus:ring-1 focus:ring-primary" />
                <input type="text" class="hidden" name="edit_class_id" id="edit_class_id" />
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 pt-2">
                <button
                    type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button
                    name="editClass"
                    type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
<!-- Delete Modal -->
<div
    class="fixed inset-0 z-[100] hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div
                class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Item Class?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteClassName">Manufacturing Assets</span>? This action cannot be undone and may affect downstream audit
                data.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="text" class="hidden" name="delete_class_id" id="delete_class_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit"
                name="deleteClass">
                Delete
            </button>
        </form>
    </div>
</div>

<!-- <script>
    const modalEdit = document.getElementById('editModal');
    const modalDelete = document.getElementById('deleteModal');


    const closeButtons = document.querySelectorAll('.close-modal');

    const toggleModal = (modal) => {
        modal.classList.toggle('hidden');
    };

    document.querySelector("tbody").addEventListener("click", (event) => {
        const editBtn = event.target.closest(".edit-btn");
        const deleteBtn = event.target.closest(".delete-btn");
        const row = event.target.closest("tr");

        if (editBtn) {
            toggleModal(modalEdit);
        } else if (deleteBtn) {
            const className = row.querySelector("td:nth-child(2)").textContent;
            document.getElementById("deleteClassName").textContent = className;
            toggleModal(modalDelete);
        }
    });

    closeButtons.forEach((button) => {
        button.addEventListener('click', () => {
            toggleModal(modalEdit);
            toggleModal(modalDelete);
        });
    });
</script> -->

<script>
    const editModal = document.getElementById("editModal");
    const deleteModal = document.getElementById("deleteModal");
    const editClassNameInput = document.getElementById("edit_class_name");
    const editClassIdInput = document.getElementById("edit_class_id");
    const deleteClassName = document.getElementById("deleteClassName");
    const deleteClassIdInput = document.getElementById("delete_class_id");

    document.querySelector("#itemTable tbody").addEventListener("click", function(e) {
        const editBtn = e.target.closest(".edit-btn");
        const deleteBtn = e.target.closest(".delete-btn");

        if (!editBtn && !deleteBtn) return;

        const row = e.target.closest("tr");

        if (editBtn) {
            const classId = row.cells[0].textContent.trim();
            const className = row.cells[1].textContent.trim();

            editClassNameInput.value = className;
            editClassIdInput.value = classId;
            openModal(editModal);
        }

        if (deleteBtn) {
            const classId = row.cells[0].textContent.trim();
            const className = row.cells[1].textContent.trim();

            deleteClassName.textContent = className;
            deleteClassIdInput.value = classId;
            openModal(deleteModal);
        }
    });

    setupCloseModalButtons([editModal, deleteModal]);
    setupEscapeKey([editModal, deleteModal]);
</script>