<?php
/**
 * Export Outlet to PDF using mPDF
 * URL params: search (optional filter string)
 */

ob_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../connection.php';

$search    = isset($_GET['search']) ? trim($_GET['search']) : '';
$searchEsc = mysqli_real_escape_string($conn, $search);

$whereClause = '';
if (!empty($searchEsc)) {
    $whereClause = "WHERE outlet_name LIKE '%{$searchEsc}%' OR outlet_id LIKE '%{$searchEsc}%'";
}

$result = dbQuery(
    $conn,
    "SELECT outlet_id, outlet_name, created_at
     FROM outlet
     {$whereClause}
     ORDER BY outlet_id DESC"
);

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

$generatedAt = date('d F Y, H:i:s');
$totalItems  = count($rows);
$filterText  = !empty($search) ? htmlspecialchars($search) : '—';

// ── Build HTML ───────────────────────────────────────────────────────────────
$tableRows = '';
$no = 1;
foreach ($rows as $r) {
    $bg = ($no % 2 === 0) ? '#F8FAFC' : '#FFFFFF';
    $createdAt = !empty($r['created_at']) ? date('d M Y, H:i', strtotime($r['created_at'])) : '—';
    $tableRows .= '<tr style="background:' . $bg . ';">';
    $tableRows .= '<td style="text-align:center;">'  . $no++ . '</td>';
    $tableRows .= '<td style="text-align:center;">'  . htmlspecialchars($r['outlet_id'])   . '</td>';
    $tableRows .= '<td>'                             . htmlspecialchars($r['outlet_name'])  . '</td>';
    $tableRows .= '<td style="text-align:center;">'  . $createdAt . '</td>';
    $tableRows .= '</tr>';
}

if (empty($tableRows)) {
    $tableRows = '<tr><td colspan="4" style="text-align:center;color:#94A3B8;font-style:italic;padding:20px;">No records found.</td></tr>';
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
        font-size: 9px;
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
        font-size: 20px;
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
        font-size: 8.5px;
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
        font-size: 9px;
    }
    .data-table thead tr {
        background: #0033CC;
        color: #FFFFFF;
    }
    .data-table thead th {
        padding: 8px 10px;
        font-size: 8.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border: 1px solid #2563EB;
        text-align: left;
    }
    .data-table tbody tr {
        border-bottom: 1px solid #E2E8F0;
    }
    .data-table tbody td {
        padding: 7px 10px;
        border: 1px solid #E2E8F0;
        vertical-align: middle;
        line-height: 1.5;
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
        font-size: 8.5px;
        font-weight: 700;
    }

    /* Summary boxes */
    .summary-box {
        background: #F0F9FF;
        border: 1px solid #BAE6FD;
        border-radius: 6px;
        padding: 10px 14px;
        margin-bottom: 12px;
        font-size: 9px;
    }
    .summary-box .sum-label {
        color: #0369A1;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 7.5px;
        letter-spacing: 0.5px;
    }
    .summary-box .sum-value {
        font-size: 18px;
        font-weight: 700;
        color: #0033CC;
    }
</style>
</head>
<body>

<!-- Report Header -->
<div class="report-header">
    <div class="report-title">&#127970; Outlet Report</div>
    <div class="report-subtitle">Audit System &mdash; Outlet Data Export</div>
</div>

<!-- Meta Info -->
<table class="meta-grid">
    <tr>
        <td><span class="label">Generated On</span><br><span class="value">{$generatedAt}</span></td>
        <td><span class="label">Total Records</span><br><span class="badge">{$totalItems} outlets</span></td>
        <td><span class="label">Search Filter</span><br><span class="value">{$filterText}</span></td>
        <td><span class="label">Report Type</span><br><span class="value">Outlet Listing</span></td>
    </tr>
</table>

<hr class="divider">

<!-- Data Table -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width:5%; text-align:center;">#</th>
            <th style="width:10%; text-align:center;">Outlet ID</th>
            <th style="width:60%;">Outlet Name</th>
            <th style="width:25%; text-align:center;">Created Date</th>
        </tr>
    </thead>
    <tbody>
        {$tableRows}
    </tbody>
</table>

<!-- Footer -->
<div class="report-footer">
    This document is system-generated from the Audit System &mdash; Outlet module. &copy; {$generatedAt}
</div>

</body>
</html>
HTML;

// ── Render PDF ───────────────────────────────────────────────────────────────
ob_end_clean();

$mpdf = new \Mpdf\Mpdf([
    'mode'          => 'utf-8',
    'format'        => 'A4',            // Portrait – table is narrow
    'margin_top'    => 10,
    'margin_bottom' => 10,
    'margin_left'   => 15,
    'margin_right'  => 15,
    'tempDir'       => sys_get_temp_dir(),
]);

$mpdf->SetTitle('Outlet Report');
$mpdf->SetAuthor('Audit System');
$mpdf->SetCreator('Audit System PDF Generator');

$mpdf->WriteHTML($html);

$filename = 'Outlet_Report_' . date('Ymd_His') . '.pdf';
$mpdf->Output($filename, \Mpdf\Output\Destination::DOWNLOAD);
exit;
