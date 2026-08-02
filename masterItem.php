<?php
include 'connection.php';
$getItemClass = mysqli_query($conn, "SELECT itemclass_id, itemclass_name FROM item_class");
$getUom = mysqli_query($conn, "SELECT uom_id, uom_name FROM uom");
$getPurchaseUom = mysqli_query($conn, "SELECT uom_id, uom_name FROM uom");
$getItemCategory = mysqli_query($conn, "SELECT item_category_id, item_category_name FROM item_category");
$getOutletName = mysqli_query($conn, "SELECT outlet_id, outlet_name FROM outlet");
$getMasterItem = mysqli_query($conn, "Call GetMasterItemDetails()");


?>


<main class="flex-1 flex flex-col overflow-hidden">

    <!-- Scrollable Content Canvas -->
    <section class="flex-1 overflow-y-auto p-margin-desktop bg-surface space-y-gutter">
        <div class="max-w-container-max mx-auto space-y-gutter">
            <!-- Page Title & Meta -->
            <div>
                <h2 class="font-h1 text-h1 text-primary">Master Item</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage master item records and their associated details.
                </p>
            </div>

            <!-- New Master Item Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Master Item Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col md:flex-row items-end gap-stack-lg ">
                        <div class="flex-1 w-full space-y-unit px-4">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                                <!-- Item Number -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_number">
                                        Item Number
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_number"
                                        placeholder="Item Number"
                                        type="text"
                                        name="input_item_number" required />
                                </div>

                                <!-- Item Description -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_description">
                                        Item Description
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_description"
                                        placeholder="Item Description"
                                        type="text"
                                        name="input_item_description" required />
                                </div>
                                <!-- Item Class -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_description">
                                        Item Class
                                    </label>
                                    <select class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_class"
                                        name="input_item_class" required>

                                        <option value="" disabled selected hidden>Select Item Class</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($getItemClass)) {
                                            echo '<option value="' . htmlspecialchars($row['itemclass_id']) . '" class="text-slate-700">' . htmlspecialchars($row['itemclass_name']) . '</option>';
                                        }

                                        ?>
                                    </select>
                                </div>

                                <!-- UOM -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_uom">
                                        UOM (Unit of Measurement)
                                    </label>
                                    <select class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_uom"
                                        name="input_uom" required>

                                        <option value="" disabled selected hidden>Select Base UOM</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($getUom)) {
                                            echo '<option value="' . htmlspecialchars($row['uom_id']) . '" class="text-slate-700">' . htmlspecialchars($row['uom_name']) . '</option>';
                                        }

                                        ?>
                                    </select>
                                </div>


                                <!-- Purchase UoM -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_purchase_uom">
                                        Purchase UoM
                                    </label>
                                    <select class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_purchase_uom"
                                        name="input_purchase_uom" required>

                                        <option value="" disabled selected hidden>Select Purchase UOM</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($getPurchaseUom)) {
                                            echo '<option value="' . htmlspecialchars($row['uom_id']) . '" class="text-slate-700">' . htmlspecialchars($row['uom_name']) . '</option>';
                                        }

                                        ?>
                                    </select>
                                </div>

                                <!-- Qty UOM -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_qty_uom">
                                        Qty UOM
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_uom"
                                        placeholder="Qty UOM"
                                        type="text"
                                        name="input_qty_uom" required />
                                </div>

                                <!-- Standard Cost -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_standard_cost">
                                        Standard Cost
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_standard_cost"
                                        placeholder="Standard Cost"
                                        type="text"
                                        name="input_standard_cost" required />
                                </div>

                                <!-- Current Cost -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_current_cost">
                                        Current Cost
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_current_cost"
                                        placeholder="Current Cost"
                                        type="text"
                                        name="input_current_cost" required />
                                </div>

                                <!-- Price List -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_price_list">
                                        Price List
                                    </label>
                                    <input class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_price_list"
                                        placeholder="Price List"
                                        type="text"
                                        name="input_price_list" required />
                                </div>

                                <!-- Item Category -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_item_category">
                                        Item category
                                    </label>
                                    <select class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_category"
                                        name="input_item_category" required>

                                        <option value="" disabled selected hidden>Select Item Category</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($getItemCategory)) {
                                            echo '<option value="' . htmlspecialchars($row['item_category_id']) . '" class="text-slate-700">' . htmlspecialchars($row['item_category_name']) . '</option>';
                                        }

                                        ?>
                                    </select>
                                </div>

                                <!-- Outlet (Dropdown) -->
                                <div class="flex flex-col gap-1">
                                    <label class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider" for="input_outlet">
                                        Outlet
                                    </label>
                                    <select class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_outlet"
                                        name="input_outlet" required>
                                        <option value="" disabled selected hidden>Select Outlet</option>
                                        <?php
                                        while ($row = mysqli_fetch_assoc($getOutletName)) {
                                            echo '<option value="' . htmlspecialchars($row['outlet_id']) . '" class="text-slate-700">' . htmlspecialchars($row['outlet_name']) . '</option>';
                                        }
                                        ?>
                                        <!-- <option value="outlet_1" class="text-slate-700">Outlet 1</option>
                                        <option value="outlet_2" class="text-slate-700">Outlet 2</option>
                                        <option value="outlet_3" class="text-slate-700">Outlet 3</option> -->
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-span-1 md:col-span-2 flex justify-end mt-2">
                                    <button class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addUom">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add UOM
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
                <div class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1">Inventory_2</span>
                        Existing Master Item Records
                    </h3>
                </div>
                <!-- Pastikan div pembungkus memiliki lebar maksimal sesuai parent-nya (w-full) -->
                <div class="overflow-x-auto w-full">
                    <!-- Tambahkan min-w-max dan whitespace-nowrap di sini -->
                    <table id="uomTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <!-- Anda bisa tetap menyimpan text-nowrap di <th>, atau membiarkan whitespace-nowrap di <table> mengambil alih -->
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Number
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Description
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Class
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Base UOM
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Purchasing UOM
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Purchasing UOM
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Standard Cost
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Current Cost
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Price List
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Category
                                </th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Outlet Name
                                </th>
                                <th class="px-stack-lg text-end py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <!-- Contoh implementasi untuk Body -->
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($getMasterItem)) {
                                echo '<tr class="border-b border-outline-variant">';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Item Number']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Item Description']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Item Class']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Base uom']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Purchasing uom']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Qty Purchase uom']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Standard Cost']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Current Cost']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Price List']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Item Category']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['Outlet Name']) . '</td>';
                            }
                            ?>

                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination/Footer -->
                <div class="table-footer px-stack-lg py-4 flex items-center justify-between border-t border-outline-variant bg-surface-container-low rounded-b-xl">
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

            <!-- Informational Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="p-stack-lg rounded-xl bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary mb-2">info</span>
                    <h4 class="font-bold text-primary mb-1">Standardization</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Ensure standard units are defined to prevent confusion during stock counts and audit verifications.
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
                        Units of Measurement defined here are referenced across Item Master records and transaction logs.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<div id="editModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div class="w-full max-w-md overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit UOM
            </h3>php
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Body -->
        <form method="post" class="space-y-6 p-6">
            <div class="space-y-1">
                <label for="edit_uom_name" class="block text-[12px] font-semibold uppercase tracking-[1px] text-on-surface-variant">
                    UOM Name
                </label>
                <input id="edit_uom_name" name="edit_uom_name" type="text"
                    class="h-11 w-full rounded-lg border border-[#CBD5E1] px-4 transition focus:border-primary focus:ring-1 focus:ring-primary" required />
                <input type="hidden" name="edit_uom_id" id="edit_uom_id" />
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button name="editUomName" type="submit"
                    class="cursor-pointer rounded-lg bg-primary px-8 py-2 font-semibold text-white shadow-sm transition hover:bg-[#001f70]">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="fixed inset-0 z-[100] hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]" id="deleteModal">
    <div class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete UOM?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteUomName">UOM Name</span>? This action cannot be undone and may affect downstream audit data.
            </p>
        </div>
        <form method="post" class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_uom_id" id="delete_uom_id" />
            <button class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors" type="button">
                Cancel
            </button>
            <button class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm" type="submit" name="deleteUom">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
    const editModal = document.getElementById("editModal");
    const deleteModal = document.getElementById("deleteModal");
    const editUomNameInput = document.getElementById("edit_uom_name");
    const editUomIdInput = document.getElementById("edit_uom_id");
    const deleteUomName = document.getElementById("deleteUomName");
    const deleteUomIdInput = document.getElementById("delete_uom_id");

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

    document.querySelector("#uomTable tbody").addEventListener("click", function(e) {
        const editBtn = e.target.closest(".edit-btn");
        const deleteBtn = e.target.closest(".delete-btn");

        if (!editBtn && !deleteBtn) return;

        const row = e.target.closest("tr");

        if (editBtn) {
            const uomId = row.cells[0].textContent.trim();
            const uomName = row.cells[1].textContent.trim();

            openModal(editModal);
            editUomNameInput.value = uomName;
            editUomIdInput.value = uomId;
        }

        if (deleteBtn) {
            const uomId = row.cells[0].textContent.trim();
            const uomName = row.cells[1].textContent.trim();

            deleteUomName.textContent = uomName;
            deleteUomIdInput.value = uomId;

            openModal(deleteModal);
        }
    });

    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function() {
            closeModal(editModal);
            closeModal(deleteModal);
        });
    });
</script>