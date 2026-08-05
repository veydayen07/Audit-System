<?php
include 'connection.php';

$getAllReceiving = mysqli_query($conn, "SELECT * FROM receiving ORDER BY receiving_id DESC");

$currentPage = isset($_GET['page']) ? $_GET['page'] : '';

if (isset($_POST['addReceiving'])) {
    $pop_receipt_number = mysqli_real_escape_string($conn, $_POST['pop_receipt_number']);
    $pop_type           = mysqli_real_escape_string($conn, $_POST['pop_type']);
    $receipt_date       = mysqli_real_escape_string($conn, $_POST['receipt_date']);
    $po_number          = mysqli_real_escape_string($conn, $_POST['po_number']);
    $item_number        = mysqli_real_escape_string($conn, $_POST['item_number']);
    $item_description   = mysqli_real_escape_string($conn, $_POST['item_description']);
    $qty_shipped        = mysqli_real_escape_string($conn, $_POST['qty_shipped']);
    $qty_invoiced       = mysqli_real_escape_string($conn, $_POST['qty_invoiced']);
    $u_of_m             = mysqli_real_escape_string($conn, $_POST['u_of_m']);
    $unit_cost          = mysqli_real_escape_string($conn, $_POST['unit_cost']);
    $extended_cost      = floatval($qty_invoiced) * floatval($unit_cost);
    $vendor_id          = mysqli_real_escape_string($conn, $_POST['vendor_id']);
    $vendor_name        = mysqli_real_escape_string($conn, $_POST['vendor_name']);
    $posting_status     = mysqli_real_escape_string($conn, $_POST['posting_status']);
    $posted_user_id     = mysqli_real_escape_string($conn, $_POST['posted_user_id']);
    $item_class_code    = mysqli_real_escape_string($conn, $_POST['item_class_code']);
    $clas_flag          = mysqli_real_escape_string($conn, $_POST['clas_flag']);
    $item_category      = mysqli_real_escape_string($conn, $_POST['item_category']);
    $qty_uom            = mysqli_real_escape_string($conn, $_POST['qty_uom']);
    $outlet             = mysqli_real_escape_string($conn, $_POST['outlet']);
    $qty_return         = mysqli_real_escape_string($conn, $_POST['qty_return']);

    $query = mysqli_query(
        $conn,
        "INSERT INTO receiving (
            pop_receipt_number, pop_type, receipt_date, po_number,
            item_number, item_description, qty_shipped, qty_invoiced,
            u_of_m, unit_cost, extended_cost, vendor_id, vendor_name,
            posting_status, posted_user_id, item_class_code, clas_flag,
            item_category, qty_uom, outlet, qty_return
        ) VALUES (
            '$pop_receipt_number', '$pop_type', '$receipt_date', '$po_number',
            '$item_number', '$item_description', '$qty_shipped', '$qty_invoiced',
            '$u_of_m', '$unit_cost', '$extended_cost', '$vendor_id', '$vendor_name',
            '$posting_status', '$posted_user_id', '$item_class_code', '$clas_flag',
            '$item_category', '$qty_uom', '$outlet', '$qty_return'
        )"
    );

    if ($query) {
        header("Location: ?page=$currentPage&status=success");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['deleteReceiving'])) {
    $receiving_id = mysqli_real_escape_string($conn, $_POST['delete_receiving_id']);

    $query = mysqli_query(
        $conn,
        "DELETE FROM receiving WHERE receiving_id='$receiving_id'"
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
                <h2 class="font-h1 text-h1 text-primary">Receiving</h2>
                <p class="font-body-md text-on-surface-variant mt-unit">
                    Manage Receiving Records
                </p>
            </div>

            <!-- New Receiving Registration Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm overflow-hidden">
                <div class="px-stack-lg py-stack-md border-b border-outline-variant bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">add_circle</span>
                        New Receiving Registration
                    </h3>
                </div>
                <div class="p-stack-lg">
                    <form method="post" action="" class="flex flex-col gap-stack-lg">
                        <div class="w-full space-y-unit px-4">

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">

                                <!-- POP Receipt Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_pop_receipt_number">
                                        POP Receipt Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_pop_receipt_number" placeholder="Enter POP receipt number"
                                        type="text" name="pop_receipt_number" required />
                                </div>

                                <!-- POP Type -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_pop_type">
                                        POP Type
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_pop_type" placeholder="Enter POP type"
                                        type="text" name="pop_type" required />
                                </div>

                                <!-- Receipt Date -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_receipt_date">
                                        Receipt Date
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_receipt_date" type="date" name="receipt_date" required />
                                </div>

                                <!-- PO Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_po_number">
                                        PO Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_po_number" placeholder="Enter PO number"
                                        type="text" name="po_number" required />
                                </div>

                                <!-- Item Number -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_number">
                                        Item Number
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_number" placeholder="Enter item number"
                                        type="text" name="item_number" required />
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
                                        id="input_item_description" placeholder="Enter item description"
                                        type="text" name="item_description" required />
                                </div>

                                <!-- Qty Shipped -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_shipped">
                                        Qty Shipped
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_shipped" placeholder="0" type="number"
                                        step="0.0001" name="qty_shipped" />
                                </div>

                                <!-- Qty Invoiced -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_invoiced">
                                        Qty Invoiced
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_invoiced" placeholder="0" type="number"
                                        step="0.0001" name="qty_invoiced" />
                                </div>

                                <!-- U of M -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_u_of_m">
                                        U of M
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_u_of_m" placeholder="e.g. PCS, KG, BOX"
                                        type="text" name="u_of_m" required />
                                </div>

                                <!-- Unit Cost -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_unit_cost">
                                        Unit Cost
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_unit_cost" placeholder="0.00" type="number"
                                        step="0.01" name="unit_cost" />
                                </div>

                                <!-- Extended Cost (Auto-calculated) -->
                                <div class="flex flex-col gap-1">
                                    <label for="input_extended_cost"
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider">
                                        Extended Cost
                                    </label>
                                    <input id="input_extended_cost" name="extended_cost" type="number"
                                        step="0.01" disabled
                                        placeholder="Auto-fill: qty invoiced x qty Shipped"
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md transition-all placeholder:text-slate-400 outline-none cursor-not-allowed bg-surface-container-low text-on-surface-variant" />
                                </div>

                                <!-- Vendor ID -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_vendor_id">
                                        Vendor ID
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_vendor_id" placeholder="Enter vendor ID"
                                        type="text" name="vendor_id" required />
                                </div>

                                <!-- Vendor Name -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_vendor_name">
                                        Vendor Name
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_vendor_name" placeholder="Enter vendor name"
                                        type="text" name="vendor_name" required />
                                </div>

                                <!-- Posting Status -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_posting_status">
                                        Posting Status
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_posting_status" placeholder="Enter posting status"
                                        type="text" name="posting_status" required />
                                </div>

                                <!-- Posted User ID -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_posted_user_id">
                                        Posted User ID
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_posted_user_id" placeholder="Enter posted user ID"
                                        type="text" name="posted_user_id" required />
                                </div>

                                <!-- Item Class Code -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_class_code">
                                        Item Class Code
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_class_code" placeholder="Enter item class code"
                                        type="text" name="item_class_code" />
                                </div>

                                <!-- Clas Flag -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_clas_flag">
                                        Class Flag
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_clas_flag" placeholder="Enter class flag"
                                        type="text" name="clas_flag" />
                                </div>

                                <!-- Item Category -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_item_category">
                                        Item Category
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_item_category" placeholder="Enter item category"
                                        type="text" name="item_category" />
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
                                        id="input_qty_uom" placeholder="1.0000" type="number"
                                        step="0.0001" name="qty_uom" value="1" />
                                </div>

                                <!-- Outlet -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_outlet">
                                        Outlet
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_outlet" placeholder="Enter outlet"
                                        type="text" name="outlet" required />
                                </div>

                                <!-- Qty Return -->
                                <div class="flex flex-col gap-1">
                                    <label
                                        class="px-2 font-label-caps text-label-caps text-on-surface-variant block uppercase tracking-wider"
                                        for="input_qty_return">
                                        Qty Return
                                    </label>
                                    <input
                                        class="w-full h-11 border border-[#CBD5E1] rounded-lg px-stack-md focus:border-primary focus:ring-1 focus:ring-primary transition-all placeholder:text-slate-400 outline-none"
                                        id="input_qty_return" placeholder="0" type="number"
                                        step="0.0001" name="qty_return" value="0" />
                                </div>

                                <!-- Submit Button -->
                                <div class="col-span-3 flex justify-end mt-2">
                                    <button
                                        class="bg-primary text-on-primary h-11 px-8 rounded-lg font-bold hover:bg-[#001f70] transition-colors flex items-center gap-2 shadow-sm text-nowrap cursor-pointer"
                                        type="submit" name="addReceiving">
                                        <span class="material-symbols-outlined text-sm">add</span>
                                        Add Receiving
                                    </button>
                                </div>
                            </div>

                            <p class="text-[12px] text-on-surface-variant">
                                Helper Text: Extended cost is auto-calculated from Qty Invoiced x Qty Shipped.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Existing Receiving Table Card -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl shadow-sm">
                <div
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3 class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">local_shipping</span>
                        Receiving List
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table id="receivingTable" class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    POP Receipt No.</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    POP Type</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Receipt Date</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    PO Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Number</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Description</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Shipped</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Invoiced</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    U of M</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Unit Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Extended Cost</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Vendor ID</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Vendor Name</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Posting Status</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Posted User</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Class</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Class Flag</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Item Category</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty UOM</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Outlet</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider whitespace-nowrap">
                                    Qty Return</th>
                                <th class="px-stack-lg py-4 font-label-caps text-label-caps text-on-surface-variant uppercase tracking-wider text-right whitespace-nowrap">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <?php while ($row = mysqli_fetch_assoc($getAllReceiving)): ?>
                                <tr data-receiving-id="<?= htmlspecialchars($row['receiving_id']) ?>">
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['pop_receipt_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['pop_type']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['receipt_date']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['po_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_number']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant">
                                        <?= htmlspecialchars($row['item_description']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_shipped']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_invoiced']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['u_of_m']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['unit_cost']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['extended_cost']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['vendor_id']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['vendor_name']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['posting_status']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['posted_user_id']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_class_code']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['clas_flag']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['item_category']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_uom']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars($row['outlet']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant whitespace-nowrap">
                                        <?= htmlspecialchars((string)(float)$row['qty_return']) ?></td>
                                    <td class="px-stack-lg py-4 text-on-surface-variant text-right">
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
                        Keep all receiving entries consistent across outlets and vendors.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-secondary-container/20 border border-secondary/10">
                    <span class="material-symbols-outlined text-secondary mb-2">history</span>
                    <h4 class="font-bold text-secondary mb-1">Audit Trail</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Each receiving record links PO, vendor, and item for full traceability.
                    </p>
                </div>
                <div class="p-stack-lg rounded-xl bg-tertiary-fixed-dim/20 border border-outline-variant">
                    <span class="material-symbols-outlined text-primary mb-2">link</span>
                    <h4 class="font-bold text-primary mb-1">Downstream Impact</h4>
                    <p class="text-body-sm text-on-secondary-container">
                        Accurate receiving values support inventory and audit reporting.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Delete Confirmation Modal -->
<div class="fixed inset-0 z-100 hidden items-center justify-center p-margin-mobile modal-overlay backdrop-blur-[2px]"
    id="deleteReceivingModal">
    <div
        class="bg-surface-container-lowest w-full max-w-sm rounded-xl shadow-xl overflow-hidden border border-outline-variant">
        <div class="p-stack-lg flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-error-container rounded-full flex items-center justify-center mb-stack-lg">
                <span class="material-symbols-outlined text-error text-4xl">warning</span>
            </div>
            <h3 class="font-h2 text-body-lg font-bold text-on-surface mb-2">
                Delete Receiving Record?
            </h3>
            <p class="text-on-surface-variant text-body-sm">
                Are you sure you want to delete this receiving record?
                <span class="font-bold text-on-surface" id="deleteReceivingLabel"></span>
            </p>
        </div>
        <form method="post"
            class="px-stack-lg py-4 bg-slate-50 flex justify-center gap-stack-md border-t border-outline-variant">
            <input type="hidden" name="delete_receiving_id" id="delete_receiving_id" />
            <button
                class="cursor-pointer close-modal px-6 py-2 rounded-lg font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors"
                type="button">
                Cancel
            </button>
            <button
                class="cursor-pointer bg-error text-on-error px-8 py-2 rounded-lg font-bold hover:opacity-90 transition-opacity shadow-sm"
                type="submit" name="deleteReceiving">
                Delete
            </button>
        </form>
    </div>
</div>

<script>
    const deleteReceivingModal = document.getElementById("deleteReceivingModal");
    const deleteReceivingLabel = document.getElementById("deleteReceivingLabel");
    const deleteReceivingIdInput = document.getElementById("delete_receiving_id");
    const receivingTableBody = document.querySelector("#receivingTable tbody");

    const qtyShippedInput = document.getElementById("input_qty_shipped");
    const unitCostInput = document.getElementById("input_unit_cost");
    const extendedCostInput = document.getElementById("input_extended_cost");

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

    function recalculateExtendedCost() {
        const qty = parseFloat(qtyShippedInput.value) || 0;
        const cost = parseFloat(unitCostInput.value) || 0;
        extendedCostInput.value = (qty * cost).toFixed(2);
    }

    qtyShippedInput.addEventListener("input", recalculateExtendedCost);
    unitCostInput.addEventListener("input", recalculateExtendedCost);

    receivingTableBody.addEventListener("click", function(e) {
        const deleteBtn = e.target.closest(".delete-btn");
        if (!deleteBtn) return;

        const row = e.target.closest("tr");
        const receivingId = row.dataset.receivingId;
        const popReceiptNo = row.cells[0].textContent.trim();

        deleteReceivingIdInput.value = receivingId;
        deleteReceivingLabel.textContent = `#${receivingId} - ${popReceiptNo}`;
        openModal(deleteReceivingModal);
    });

    document.querySelectorAll(".close-modal").forEach(button => {
        button.addEventListener("click", function() {
            closeModal(deleteReceivingModal);
        });
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            closeModal(deleteReceivingModal);
        }
    });
</script>