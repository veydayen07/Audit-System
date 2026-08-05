<?php
include 'connection.php';

$getAllSales = mysqli_query($conn, "SELECT * FROM sales");
$getAllItem = mysqli_query($conn, "SELECT item_id, item_number, item_desc FROM master_item ORDER BY item_number");
$getAllOutlet = mysqli_query($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");

$allItems = mysqli_fetch_all($getAllItem, MYSQLI_ASSOC);
$allOutlets = mysqli_fetch_all($getAllOutlet, MYSQLI_ASSOC);

$currentPage = isset($_GET['page']) ? $_GET['page'] : '';

if (isset($_POST['addSale'])) {
    $no_invoice       = mysqli_real_escape_string($conn, $_POST['no_invoice']);
    $item_number      = mysqli_real_escape_string($conn, $_POST['item_number']);
    $item_description = mysqli_real_escape_string($conn, $_POST['item_description']);
    $quantity         = mysqli_real_escape_string($conn, $_POST['quantity']);
    $unit_price       = mysqli_real_escape_string($conn, $_POST['unit_price']);
    $extended_price   = floatval($quantity) * floatval($unit_price);

    $query = mysqli_query(
        $conn,
        "INSERT INTO sales (no_invoice, item_number, item_description, quantity, unit_price, extended_price, tanggal) VALUES ('$no_invoice', '$item_number', '$item_description', '$quantity', '$unit_price', '$extended_price', CURDATE())"
    );

    if ($query) {
        header("Location: ?page=$currentPage&status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['deleteSales'])) {
    $sales_id = mysqli_real_escape_string($conn, $_POST['delete_sales_id']);

    $query = mysqli_query(
        $conn,
        "DELETE FROM sales WHERE sales_id='$sales_id'"
    );

    if ($query) {
        header("Location: ?page=$currentPage&status=success");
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
                                        id="input_quantity" placeholder="Enter quantity" type="number" name="quantity"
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
                                        id="input_unit_price" placeholder="Enter unit price" type="number" name="unit_price"
                                        required />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <label for="extended_price"
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">
                                        Extended Price
                                    </label>
                                    <input id="extended_price" name="extended_price" type="number" disabled placeholder="Auto-fill extended price based on qty & unit price"
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none cursor-not-allowed bg-surface-container-low text-on-surface-variant" />
                                </div>

                                <!-- Submit Button -->
                                <div class="col-span-1 md:col-span-2 flex justify-end mt-2">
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
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory_2</span>
                        Sales List
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="salesTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    No Invoice</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Number</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Item Description</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Quantity</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Unit Price</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Extended Price</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Tanggal</th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php while ($row = mysqli_fetch_assoc($getAllSales)): ?>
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
                                    <td
                                        class="px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5">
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

    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function() {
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

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal(deleteModal);
        }
    });
</script>