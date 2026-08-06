<?php
/**
 * Export Master Item to PDF using mPDF
 * URL params: search (optional filter string)
 */

// Start output buffering to prevent any accidental output before PDF headers
ob_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../connection.php';

$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = mysqli_real_escape_string($conn, $search);

$whereClause = '';
if (!empty($searchEsc)) {
    $whereClause = "WHERE m.item_number LIKE '%{$searchEsc}%'
                       OR m.item_desc LIKE '%{$searchEsc}%'
                       OR c.itemclass_name LIKE '%{$searchEsc}%'
                       OR cat.item_category_name LIKE '%{$searchEsc}%'
                       OR o.outlet_name LIKE '%{$searchEsc}%'";
}

$result = dbQuery(
    $conn,
    "SELECT
        m.item_number,
        m.item_desc,
        c.itemclass_name,
        bu.uom_name  AS base_uom_name,
        pu.uom_name  AS purch_uom_name,
        m.qty_purch_uom,
        m.standart_cost,
        m.current_cost,
        m.price_list,
        cat.item_category_name,
        o.outlet_name
    FROM master_item m
    LEFT JOIN item_class     c   ON m.itemclass_id       = c.itemclass_id
    LEFT JOIN uom            bu  ON m.base_uom_id        = bu.uom_id
    LEFT JOIN uom            pu  ON m.purch_uom_id       = pu.uom_id
    LEFT JOIN item_category  cat ON m.item_category_id   = cat.item_category_id
    LEFT JOIN outlet         o   ON m.outlet_id          = o.outlet_id
    {$whereClause}
    ORDER BY m.item_id DESC"
);

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

$generatedAt = date('d F Y, H:i:s');
$totalItems  = count($rows);
$filterText  = !empty($search) ? htmlspecialchars($search) : '—';

// ── Build HTML for mPDF ──────────────────────────────────────────────────────
$tableRows = '';
$no = 1;
foreach ($rows as $r) {
    $bg = ($no % 2 === 0) ? '#F8FAFC' : '#FFFFFF';
    $tableRows .= '<tr style="background:' . $bg . ';">';
    $tableRows .= '<td style="text-align:center;">'  . $no++ . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['item_number'])       . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['item_desc'])         . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['itemclass_name'])    . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['base_uom_name'])     . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['purch_uom_name'])    . '</td>';
    $tableRows .= '<td style="text-align:center;">' . htmlspecialchars($r['qty_purch_uom']) . '</td>';
    $tableRows .= '<td style="text-align:right;">'  . number_format((float)$r['standart_cost'], 2, '.', ',') . '</td>';
    $tableRows .= '<td style="text-align:right;">'  . number_format((float)$r['current_cost'],  2, '.', ',') . '</td>';
    $tableRows .= '<td style="text-align:right;">'  . number_format((float)$r['price_list'],    2, '.', ',') . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['item_category_name']) . '</td>';
    $tableRows .= '<td>' . htmlspecialchars($r['outlet_name'])        . '</td>';
    $tableRows .= '</tr>';
}

if (empty($tableRows)) {
    $tableRows = '<tr><td colspan="12" style="text-align:center;color:#94A3B8;font-style:italic;padding:20px;">No records found.</td></tr>';
}

