<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Audit System</title>
    <!-- <link rel="stylesheet" href="./assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/icons/bootstrap-icons-1.13.1/bootstrap-icons.min.css"> -->
    <link rel="stylesheet" href="./assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-background text-on-background font-body-md text-body-md antialiased h-screen overflow-hidden flex">
    <!-- SideNavBar -->
    <nav class="fixed h-full w-64 left-0 top-0 bg-surface bg-surface-container-low shadow-sm flex flex-col h-screen py-gutter px-stack-md z-40 hidden md:flex">
        <div class="mb-gutter flex items-center gap-stack-md">
            <img class="w-10 h-10 rounded-lg shadow-sm object-cover" data-alt="A minimalist, modern corporate logo for an enterprise audit system, featuring clean geometric shapes in deep primary blue and soft slate. The design is sleek, trustworthy, and scalable, placed on a pure white background with subtle volumetric lighting to emphasize professional precision." src="./assets/img/logo.svg" />
            <div>
                <h1 class="font-h2 text-h2 text-primary font-bold tracking-tight">Audit System</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Enterprise Compliance</p>
            </div>
        </div>
        <ul class="flex-1 flex flex-col gap-unit overflow-y-auto pr-2" style="scrollbar-width: thin;">
            <li>
                <a data-module="dashboard" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-primary font-bold border-r-4 border-primary hover:bg-secondary-container transition-colors opacity-80" href="#dashboard">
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
                    <span
                        class="material-symbols-outlined text-[20px] transition-transform duration-200"
                        data-icon="expand_more">expand_more</span>
                </button>
                <ul
                    class="dropdown-content pl-9 mt-1 space-y-1"
                    id="masterDataDropdown">
                    <li>
                        <a data-module="masterItem"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="#masterItem">Master Items</a>
                    </li>
                    <li>
                        <a data-module="itemCategory"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="#itemCategory">Item Category</a>
                    </li>
                    <li>
                        <a data-module="itemClass"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="#itemClass">Item Class</a>
                    </li>
                    <li>
                        <a data-module="outlets"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="#outlets">Outlets</a>
                    </li>
                    <li>
                        <a data-module="uom"
                            class="sidebar-link block py-1 text-body-sm text-on-surface-variant hover:text-primary transition-colors"
                            href="#uom">Unit of Measure</a>
                    </li>
                </ul>
            </li>
            <li>
                <a data-module="transaction" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#transaction">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    Transaction
                </a>
            </li>
            <li>
                <a data-module="movement" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#movement">
                    <span class="material-symbols-outlined">sync_alt</span>
                    Movement
                </a>
            </li>
            <li>
                <a data-module="soh" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#soh">
                    <span class="material-symbols-outlined">inventory_2</span>
                    Stock on Hand
                </a>
            </li>
            <li>
                <a data-module="audit" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#audit">
                    <span class="material-symbols-outlined">fact_check</span>
                    Audit
                </a>
            </li>
            <li>
                <a data-module="endBalance" class="sidebar-link flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#endBalance">
                    <span class="material-symbols-outlined">account_balance</span>
                    End Balance
                </a>
            </li>
            <li>
                <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#">
                    <span class="material-symbols-outlined">assessment</span>
                    Reports
                </a>
            </li>
        </ul>
        <div class="mt-auto pt-stack-md border-t border-outline-variant/30 flex flex-col gap-unit">
            <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#">
                <span class="material-symbols-outlined">settings</span>
                Settings
            </a>
            <a class="flex items-center gap-stack-sm p-stack-sm rounded-lg text-secondary hover:bg-secondary-container transition-colors" href="#">
                <span class="material-symbols-outlined">help</span>
                Support
            </a>
        </div>
    </nav>
    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col md:ml-64 relative h-screen">
        <!-- TopNavBar -->
        <header class="fixed top-0 right-0 w-full md:w-[calc(100%-16rem)] z-50 bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center px-margin-desktop h-16 shadow-sm">
            <div class="flex items-center gap-gutter">
                <h2 class="font-h2 text-h2 text-primary font-bold md:hidden">AuditPro</h2>
                <div class="relative hidden sm:block">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input class="pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-lg text-body-sm focus:border-primary focus:ring-1 focus:ring-primary outline-none w-64 transition-all" placeholder="Search audits, data..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-stack-lg">
                <nav class="hidden lg:flex gap-stack-lg">
                    <a class="text-primary border-b-2 border-primary pb-1 font-body-sm text-body-sm hover:text-primary transition-all scale-95 duration-150" href="#">Dashboard</a>
                    <a class="text-on-surface-variant font-body-sm text-body-sm hover:text-primary transition-all" href="#">Reports</a>
                </nav>
                <div class="flex items-center gap-stack-sm">
                    <button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-error rounded-full"></span>
                    </button>
                    <button class="p-2 text-on-surface-variant hover:bg-surface-container-low rounded-full transition-colors relative">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                    <button class="ml-stack-sm">
                        <img class="w-8 h-8 rounded-full border border-outline-variant object-cover shadow-sm" data-alt="A professional headshot of a corporate auditor, sharply dressed in a dark blazer, set against a clean, bright minimalist background. The lighting is soft and even, typical of high-end enterprise profile avatars, conveying trust and competence." src="https://lh3.googleusercontent.com/aida-public/AB6AXuCFvRpHXKuCI5V-mqotG55QddkyKp0i0_fJHqwurGvKcRmvUm7AxoFdF7Kcb36iSHall0sicllbaGRkQ1H-9_77By9IeKHNSpXfgWfShvZaPK4mkl_bbsXLSNMB08YL3J2oVlVkDtfss3-LZs-9yG6j0If5FgM8jYr-qI2pZ--GbUwuY9iWo1cCsq6yJ1wf53_7gqJkg2UyH2J2fmPBRBhUlmINVBkniValvrTKWRIpbcn6MZd5N3wDmQ" />
                    </button>
                </div>
            </div>
        </header>

        <div class="main pt-16 pb-4" id="main-content">
            <div class="flex-1 overflow-y-auto mt-16  p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-on-surface-variant">
                Loading...
            </div>
        </div>
    </div>

    <script>
        function setActiveSidebar(moduleName) {
            document.querySelectorAll('.sidebar-link').forEach(link => {
                const isActive = link.dataset.module === moduleName;
                link.classList.toggle('text-primary', isActive);
                link.classList.toggle('font-bold', isActive);
                link.classList.toggle('border-r-4', isActive);
                link.classList.toggle('border-primary', isActive);
                link.classList.toggle('text-secondary', !isActive);
                if (isActive) {
                    link.classList.remove('opacity-80');
                } else {
                    link.classList.add('opacity-80');
                }
            });
        }

        function renderMainContent(html) {
            const container = document.getElementById('main-content');
            container.innerHTML = html;
        }

        async function loadModule(moduleName) {
            renderMainContent('<div class="flex-1 overflow-y-auto mt-16 p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-on-surface-variant">Loading...</div>');
            try {
                const response = await fetch(`${moduleName}.php`, {
                    cache: 'no-store'
                });
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }
                const html = await response.text();
                renderMainContent(html);
                if (moduleName === 'dashboard') {
                    initDashboardChart();
                }
            } catch (error) {
                renderMainContent(`<div class="flex-1 overflow-y-auto mt-16 p-margin-mobile md:p-margin-desktop bg-surface-bright flex items-center justify-center text-error">Tidak bisa memuat halaman. ${error.message}</div>`);
            }
        }

        function getCurrentModule() {
            return window.location.hash.replace('#', '') || 'dashboard';
        }

        function loadCurrentRoute() {
            const moduleName = getCurrentModule();
            setActiveSidebar(moduleName);
            loadModule(moduleName);
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault();
                    const moduleName = this.dataset.module;
                    if (!moduleName) return;
                    if (getCurrentModule() === moduleName) return;
                    window.location.hash = moduleName;
                });
            });

            window.addEventListener('hashchange', loadCurrentRoute);
            loadCurrentRoute();
        });

        function initDashboardChart() {
            const canvas = document.getElementById('auditChart');
            if (!canvas || !window.Chart) return;
            const ctx = canvas.getContext('2d');
            const primaryColor = '#00288e';
            const secondaryColor = '#b7c8e1';
            const gridColor = '#f2f4f6';
            const textColor = '#444653';
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [{
                            label: 'Completed Audits',
                            data: [45, 52, 48, 61, 59, 72],
                            borderColor: primaryColor,
                            backgroundColor: 'rgba(0, 40, 142, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: primaryColor,
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Identified Issues',
                            data: [12, 19, 15, 8, 11, 5],
                            borderColor: secondaryColor,
                            borderWidth: 2,
                            borderDash: [5, 5],
                            tension: 0.4,
                            fill: false,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: secondaryColor,
                            pointBorderWidth: 2,
                            pointRadius: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                color: textColor,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 12
                                },
                                usePointStyle: true,
                                boxWidth: 8
                            }
                        },
                        tooltip: {
                            backgroundColor: '#2d3133',
                            titleFont: {
                                family: "'Inter', sans-serif",
                                size: 13
                            },
                            bodyFont: {
                                family: "'Inter', sans-serif",
                                size: 12
                            },
                            padding: 12,
                            cornerRadius: 4,
                            displayColors: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: gridColor,
                                drawBorder: false,
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 11
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false,
                            },
                            ticks: {
                                color: textColor,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 11
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                }
            });
        }

        function toggleDropdown(id, button) {
            const content = document.getElementById(id);
            const icon = button.querySelector('[data-icon="expand_more"]');

            // Close other dropdowns
            const allDropdowns = document.querySelectorAll(".dropdown-content");
            allDropdowns.forEach((dropdown) => {
                if (dropdown.id !== id) {
                    dropdown.classList.remove("show");
                    const btn = dropdown.previousElementSibling;
                    if (btn && btn.querySelector('[data-icon="expand_more"]')) {
                        btn
                            .querySelector('[data-icon="expand_more"]')
                            .classList.remove("rotate-180");
                    }
                }
            });

            // Toggle current dropdown
            const isShown = content.classList.toggle("show");
            if (icon) {
                icon.classList.toggle("rotate-180", isShown);
            }
        }
    </script>
</body>

</html>