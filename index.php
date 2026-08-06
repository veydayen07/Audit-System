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
                <a data-module="recipe"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=recipe">
                    <span class="material-symbols-outlined">library_books</span>
                    Recipe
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
                <a data-module="about"
                    class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors"
                    href="?page=about">
                    <span class="material-symbols-outlined">info</span>
                    About us
                </a>
            </li>
        </ul>
        <div class="mt-auto pt-stack-md border-t border-outline-variant/30 flex flex-col gap-unit">
            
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
               
            </div>
            <div class="flex items-center gap-stack-lg">
                <nav class="hidden lg:flex gap-stack-lg">
                    <a data-header-link="dashboard"
                        class="header-link text-on-surface-variant font-body-sm text-body-sm hover:text-primary transition-all"
                        href="?page=dashboard">Dashboard</a>
                    <a data-header-link="about"
                        class="header-link text-on-surface-variant font-body-sm text-body-sm hover:text-primary transition-all"
                        href="?page=about">About us</a>
                </nav>
                <div class="flex items-center gap-stack-sm">
                    
                  
                    
                </div>
            </div>
        </header>

        <div class="main pt-10 pb-4" id="main-content">

            <div
                class="flex-1 overflow-y-auto   p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-on-surface-variant">
                <?php
                $pages = [
                    'dashboard' => './page/dashboard.php',
                    'reports' => './page/dashboard.php',
                    'masterItem' => './page/masterItem.php',
                    'itemCategory' => './page/itemCategory.php',
                    'item_category' => './page/itemCategory.php',
                    'itemClass' => './page/itemClass.php',
                    'outlets' => './page/outlets.php',
                    'outlet' => './page/outlets.php',
                    'uom' => './page/uom.php',
                    'receiving' => './page/receiving.php',
                    'movement' => './page/movement.php',
                    'soh' => './page/soh.php',
                    'recipe' => './page/recipe.php',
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