/**
 * module.js
 * Reusable JavaScript utility functions for the Audit System.
 * Loaded globally via index.php before page-specific inline scripts.
 */

// ─────────────────────────────────────────────
// MODAL HELPERS
// ─────────────────────────────────────────────

/**
 * Buka modal: hapus class 'hidden', tambah class 'flex', kunci scroll body.
 *
 * @param {HTMLElement} modal - Elemen modal yang akan dibuka.
 */
function openModal(modal) {
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

/**
 * Tutup modal: hapus class 'flex', tambah class 'hidden', buka scroll body.
 *
 * @param {HTMLElement} modal - Elemen modal yang akan ditutup.
 */
function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('flex');
    modal.classList.add('hidden');
    
    // Buka scroll body jika semua modal sudah tertutup
    var openModals = document.querySelectorAll('.fixed.flex');
    if (openModals.length <= 1) {
        document.body.classList.remove('overflow-hidden');
    }
}

/**
 * Tutup semua modal dalam array atau semua modal yang terbuka di halaman.
 *
 * @param {HTMLElement[]} [modals] - Array elemen modal yang akan ditutup.
 */
function closeAllModals(modals) {
    if (Array.isArray(modals)) {
        modals.forEach(function (modal) {
            closeModal(modal);
        });
    } else {
        document.querySelectorAll('.fixed').forEach(function (modal) {
            closeModal(modal);
        });
    }
}

/**
 * Pasang event listener pada semua tombol '.close-modal' untuk menutup modal.
 *
 * @param {HTMLElement[]} [modals] - Array elemen modal yang akan ditutup.
 */
function setupCloseModalButtons(modals) {
    document.querySelectorAll('.close-modal').forEach(function (button) {
        button.addEventListener('click', function (e) {
            if (e) e.preventDefault();
            var parentModal = button.closest('.fixed');
            if (parentModal) {
                closeModal(parentModal);
            }
            if (modals) {
                closeAllModals(modals);
            }
        });
    });
}

/**
 * Pasang event listener keyboard: tekan Escape untuk menutup semua modal.
 *
 * @param {HTMLElement[]} [modals] - Array elemen modal yang akan ditutup.
 */
function setupEscapeKey(modals) {
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' || event.key === 'Esc') {
            if (modals) {
                closeAllModals(modals);
            }
            document.querySelectorAll('.fixed').forEach(function (modal) {
                closeModal(modal);
            });
        }
    });
}

// ─────────────────────────────────────────────
// GLOBAL EVENT LISTENERS (AUTOMATIC)
// ─────────────────────────────────────────────

// 1. Automatic Click Handler: Klik tombol .close-modal otomatis menutup modal
document.addEventListener('click', function (e) {
    var closeBtn = e.target.closest('.close-modal');
    if (closeBtn) {
        e.preventDefault();
        var modal = closeBtn.closest('.fixed');
        if (modal) {
            closeModal(modal);
        } else {
            document.querySelectorAll('.fixed').forEach(function (m) {
                closeModal(m);
            });
        }
    }
});

// 2. Automatic Keydown Handler: Tekan tombol ESC otomatis menutup modal apapun yang terbuka
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' || e.key === 'Esc') {
        document.querySelectorAll('.fixed').forEach(function (modal) {
            if (!modal.classList.contains('hidden')) {
                closeModal(modal);
            }
        });
    }
});

// ─────────────────────────────────────────────
// ITEM AUTOFILL HELPERS
// ─────────────────────────────────────────────

/**
 * Cari item dari array berdasarkan item_id.
 *
 * @param {Object[]} items  - Array item dari server (PHP JSON encode).
 * @param {string|number} itemId - ID item yang dicari.
 * @returns {Object|undefined} Item yang ditemukan, atau undefined.
 */
function findItemById(items, itemId) {
    if (!Array.isArray(items)) return undefined;
    return items.find(function (item) {
        return String(item.item_id) === String(itemId);
    });
}

/**
 * Auto-isi field description dan UoM berdasarkan item yang dipilih.
 * Jika item tidak ditemukan, kosongkan kedua field.
 *
 * @param {Object[]}        items   - Array data item.
 * @param {string|number}   itemId  - ID item terpilih.
 * @param {HTMLInputElement} descEl  - Input element untuk item description.
 * @param {HTMLInputElement} uomEl   - Input element untuk UoM.
 */
function autofillItemFields(items, itemId, descEl, uomEl) {
    var selectedItem = findItemById(items, itemId);
    if (descEl) descEl.value = selectedItem ? selectedItem.item_desc : '';
    if (uomEl)  uomEl.value  = selectedItem ? selectedItem.base_uom_name : '';
}
