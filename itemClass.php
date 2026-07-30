<?php
include 'connection.php';
$queryGetClass = mysqli_query($conn, "SELECT * FROM item_class");
if (isset($_POST['addClass'])) {
    // echo "Form submitted!";
    $itemclass_name = $_POST['inputClass'];

    $query = mysqli_query(
        $conn,
        "INSERT INTO item_class (itemclass_name)
         VALUES ('$itemclass_name')"
    );

    if ($query) {
        $currentPage = isset($_GET['page']) ? $_GET['page'] : 'itemClass';
        header("Location: ?page=$currentPage&status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

if (isset($_POST['editClass'])) {
    $itemclass_id = $_POST['edit_class_id'];
    $itemclass_name = $_POST['edit_class_name'];

    $query = mysqli_query(
        $conn,
        "UPDATE item_class SET itemclass_name='$itemclass_name' WHERE itemclass_id='$itemclass_id'"
    );

    if ($query) {
        $currentPage = isset($_GET['page']) ? $_GET['page'] : 'itemClass';
        header("Location: ?page=$currentPage&status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    // echo "<script>alert('Edit functionality is currently disabled for safety reasons.');</script>";
}

if (isset($_POST['deleteClass'])) {
    $itemclass_id = $_POST['delete_class_id'];

    $query = mysqli_query(
        $conn,
        "DELETE FROM item_class WHERE itemclass_id='$itemclass_id'"
    );

    if ($query) {
        $currentPage = isset($_GET['page']) ? $_GET['page'] : 'itemClass';
        header("Location: ?page=$currentPage&status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    // echo "<script>alert('Delete functionality is currently disabled for safety reasons.');</script>";
}


?>

<main class="flex-1 flex flex-col overflow-hidden">
    <!-- TopNavBar -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-dim w-full h-16 flex justify-between items-center px-margin-desktop sticky top-0 z-50 shadow-sm dark:shadow-none">
        <div class="flex items-center gap-stack-md">
            <button class="md:hidden text-primary">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <nav
                class="flex items-center text-on-surface-variant text-body-sm gap-2">
                <span class="hover:text-primary cursor-pointer transition-colors">Master Administration</span>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="text-primary font-bold">Item Class</span>
            </nav>
        </div>
        <div class="flex items-center gap-gutter">
            <div class="relative hidden lg:block">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-body-md">search</span>
                <input
                    class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-body-sm w-64 focus:ring-2 focus:ring-primary transition-all"
                    placeholder="Quick search..."
                    type="text" />
            </div>
            <div class="flex items-center gap-stack-md">
                <button
                    class="text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-all">
                    <span
                        class="material-symbols-outlined"
                        data-icon="notifications">notifications</span>
                </button>
                <button
                    class="text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-all">
                    <span class="material-symbols-outlined" data-icon="settings">settings</span>
                </button>
            </div>
        </div>
    </header>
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
                    class="px-stack-lg py-stack-md border-b border-outline-variant flex items-center justify-between bg-slate-50">
                    <h3
                        class="font-h2 text-body-lg font-bold text-primary flex items-center gap-2">
                        <span
                            class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1">inventory</span>
                        Existing Classes
                    </h3>
                    <!-- <div class="flex items-center gap-2">
                        <button
                            class="flex items-center gap-1 text-on-surface-variant hover:text-primary font-label-caps text-label-caps transition-colors">
                            <span class="material-symbols-outlined text-sm">filter_list</span>
                            FILTER
                        </button>
                        <span class="text-outline-variant px-1">|</span>
                        <button
                            class="flex items-center gap-1 text-on-surface-variant hover:text-primary font-label-caps text-label-caps transition-colors">
                            <span class="material-symbols-outlined text-sm">download</span>
                            EXPORT
                        </button>
                    </div> -->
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

                            <?php

                            // Fetch data from the database and populate the table
                            while ($row = mysqli_fetch_assoc($queryGetClass)) {
                                echo "<tr>";
                                echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . $row['itemclass_id'] . "</td>";
                                echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . $row['itemclass_name'] . "</td>";
                                echo "<td class='px-stack-lg py-4 text-on-surface-variant'>" . $row['created_at'] . "</td>";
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

                        </tbody>
                    </table>
                </div>
                <!-- Table Pagination/Footer -->
                <div
                    class="table-footer px-stack-lg py-4 flex items-center justify-between border-t border-outline-variant bg-surface-container-low rounded-b-xl">
                    <span class="text-body-sm text-on-surface-variant">Showing 4 of 24 records</span>
                    <div class="flex items-center gap-1">
                        <button
                            class="p-2 rounded hover:bg-white text-on-surface-variant disabled:opacity-30"
                            disabled="">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button
                            class="w-8 h-8 rounded bg-primary text-white font-bold text-xs">
                            1
                        </button>
                        <button
                            class="w-8 h-8 rounded hover:bg-white text-on-surface-variant text-xs">
                            2
                        </button>
                        <button
                            class="w-8 h-8 rounded hover:bg-white text-on-surface-variant text-xs">
                            3
                        </button>
                        <button
                            class="p-2 rounded hover:bg-white text-on-surface-variant">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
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

    document.querySelector("#itemTable tbody").addEventListener("click", function(e) {

        const editBtn = e.target.closest(".edit-btn");
        const deleteBtn = e.target.closest(".delete-btn");

        if (!editBtn && !deleteBtn) return;

        const row = e.target.closest("tr");

        if (editBtn) {

            // Ambil data dari row
            const classId = row.cells[0].textContent.trim();
            const className = row.cells[1].textContent.trim();

            console.log(classId);
            console.log(className);

            // Nanti isi input modal di sini

            openModal(editModal);
            editClassNameInput.value = className;
            editClassIdInput.value = classId;
        }

        if (deleteBtn) {

            const className = row.cells[1].textContent.trim();
            const classId = row.cells[0].textContent.trim();

            deleteClassName.textContent = className;
            deleteClassIdInput.value = classId;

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