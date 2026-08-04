<?php
include 'connection.php';

$getAllSoh = mysqli_query($conn, "SELECT s.soh_id, s.item_id, s.outlet_id, m.item_number, m.item_desc, o.outlet_name, s.qty
FROM soh AS s
LEFT JOIN master_item AS m ON s.item_id = m.item_id
LEFT JOIN outlet AS o ON s.outlet_id = o.outlet_id
ORDER BY s.soh_id DESC");

$getAllItem = mysqli_query($conn, "SELECT item_id, item_number, item_desc FROM master_item ORDER BY item_number");
$getAllOutlet = mysqli_query($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");

$allItems = mysqli_fetch_all($getAllItem, MYSQLI_ASSOC);
$allOutlets = mysqli_fetch_all($getAllOutlet, MYSQLI_ASSOC);

if (isset($_POST['addSoh'])) {
    $item_id   = mysqli_real_escape_string($conn, $_POST['input_item_number']);
    $outlet_id = mysqli_real_escape_string($conn, $_POST['input_outlet']);
    $qty       = mysqli_real_escape_string($conn, $_POST['input_qty_soh']);

    $query = mysqli_query(
        $conn,
        "INSERT INTO soh (item_id, outlet_id, qty) VALUES ('$item_id', '$outlet_id', '$qty')"
    );

    if ($query) {
        header("Location: ?page=soh&status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['editSoh'])) {
    $soh_id    = mysqli_real_escape_string($conn, $_POST['edit_soh_id']);
    $item_id   = mysqli_real_escape_string($conn, $_POST['edit_item_id']);
    $outlet_id = mysqli_real_escape_string($conn, $_POST['edit_outlet_id']);
    $qty       = mysqli_real_escape_string($conn, $_POST['edit_qty_soh']);

    $query = mysqli_query(
        $conn,
        "UPDATE soh SET item_id='$item_id', outlet_id='$outlet_id', qty='$qty' WHERE soh_id='$soh_id'"
    );

    if ($query) {
        header("Location: ?page=soh&status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['deleteSoh'])) {
    $soh_id = mysqli_real_escape_string($conn, $_POST['delete_soh_id']);

    $query = mysqli_query(
        $conn,
        "DELETE FROM soh WHERE soh_id='$soh_id'"
    );

    if ($query) {
        header("Location: ?page=soh&status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Stock on Hand</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage Stock on Hand
                </p>
            </div>

            <!-- New SoH Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New SoH Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col md:flex-row items-end gap-stack-lg ">
                        <div class="flex-1 w-full space-y-unit px-4">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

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
                                        <?php foreach ($getAllItem as $itemRow): ?>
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


                                <!-- Outlet (Dropdown) -->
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
                                        <?php foreach ($getAllOutlet as $outletRow): ?>
                                        <option value="<?= htmlspecialchars($outletRow['outlet_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($outletRow['outlet_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_soh">
                                        Qty SoH
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_soh" placeholder="Qty SoH" type="number" name="input_qty_soh"
                                        required />
                                </div>

                                <!-- Submit Button -->
                                <div class="col-span-1 md:col-span-2 flex justify-end mt-2">
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addSoh">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Stock on Hand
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

            <!-- Existing Stock on Hand Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory_2</span>
                        Stock on Hand List
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="sohTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Soh Id</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Number</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Description</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Outlet</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Qty</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php while ($row = mysqli_fetch_assoc($getAllSoh)): ?>
                            <tr data-item-id="<?= htmlspecialchars($row['item_id']) ?>"
                                data-outlet-id="<?= htmlspecialchars($row['outlet_id']) ?>">
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['soh_id']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['item_number']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['item_desc']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars($row['outlet_name']) ?></td>
                                <td class="px-stack-lg py-4 text-on-surface-variant">
                                    <?= htmlspecialchars((string)(float)$row['qty']) ?></td>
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
                        </tbody>
                    </table>
                </div>

                <div
                    class="table-footer px-stack-lg py-4 flex items-center justify-between border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <span class="text-body-sm text-on-surface-variant">Showing records</span>
                    <div class="flex items-center gap-1">
                        <button class="p-2 rounded hover:bg-white text-on-surface-variant disabled:opacity-30" disabled>
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button class="w-8 h-8 rounded bg-primary text-white font-bold text-xs">1</button>
                        <button class="p-2 rounded hover:bg-white text-on-surface-variant">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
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

<div id="editModal"
    class="fixed inset-0 z-100 hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div
        class="w-full max-w-2xl overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Stock on Hand
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer"
                type="button">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form method="post" class="space-y-6 p-6">
            <input type="hidden" name="edit_soh_id" id="edit_soh_id" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="flex flex-col gap-1">
                    <label for="edit_item_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Number</label>
                    <select id="edit_item_id" name="edit_item_id" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Item Number</option>
                        <?php foreach ($allItems as $item): ?>
                        <option value="<?= htmlspecialchars($item['item_id']) ?>">
                            <?= htmlspecialchars($item['item_number']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_outlet_id"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Outlet</label>
                    <select id="edit_outlet_id" name="edit_outlet_id" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Outlet</option>
                        <?php foreach ($allOutlets as $outlet): ?>
                        <option value="<?= htmlspecialchars($outlet['outlet_id']) ?>">
                            <?= htmlspecialchars($outlet['outlet_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_item_desc"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Description</label>
                    <input id="edit_item_desc" name="edit_item_desc" type="text" disabled
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none cursor-not-allowed bg-surface-container-low text-on-surface-variant" />
                </div>
                <div class="flex flex-col gap-1 ">
                    <label for="edit_qty_soh"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Qty
                        SoH</label>
                    <input id="edit_qty_soh" name="edit_qty_soh" type="number" step="0.01" min="0" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button name="editSoh" type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Stock on Hand?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete this Stock on Hand record?
                <span class="font-bold text-on-surface" id="deleteSohLabel"></span>
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_soh_id" id="delete_soh_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteSoh">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");
const deleteSohLabel = document.getElementById("deleteSohLabel");
const deleteSohIdInput = document.getElementById("delete_soh_id");
const editSohIdInput = document.getElementById("edit_soh_id");
const editItemSelect = document.getElementById("edit_item_id");
const editItemDesc = document.getElementById("edit_item_desc");
const editOutletSelect = document.getElementById("edit_outlet_id");
const editQtyInput = document.getElementById("edit_qty_soh");
const itemNumberSelect = document.getElementById("input_item_number");
const itemDescriptionInput = document.getElementById("input_item_description");
const sohTableBody = document.querySelector("#sohTable tbody");
const items = <?php echo json_encode($allItems, JSON_HEX_TAG); ?>;

function openModal(modal) {
    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.classList.add("overflow-hidden");
}

function closeModal(modal) {
    modal.classList.remove("flex");
    modal.classList.add("hidden");
    document.body.classList.remove("overflow-hidden");
}

sohTableBody.addEventListener("click", function(e) {
    const editBtn = e.target.closest(".edit-btn");
    const deleteBtn = e.target.closest(".delete-btn");
    if (!editBtn && !deleteBtn) return;

    const row = e.target.closest("tr");
    const sohId = row.cells[0].textContent.trim();
    const itemNumber = row.cells[1].textContent.trim();
    const qty = row.cells[4].textContent.trim();
    const itemId = row.dataset.itemId;
    const outletId = row.dataset.outletId;
    const itemDesc = row.cells[2].textContent.trim();

    if (editBtn) {
        editSohIdInput.value = sohId;
        editItemSelect.value = itemId;
        editOutletSelect.value = outletId;
        editItemDesc.value = itemDesc;
        editQtyInput.value = qty;
        openModal(editModal);
    }

    if (deleteBtn) {
        deleteSohIdInput.value = sohId;
        deleteSohLabel.textContent = `#${sohId} - ${itemNumber}`;
        openModal(deleteModal);
    }
});

document.querySelectorAll(".close-modal").forEach(button => {
    button.addEventListener("click", function() {
        closeModal(editModal);
        closeModal(deleteModal);
    });
});

itemNumberSelect.addEventListener("change", () => {
    const selectedItem = items.find((item) => String(item.item_id) === String(itemNumberSelect.value));
    if (selectedItem) {
        itemDescriptionInput.value = selectedItem.item_desc;
    } else {
        itemDescriptionInput.value = "";
    }
});
editItemSelect.addEventListener("change", () => {
    const selectedItem = items.find((item) => String(item.item_id) === String(editItemSelect.value));
    if (selectedItem) {
        editItemDesc.value = selectedItem.item_desc;
    } else {
        editItemDesc.value = "";
    }
});

document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
        closeModal(editModal);
        closeModal(deleteModal);
    }
});
</script>