$html = <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'DejaVu Sans', Arial, sans-serif;
        font-size: 8.5px;
        color: #1E293B;
    }

    /* ── Report Header ── */
    .report-header {
        background: linear-gradient(135deg, #0033CC 0%, #1A56DB 100%);
        color: #FFFFFF;
        padding: 18px 22px 14px 22px;
        margin-bottom: 14px;
        border-radius: 6px;
    }
    .report-title {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }
    .report-subtitle {
        font-size: 9px;
        opacity: 0.85;
    }

    /* ── Meta Info ── */
    .meta-grid {
        width: 100%;
        margin-bottom: 12px;
        border-collapse: collapse;
    }
    .meta-grid td {
        padding: 4px 0;
        font-size: 8px;
        color: #475569;
        width: 25%;
    }
    .meta-grid .label {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748B;
        font-size: 7.5px;
    }
    .meta-grid .value {
        color: #1E293B;
        font-weight: 600;
    }

    /* ── Divider ── */
    .divider {
        border: none;
        border-top: 1.5px solid #E2E8F0;
        margin-bottom: 12px;
    }

    /* ── Data Table ── */
    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 8px;
    }
    .data-table thead tr {
        background: #0033CC;
        color: #FFFFFF;
    }
    .data-table thead th {
        padding: 7px 6px;
        font-size: 7.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border: 1px solid #2563EB;
        text-align: left;
        white-space: nowrap;
    }
    .data-table tbody tr {
        border-bottom: 1px solid #E2E8F0;
    }
    .data-table tbody tr:hover {
        background: #EFF6FF !important;
    }
    .data-table tbody td {
        padding: 5.5px 6px;
        border: 1px solid #E2E8F0;
        vertical-align: top;
        line-height: 1.4;
    }

    /* ── Footer ── */
    .report-footer {
        margin-top: 14px;
        padding-top: 8px;
        border-top: 1px solid #E2E8F0;
        font-size: 7.5px;
        color: #94A3B8;
        text-align: center;
    }

    /* ── Badge ── */
    .badge {
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
        border-radius: 4px;
        padding: 2px 6px;
        font-size: 8px;
        font-weight: 700;
    }
</style>
</head>
<body>

<!-- Report Header -->
<div class="report-header">
    <div class="report-title">&#128230; Master Item Report</div>
    <div class="report-subtitle">Audit System &mdash; Master Item Data Export</div>
</div>

<!-- Meta Info -->
<table class="meta-grid">
    <tr>
        <td><span class="label">Generated On</span><br><span class="value">{$generatedAt}</span></td>
        <td><span class="label">Total Records</span><br><span class="badge">{$totalItems} items</span></td>
        <td><span class="label">Search Filter</span><br><span class="value">{$filterText}</span></td>
        <td><span class="label">Report Type</span><br><span class="value">Master Item Listing</span></td>
    </tr>
</table>

<hr class="divider">

<!-- Data Table -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width:3%; text-align:center;">#</th>
            <th style="width:9%;">Item Number</th>
            <th style="width:14%;">Description</th>
            <th style="width:9%;">Item Class</th>
            <th style="width:7%;">Base UOM</th>
            <th style="width:7%;">Purch. UOM</th>
            <th style="width:5%; text-align:center;">Qty UOM</th>
            <th style="width:8%; text-align:right;">Std. Cost</th>
            <th style="width:8%; text-align:right;">Curr. Cost</th>
            <th style="width:8%; text-align:right;">Price List</th>
            <th style="width:10%;">Category</th>
            <th style="width:12%;">Outlet</th>
        </tr>
    </thead>
    <tbody>
        {$tableRows}
    </tbody>
</table>

<!-- Footer -->
<div class="report-footer">
    This document is system-generated from the Audit System &mdash; Master Item module. &copy; {$generatedAt}
</div>

</body>
</html>
HTML;

// ── Render PDF ───────────────────────────────────────────────────────────────
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode'          => 'utf-8',
    'format'        => 'A4-L',          // Landscape for wide table
    'margin_top'    => 10,
    'margin_bottom' => 10,
    'margin_left'   => 10,
    'margin_right'  => 10,
    'tempDir'       => sys_get_temp_dir(),
]);

$mpdf->SetTitle('Master Item Report');
$mpdf->SetAuthor('Audit System');
$mpdf->SetCreator('Audit System PDF Generator');

$mpdf->WriteHTML($html);

$filename = 'Master_Item_Report_' . date('Ymd_His') . '.pdf';
$mpdf->Output($filename, \Mpdf\Output\Destination::DOWNLOAD);
exit;
