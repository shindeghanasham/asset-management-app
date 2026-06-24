<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> — <?= APP_NAME ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            background: #fff;
        }

        .pdf-header {
            background: #1a2035;
            color: #fff;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .pdf-header h1 {
            font-size: 16px;
            font-weight: 700;
        }

        .pdf-header .meta {
            text-align: right;
            font-size: 10px;
            opacity: .8;
        }

        .pdf-header .company {
            font-size: 12px;
            font-weight: 600;
            opacity: .9;
        }

        .pdf-body {
            padding: 0 30px 30px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }

        .summary-box {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
        }

        .summary-box .val {
            font-size: 20px;
            font-weight: 700;
            color: #1a2035;
        }

        .summary-box .lbl {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: .5px;
            margin-top: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        thead {
            background: #1a2035;
            color: #fff;
        }

        thead th {
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        tbody tr:nth-child(even) {
            background: #f8f9ff;
        }

        tbody td {
            padding: 6px 6px;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: 600;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .badge-primary {
            background: #cce5ff;
            color: #004085;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .badge-secondary {
            background: #e2e3e5;
            color: #383d41;
        }

        .badge-dark {
            background: #d6d8d9;
            color: #1b1e21;
        }

        .pdf-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            font-size: 9px;
            color: #999;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }

            .pdf-header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            thead {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <!-- Print Button (hidden on print) -->
    <div class="no-print" style="background:#fff3cd;padding:10px 30px;display:flex;align-items:center;justify-content:space-between;">
        <span style="font-size:12px;font-weight:600;">📄 PDF Preview — Use your browser's print dialog to save as PDF</span>
        <button onclick="window.print()" style="background:#1a2035;color:#fff;border:none;padding:6px 16px;border-radius:4px;cursor:pointer;font-size:11px;">
            🖨 Print / Save PDF
        </button>
    </div>

    <!-- PDF Header -->
    <div class="pdf-header">
        <div>
            <div class="company">📦 Stock Tally Services</div>
            <h1><?= htmlspecialchars($title) ?></h1>
        </div>
        <div class="meta">
            <div>Generated: <?= date('d M Y, h:i A') ?></div>
            <div>Total Records: <?= count($rows) ?></div>
            <?php if (isset($from) && $from): ?>
                <div>Period: <?= htmlspecialchars(formatDate($from)) ?> – <?= htmlspecialchars(formatDate($to ?? date('Y-m-d'))) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="pdf-body">

        <?php if ($type === 'devices' || !isset($type)): ?>
            <!-- Device Report -->
            <?php
            $byStatus = [];
            foreach ($rows as $r) {
                $byStatus[$r['status']] = ($byStatus[$r['status']] ?? 0) + 1;
            }
            ?>
            <div class="summary-grid">
                <div class="summary-box">
                    <div class="val"><?= count($rows) ?></div>
                    <div class="lbl">Total</div>
                </div>
                <div class="summary-box">
                    <div class="val" style="color:#00b894"><?= $byStatus['available'] ?? 0 ?></div>
                    <div class="lbl">Available</div>
                </div>
                <div class="summary-box">
                    <div class="val" style="color:#4f75ff"><?= $byStatus['assigned'] ?? 0 ?></div>
                    <div class="lbl">Assigned</div>
                </div>
                <div class="summary-box">
                    <div class="val" style="color:#e74c3c"><?= $byStatus['damaged'] ?? 0 ?></div>
                    <div class="lbl">Damaged</div>
                </div>
                <div class="summary-box">
                    <div class="val" style="color:#666"><?= $byStatus['lost'] ?? 0 ?></div>
                    <div class="lbl">Lost</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Asset Tag</th>
                        <th>Type</th>
                        <th>Brand / Model</th>
                        <th>Serial No.</th>
                        <th>Status</th>
                        <th>Purchase Date</th>
                        <th>Warranty Expiry</th>
                        <th>Assigned To</th>
                        <th>Assigned Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['asset_tag']) ?></strong></td>
                            <td><?= htmlspecialchars($row['device_type']) ?></td>
                            <td><?= htmlspecialchars($row['brand']) ?> <?= htmlspecialchars($row['model']) ?></td>
                            <td><?= htmlspecialchars($row['serial_number']) ?></td>
                            <td>
                                <?php
                                $badgeMap = ['available' => 'success', 'assigned' => 'primary', 'damaged' => 'danger', 'lost' => 'dark', 'maintenance' => 'warning'];
                                $bc = $badgeMap[$row['status']] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $bc ?>"><?= ucfirst($row['status']) ?></span>
                            </td>
                            <td><?= formatDate($row['purchase_date']) ?></td>
                            <td><?= formatDate($row['warranty_expiry']) ?></td>
                            <td><?= htmlspecialchars($row['assigned_to'] ?? '—') ?></td>
                            <td><?= formatDate($row['assigned_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php else: ?>
            <!-- Assignment Report -->
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Asset Tag</th>
                        <th>Type</th>
                        <th>Brand / Model</th>
                        <th>Supervisor</th>
                        <th>Emp ID</th>
                        <th>Department</th>
                        <th>Assigned By</th>
                        <th>Assigned Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['asset_tag']) ?></strong></td>
                            <td><?= htmlspecialchars($row['device_type']) ?></td>
                            <td><?= htmlspecialchars($row['brand']) ?> <?= htmlspecialchars($row['model']) ?></td>
                            <td><?= htmlspecialchars($row['supervisor_name']) ?></td>
                            <td><?= htmlspecialchars($row['employee_id'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($row['assigned_by']) ?></td>
                            <td><?= formatDateTime($row['assigned_date']) ?></td>
                            <td><?= $row['actual_return_date'] ? formatDateTime($row['actual_return_date']) : '—' ?></td>
                            <td>
                                <?php
                                $badgeMap = ['pending' => 'warning', 'confirmed' => 'success', 'return_requested' => 'info', 'returned' => 'secondary', 'damaged' => 'danger', 'lost' => 'dark'];
                                $bc = $badgeMap[$row['status']] ?? 'secondary';
                                ?>
                                <span class="badge badge-<?= $bc ?>"><?= ucwords(str_replace('_', ' ', $row['status'])) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="pdf-footer">
            <?= APP_NAME ?> &nbsp;|&nbsp; Generated on <?= date('d M Y H:i:s') ?> &nbsp;|&nbsp; Confidential
        </div>
    </div>

</body>

</html>