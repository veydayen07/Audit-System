<?php
require_once 'auth.php';
ob_start();
?>

<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Audit System</title>
    <!-- <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/icons/bootstrap-icons-1.13.1/bootstrap-icons.min.css"> -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <link rel="stylesheet" href="./assets/css/toastify.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link rel="stylesheet" href="./assets/css/flatpickr.min.css">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flowbite-datepicker/dist/css/datepicker.min.css"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="./assets/js/datepicker-full.min.js"></script>
</head>

<body class="bg-background text-on-background font-body-md text-body-md antialiased min-h-screen overflow-y-auto flex">
    <!-- SideNavBar -->
    <nav
        class="fixed  w-64 left-0 top-0  bg-surface-container-low shadow-sm flex flex-col h-screen py-gutter px-stack-md z-40  md:flex">
        <div class="mb-gutter flex items-center gap-stack-md">
            <img class="w-10 h-10 rounded-lg shadow-sm object-cover"
                data-alt="A minimalist, modern corporate logo for an enterprise audit system, featuring clean geometric shapes in deep primary blue and soft slate. The design is sleek, trustworthy, and scalable, placed on a pure white background with subtle volumetric lighting to emphasize professional precision."
                src="./assets/img/logo.svg" />
            <div>
                <h1 class="font-h2 text-h2 text-primary font-bold tracking-tight">Audit System</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Enterprise Compliance</p>
            </div>
        </div>
        <ul class="flex-1 flex flex-col gap-unit overflow-y-auto pr-2" style="scrollbar-width: thin;">
            <li>
                <a data-module="dashboard"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-primary font-bold border-r-4 border-primary hover:bg-secondary-container transition-colors opacity-80"
                    href="?page=dashboard">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
                    Dashboard
                </a>
            </li>
            <li>
                <button
                    class="w-full flex items-center justify-between px-stack-sm py-stack-sm rounded hover:bg-secondary-container transition-colors text-secondary group cursor-pointer"
                    onclick="toggleDropdown('masterDataDropdown', this)">
                    <div class="flex items-center gap-stack-sm ">
                        <span class="material-symbols-outlined" data-icon="database">database</span>
                        <span class="font-body-md text-body-md">Master Data</span>
                    </div>
                    <span class="material-symbols-outlined text-[20px] transition-transform duration-200"
                        data-icon="expand_more">expand_more</span>
                </button>
                <ul class="dropdown-content pl-9 mt-1 space-y-1" id="masterDataDropdown">
                    <li>
                        <a data-module="masterItem"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="?page=masterItem">Master Items</a>
                    </li>
                    <li>
                        <a data-module="itemCategory"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="?page=itemCategory">Item Category</a>
                    </li>
                    <li>
                        <a data-module="itemClass"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="?page=itemClass">Item Class</a>
                    </li>
                    <li>
                        <a data-module="outlets"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="?page=outlets">Outlets</a>
                    </li>
                    <li>
                        <a data-module="uom"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="?page=uom">Unit of Measure</a>
                    </li>
                </ul>
            </li>
            <li>
                <a data-module="receiving"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=receiving">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    Receiving
                </a>
            </li>
            <li>
                <a data-module="movement"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=movement">
                    <span class="material-symbols-outlined">sync_alt</span>
                    Movement
                </a>
            </li>
            <li>
                <a data-module="soh"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=soh">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Stock on Hand
                </a>
            </li>
            <li>
                <a data-module="audit"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=audit">
                    <span class="material-symbols-outlined">fact_check</span>
                    Audit
                </a>
            </li>
            <li>
                <a data-module="sales"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=sales">
                    <span class="material-symbols-outlined">account_balance</span>
                    Sales
                </a>
            </li>
            <li>
                <a data-module="dataUsage"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=dataUsage">
                    <span class="material-symbols-outlined">data_table</span>
                    Data Usage
                </a>
            </li>
            <li>
                <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=about">
                    <span class="material-symbols-outlined">info</span>
                    About us
                </a>
            </li>
        </ul>
        <div class="mt-auto pt-stack-md border-t border-outline-variant/30 flex flex-col gap-unit">
            <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                href="?page=settings">
                <span class="material-symbols-outlined">settings</span>
                Settings
            </a>
            <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                href="?page=support">
                <span class="material-symbols-outlined">help</span>
                Support
            </a>
            <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-error hover:bg-error-container/20 transition-colors"
                href="logout.php">
                <span class="material-symbols-outlined">logout</span>
                Logout
            </a>
        </div>
    </nav>
    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col md:ml-64 relative h-screen">
        <!-- TopNavBar -->
        <header
            class="fixed top-0 right-0 w-full md:w-[calc(100%-16rem)]  bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center px-margin-desktop h-16 shadow-sm z-100">
            <div class="flex items-center gap-gutter">
                <h2 class="font-h2 text-h2 text-primary font-bold md:hidden">AuditSystem</h2>
                <div class="relative hidden sm:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none w-64 transition-all"
                        placeholder="Search audits, data..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-stack-lg">
                <nav class="hidden lg:flex gap-stack-lg">
                    <a class="text-primary border-b-2 border-primary pb-1 font-body-sm text-body-sm hover:text-primary transition-all scale-95 duration-150"
                        href="?page=dashboard">Dashboard</a>
                    <a class="text-on-surface-variant font-body-sm text-body-sm hover:text-primary transition-all"
                        href="?page=about">About us</a>
                </nav>
                <div class="flex items-center gap-stack-sm">
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full"></span>
                    </button>
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors relative">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                    <button class="ml-stack-sm">
                        <img class="w-8 h-8 rounded-full border border-outline-variant object-cover shadow-sm"
                            data-alt="A professional headshot of a corporate auditor, sharply dressed in a dark blazer, set against a clean, bright minimalist background. The lighting is soft and even, typical of high-end enterprise profile avatars, conveying trust and competence."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFvRpHXKuCI5V-mqotG55QddkyKp0i0_fJHqwurGvKcRmvUm7AxoFdF7Kcb36iSHall0sicllbaGRkQ1H-9_77By9IeKHNSpXfgWfShvZaPK4mkl_bbsXLSNMB08YL3J2oVlVkDtfss3-LZs-9yG6j0If5FgM8jYr-qI2pZ--GbUwuY9iWo1cCsq6yJ1wf53_7gqJkg2UyH2J2fmPBRBhUlmINVBkniValvrTKWRIpbcn6MZd5N3wDmQ" />
                    </button>
                </div>
            </div>
        </header>

        <div class="main pt-10 pb-4" id="main-content">

            <div
                class="flex-1 overflow-y-auto   p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-on-surface-variant">
                <?php
                $pages = [
                    'dashboard' => './page/dashboard.php',
                    'masterItem' => './page/masterItem.php',
                    'itemCategory' => './page/itemCategory.php',
                    'itemClass' => './page/itemClass.php',
                    'outlets' => './page/outlets.php',
                    'uom' => './page/uom.php',
                    'receiving' => './page/receiving.php',
                    'movement' => './page/movement.php',
                    'soh' => './page/soh.php',
                    'audit' => './page/audit.php',
                    'dataUsage' => './page/dataUsage.php',
                    'sales' => './page/sales.php',
                    'settings' => './page/settings.php',
                    'support' => './page/support.php',
                    'about' => './page/about-us/index.php',
                ];

                $biodataPages = [
                    'dayen' => './page/about-us/veydayen/index.php',
                    'chandra' => './page/about-us/chandra/index.php',
                    'akbar' => './page/about-us/akbar/biodata.php',
                    'wisdom' => './page/about-us/Wisdom/biodata.php',
                    'theresa' => './page/about-us/theresa/biodata.php',
                    'dewa' => './page/about-us/Dewanto/HOME.php',
                ];

                $pagekey = $_GET['page'] ?? 'dashboard';
                $nama = $_GET['nama'] ?? '';

                if ($pagekey === 'about' && !empty($nama)) {
                    if (array_key_exists($nama, $biodataPages) && file_exists($biodataPages[$nama])) {
                        include $biodataPages[$nama];
                    } else {
                        echo "<h1>Biodata tidak ditemukan</h1>";
                    }
                } elseif (array_key_exists($pagekey, $pages)) {
                    include $pages[$pagekey];
                } else {
                    echo "<h1>Page not found</h1>";
                }
                ?>
            </div>
        </div>
    </div>

    <script src="./assets/js/module.js"></script>
    <script src="./assets/js/toastify.min.js"></script>
    <script src="./assets/js/index.js"></script>
</body>

</html>

<?php
ob_end_flush();
?>