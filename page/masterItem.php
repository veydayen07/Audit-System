<?php
include 'connection.php';

$getMasterItem = mysqli_query(
    $conn,
    "SELECT
        m.item_id,
        m.item_number,
        m.item_desc,
        m.itemclass_id,
        c.itemclass_name,
        m.base_uom_id,
        bu.uom_name AS base_uom_name,
        m.purch_uom_id,
        pu.uom_name AS purch_uom_name,
        m.qty_purch_uom,
        m.standart_cost,
        m.current_cost,
        m.price_list,
        m.item_category_id,
        cat.item_category_name,
        m.outlet_id,
        o.outlet_name
    FROM master_item m
    LEFT JOIN item_class c
        ON m.itemclass_id = c.itemclass_id
    LEFT JOIN uom bu
        ON m.base_uom_id = bu.uom_id
    LEFT JOIN uom pu
        ON m.purch_uom_id = pu.uom_id
    LEFT JOIN item_category cat
        ON m.item_category_id = cat.item_category_id
    LEFT JOIN outlet o
        ON m.outlet_id = o.outlet_id
    ORDER BY m.created_at DESC"
);

function redirectSamePage()
{
    $currentPage = isset($_GET['page']) ? $_GET['page'] : 'masterItem';
    header("Location: ?page=$currentPage&status=success");
    exit;
}

if (isset($_POST['addMasterItem'])) {
    $item_number = mysqli_real_escape_string($conn, trim($_POST['input_item_number']));
    $item_desc = mysqli_real_escape_string($conn, trim($_POST['input_item_description']));
    $itemclass_id = (int) $_POST['input_item_class'];
    $base_uom_id = (int) $_POST['input_uom'];
    $purch_uom_id = (int) $_POST['input_purchase_uom'];
    $qty_purch_uom = (int) $_POST['input_qty_uom'];
    $standart_cost = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['input_standard_cost'])));
    $current_cost = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['input_current_cost'])));
    $price_list = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['input_price_list'])));
    $item_category_id = (int) $_POST['input_item_category'];
    $outlet_id = (int) $_POST['input_outlet'];

    $query = mysqli_query(
        $conn,
        "INSERT INTO master_item (
            item_number, item_desc, itemclass_id, 
            base_uom_id, purch_uom_id, standart_cost, current_cost,
            qty_purch_uom, price_list, item_category_id, outlet_id
        ) VALUES (
            '$item_number', '$item_desc', $itemclass_id, 
            $base_uom_id, $purch_uom_id, '$standart_cost', '$current_cost',
            $qty_purch_uom, '$price_list', $item_category_id, $outlet_id
        )"
    );

    if ($query) {
        redirectSamePage();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['editMasterItem'])) {
    $item_id = (int) $_POST['edit_item_id'];
    $item_number = mysqli_real_escape_string($conn, trim($_POST['edit_item_number']));
    $item_desc = mysqli_real_escape_string($conn, trim($_POST['edit_item_description']));
    $itemclass_id = (int) $_POST['edit_item_class'];
    $base_uom_id = (int) $_POST['edit_base_uom'];
    $purch_uom_id = (int) $_POST['edit_purchase_uom'];
    $qty_purch_uom = (int) $_POST['edit_qty_uom'];
    $standart_cost = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['edit_standard_cost'])));
    $current_cost = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['edit_current_cost'])));
    $price_list = mysqli_real_escape_string($conn, str_replace(',', '', trim($_POST['edit_price_list'])));
    $item_category_id = (int) $_POST['edit_item_category'];
    $outlet_id = (int) $_POST['edit_outlet'];

    $query = mysqli_query(
        $conn,
        "UPDATE master_item SET
            item_number='$item_number',
            item_desc='$item_desc',
            itemclass_id=$itemclass_id,
            base_uom_id=$base_uom_id,
            purch_uom_id=$purch_uom_id,
            qty_purch_uom=$qty_purch_uom,
            standart_cost='$standart_cost',
            current_cost='$current_cost',
            price_list='$price_list',
            item_category_id=$item_category_id,
            outlet_id=$outlet_id
        WHERE item_id=$item_id"
    );

    if ($query) {
        redirectSamePage();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['deleteMasterItem'])) {
    $item_id = (int) $_POST['delete_item_id'];
    $query = mysqli_query($conn, "DELETE FROM master_item WHERE item_id=$item_id");

    if ($query) {
        redirectSamePage();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

$itemClasses = [];
$result = mysqli_query($conn, "SELECT itemclass_id, itemclass_name FROM item_class ORDER BY itemclass_name");
while ($row = mysqli_fetch_assoc($result)) {
    $itemClasses[] = $row;
}

$uomList = [];
$result = mysqli_query($conn, "SELECT uom_id, uom_name FROM uom ORDER BY uom_name");
while ($row = mysqli_fetch_assoc($result)) {
    $uomList[] = $row;
}

$itemCategories = [];
$result = mysqli_query($conn, "SELECT item_category_id, item_category_name FROM item_category ORDER BY item_category_name");
while ($row = mysqli_fetch_assoc($result)) {
    $itemCategories[] = $row;
}

$outlets = [];
$result = mysqli_query($conn, "SELECT outlet_id, outlet_name FROM outlet ORDER BY outlet_name");
while ($row = mysqli_fetch_assoc($result)) {
    $outlets[] = $row;
}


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
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Master Item Registration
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
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_number" placeholder="Item Number" type="text"
                                        name="input_item_number" required />
                                </div>

                                <!-- Item Description -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_description">
                                        Item Description
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_description" placeholder="Item Description" type="text"
                                        name="input_item_description" required />
                                </div>
                                <!-- Item Class -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_class">
                                        Item Class
                                    </label>
                                    <select
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_class" name="input_item_class" required>

                                        <option value="" disabled selected hidden>Select Item Class</option>
                                        <?php foreach ($itemClasses as $classRow): ?>
                                        <option value="<?= htmlspecialchars($classRow['itemclass_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($classRow['itemclass_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- UOM -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_uom">
                                        UOM (Unit of Measurement)
                                    </label>
                                    <select
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_uom" name="input_uom" required>

                                        <option value="" disabled selected hidden>Select Base UOM</option>
                                        <?php foreach ($uomList as $uomRow): ?>
                                        <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($uomRow['uom_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>


                                <!-- Purchase UoM -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_purchase_uom">
                                        Purchase UoM
                                    </label>
                                    <select
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_purchase_uom" name="input_purchase_uom" required>

                                        <option value="" disabled selected hidden>Select Purchase UOM</option>
                                        <?php foreach ($uomList as $uomRow): ?>
                                        <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($uomRow['uom_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Qty UOM -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_uom">
                                        Qty UOM
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_uom" placeholder="Qty UOM" type="text" name="input_qty_uom"
                                        required />
                                </div>

                                <!-- Standard Cost -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_standard_cost">
                                        Standard Cost
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_standard_cost" placeholder="Standard Cost" type="text"
                                        name="input_standard_cost" required />
                                </div>

                                <!-- Current Cost -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_current_cost">
                                        Current Cost
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_current_cost" placeholder="Current Cost" type="text"
                                        name="input_current_cost" required />
                                </div>

                                <!-- Price List -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_price_list">
                                        Price List
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_price_list" placeholder="Price List" type="text"
                                        name="input_price_list" required />
                                </div>

                                <!-- Item Category -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_category">
                                        Item Category
                                    </label>
                                    <select
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer"
                                        id="input_item_category" name="input_item_category" required>

                                        <option value="" disabled selected hidden>Select Item Category</option>
                                        <?php foreach ($itemCategories as $categoryRow): ?>
                                        <option value="<?= htmlspecialchars($categoryRow['item_category_id']) ?>"
                                            class="text-slate-700">
                                            <?= htmlspecialchars($categoryRow['item_category_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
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
                                        <?php foreach ($outlets as $outletRow): ?>
                                        <option value="<?= htmlspecialchars($outletRow['outlet_id']) ?>"
                                            class="text-slate-700"><?= htmlspecialchars($outletRow['outlet_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-span-1 md:col-span-2 flex justify-end mt-2">
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addMasterItem">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Item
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
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">Inventory_2</span>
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
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Number
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Description
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Class
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Base UOM
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Purchasing UOM
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Purchasing UOM
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Standard Cost
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Current Cost
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Price List
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Category
                                </th>
                                <th
                                    class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Outlet Name
                                </th>
                                <th
                                    class="px-stack-lg text-end py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <!-- Contoh implementasi untuk Body -->
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($getMasterItem)) {
                                echo '<tr class="border-b border-outline-variant">';
                                echo '<td class="hidden item-id">' . htmlspecialchars($row['item_id']) . '</td>';
                                echo '<td class="hidden item-class-id">' . htmlspecialchars($row['itemclass_id']) . '</td>';
                                echo '<td class="hidden base-uom-id">' . htmlspecialchars($row['base_uom_id']) . '</td>';
                                echo '<td class="hidden purchase-uom-id">' . htmlspecialchars($row['purch_uom_id']) . '</td>';
                                echo '<td class="hidden category-id">' . htmlspecialchars($row['item_category_id']) . '</td>';
                                echo '<td class="hidden outlet-id">' . htmlspecialchars($row['outlet_id']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['item_number']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['item_desc']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['itemclass_name']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['base_uom_name']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['purch_uom_name']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['qty_purch_uom']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['standart_cost']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['current_cost']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['price_list']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['item_category_name']) . '</td>';
                                echo '<td class="align-text-top px-stack-lg py-4 min-w-50 max-w-52">' . htmlspecialchars($row['outlet_name']) . '</td>';
                                echo "<td class='px-stack-lg py-4 text-on-surface-variant text-right flex justify-end gap-2.5'>";
                                echo "<button type='button' class='edit-btn text-primary hover:text-primary/80 cursor-pointer'>";
                                echo "<span class='material-symbols-outlined !text-3xl'>edit</span>";
                                echo "</button>";
                                echo "<button type='button' class='delete-btn text-error hover:text-error/80 cursor-pointer'>";
                                echo "<span class='material-symbols-outlined !text-3xl'>delete</span>";
                                echo "</button>";
                                echo "</td>";
                                echo '</tr>';
                            }
                            ?>

                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination/Footer -->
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
    class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[rgba(0,0,0,0.4)] backdrop-blur-[2px]">
    <div
        class="w-full max-w-4xl overflow-hidden rounded-xl border border-outline-variant bg-surface-container-lowest shadow-xl">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-outline-variant bg-slate-50 px-6 py-4">
            <h3 class="flex items-center gap-2 text-[20px] font-bold text-primary">
                <span class="material-symbols-outlined">edit</span>
                Edit Master Item
            </h3>
            <button class="close-modal text-on-surface-variant transition hover:text-primary cursor-pointer">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Body -->
        <form method="post" class="space-y-6 p-6">
            <input type="hidden" name="edit_item_id" id="edit_item_id" />
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
                <div class="flex flex-col gap-1">
                    <label for="edit_item_number"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Number</label>
                    <input id="edit_item_number" name="edit_item_number" type="text" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_item_description"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Description</label>
                    <input id="edit_item_description" name="edit_item_description" type="text" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_item_class"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Class</label>
                    <select id="edit_item_class" name="edit_item_class" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Item Class</option>
                        <?php foreach ($itemClasses as $classRow): ?>
                        <option value="<?= htmlspecialchars($classRow['itemclass_id']) ?>">
                            <?= htmlspecialchars($classRow['itemclass_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_base_uom"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Base
                        UOM</label>
                    <select id="edit_base_uom" name="edit_base_uom" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Base UOM</option>
                        <?php foreach ($uomList as $uomRow): ?>
                        <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>">
                            <?= htmlspecialchars($uomRow['uom_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_purchase_uom"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Purchase
                        UOM</label>
                    <select id="edit_purchase_uom" name="edit_purchase_uom" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Purchase UOM</option>
                        <?php foreach ($uomList as $uomRow): ?>
                        <option value="<?= htmlspecialchars($uomRow['uom_id']) ?>">
                            <?= htmlspecialchars($uomRow['uom_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_qty_uom"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Qty
                        UOM</label>
                    <input id="edit_qty_uom" name="edit_qty_uom" type="number" min="1" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_standard_cost"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Standard
                        Cost</label>
                    <input id="edit_standard_cost" name="edit_standard_cost" type="text" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_current_cost"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Current
                        Cost</label>
                    <input id="edit_current_cost" name="edit_current_cost" type="text" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_price_list"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Price
                        List</label>
                    <input id="edit_price_list" name="edit_price_list" type="text" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none" />
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_item_category"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Item
                        Category</label>
                    <select id="edit_item_category" name="edit_item_category" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Item Category</option>
                        <?php foreach ($itemCategories as $categoryRow): ?>
                        <option value="<?= htmlspecialchars($categoryRow['item_category_id']) ?>">
                            <?= htmlspecialchars($categoryRow['item_category_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label for="edit_outlet"
                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">Outlet</label>
                    <select id="edit_outlet" name="edit_outlet" required
                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all bg-white outline-none text-slate-700 invalid:text-slate-400 cursor-pointer">
                        <option value="" disabled hidden>Select Outlet</option>
                        <?php foreach ($outlets as $outletRow): ?>
                        <option value="<?= htmlspecialchars($outletRow['outlet_id']) ?>">
                            <?= htmlspecialchars($outletRow['outlet_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-3 pt-2">
                <button type="button"
                    class="cursor-pointer close-modal rounded-lg px-6 py-2 font-semibold text-on-surface-variant transition hover:bg-surface-container-high">
                    Cancel
                </button>
                <button name="editMasterItem" type="submit"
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
                Delete UOM?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete
                <span class="font-bold text-on-surface" id="deleteUomName">UOM Name</span>? This action cannot be undone
                and may affect downstream audit data.
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_item_id" id="delete_item_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteMasterItem">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
const editModal = document.getElementById("editModal");
const deleteModal = document.getElementById("deleteModal");
const deleteItemName = document.getElementById("deleteUomName");
const deleteItemIdInput = document.getElementById("delete_item_id");

const editItemIdInput = document.getElementById("edit_item_id");
const editItemNumberInput = document.getElementById("edit_item_number");
const editItemDescriptionInput = document.getElementById("edit_item_description");
const editItemClassSelect = document.getElementById("edit_item_class");
const editBaseUomSelect = document.getElementById("edit_base_uom");
const editPurchaseUomSelect = document.getElementById("edit_purchase_uom");
const editQtyUomInput = document.getElementById("edit_qty_uom");
const editStandardCostInput = document.getElementById("edit_standard_cost");
const editCurrentCostInput = document.getElementById("edit_current_cost");
const editPriceListInput = document.getElementById("edit_price_list");
const editItemCategorySelect = document.getElementById("edit_item_category");
const editOutletSelect = document.getElementById("edit_outlet");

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
    const itemId = row.querySelector(".item-id").textContent.trim();
    const itemClassId = row.querySelector(".item-class-id").textContent.trim();
    const baseUomId = row.querySelector(".base-uom-id").textContent.trim();
    const purchaseUomId = row.querySelector(".purchase-uom-id").textContent.trim();
    const categoryId = row.querySelector(".category-id").textContent.trim();
    const outletId = row.querySelector(".outlet-id").textContent.trim();
    const itemNumber = row.cells[6].textContent.trim();
    const itemDesc = row.cells[7].textContent.trim();
    const qtyUom = row.cells[11].textContent.trim();
    const standardCost = row.cells[12].textContent.trim();
    const currentCost = row.cells[13].textContent.trim();
    const priceList = row.cells[14].textContent.trim();
    const itemCategoryName = row.cells[15].textContent.trim();
    const outletName = row.cells[16].textContent.trim();

    if (editBtn) {
        editItemIdInput.value = itemId;
        editItemNumberInput.value = itemNumber;
        editItemDescriptionInput.value = itemDesc;
        editItemClassSelect.value = itemClassId;
        editBaseUomSelect.value = baseUomId;
        editPurchaseUomSelect.value = purchaseUomId;
        editQtyUomInput.value = qtyUom;
        editStandardCostInput.value = standardCost;
        editCurrentCostInput.value = currentCost;
        editPriceListInput.value = priceList;
        editItemCategorySelect.value = categoryId;
        editOutletSelect.value = outletId;

        openModal(editModal);
    }

    if (deleteBtn) {
        deleteItemName.textContent = itemNumber;
        deleteItemIdInput.value = itemId;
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