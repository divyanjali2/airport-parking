<?php
    session_start();
    require_once __DIR__ . '/assets/includes/db_connect.php';

    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_role'] ?? '', ['admin', 'gm', 'senior-management'], true)) {
        header('Location: login.php');
        exit;
    }

    try {
        // This audit table is also created by the deletion handler. Keeping the
        // definition here lets the report work before the first deletion occurs.
        $conn->exec("CREATE TABLE IF NOT EXISTS deleted_reservations (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            booking_number VARCHAR(255) NOT NULL,
            deleted_by BIGINT UNSIGNED NOT NULL,
            deleted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            remark TEXT NOT NULL,
            INDEX idx_deleted_reservations_booking_number (booking_number),
            INDEX idx_deleted_reservations_deleted_at (deleted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $stmt = $conn->query("SELECT id, reference_number, name, booking_type,
            start_date, end_date, total_price, total_price_final, extra_services,
            booking_status, vehicle_status, payment_status, is_trashed, is_no_show,
            no_show_reason, remarks, cash_handover, cash_handover_checkin,
            cash_received_status, checkin_received_status, late_fee_amount, created_at, updated_at,
            (SELECT ch.status FROM customer_handling ch WHERE ch.reference_number = reserved_slots.reference_number
                ORDER BY ch.check_in_datetime DESC LIMIT 1) AS customer_status
            FROM reserved_slots ORDER BY start_date DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $checkinHandoverDone = !empty($row['cash_handover_checkin']);
            $checkoutHandoverDone = (int) ($row['cash_handover'] ?? 0) === 1;
            $checkinAccepted = ($row['checkin_received_status'] ?? '') === 'accepted';
            $checkoutAccepted = ($row['cash_received_status'] ?? '') === 'accepted';
            $hasLateFee = (float) ($row['late_fee_amount'] ?? 0) > 0;
            if (($row['customer_status'] ?? '') === 'check_in') {
                $row['cash_finance_status'] = $checkinHandoverDone
                    ? ($checkinAccepted ? 'Accepted by Finance' : 'Cash Handed Over')
                    : 'Pending Cash Handover';
            } elseif ($hasLateFee) {
                $row['cash_finance_status'] = $checkoutHandoverDone
                    ? (($checkoutAccepted && (!$checkinHandoverDone || $checkinAccepted)) ? 'Accepted by Finance' : 'Cash Handed Over')
                    : 'Pending Cash Handover';
            } elseif ($checkinHandoverDone || $checkoutHandoverDone) {
                $row['cash_finance_status'] = (($checkinHandoverDone && $checkinAccepted) || ($checkoutHandoverDone && $checkoutAccepted))
                    ? 'Accepted by Finance' : 'Cash Handed Over';
            } else {
                $row['cash_finance_status'] = 'Pending Cash Handover';
            }
            if ((int) $row['is_no_show'] === 1) {
                $row['report_category'] = 'No Show';
                $row['report_reason'] = $row['no_show_reason'] ?? '';
                $row['report_date'] = $row['updated_at'] ?: $row['start_date'];
            } elseif ((int) $row['is_trashed'] === 1) {
                $row['report_category'] = 'Trashed';
                $row['report_reason'] = $row['remarks'] ?? '';
                $row['report_date'] = $row['updated_at'] ?: $row['start_date'];
            } else {
                $row['report_category'] = 'Active';
                $row['report_reason'] = '';
                $row['report_date'] = $row['start_date'];
            }
        }
        unset($row);

        $deletedStmt = $conn->query("SELECT booking_number, deleted_at, remark
            FROM deleted_reservations ORDER BY deleted_at DESC");
        foreach ($deletedStmt->fetchAll(PDO::FETCH_ASSOC) as $deleted) {
            $rows[] = [
                'reference_number' => $deleted['booking_number'], 'name' => '',
                'booking_type' => '', 'start_date' => '', 'end_date' => '',
                'total_price' => null, 'total_price_final' => null, 'extra_services' => '',
                'booking_status' => 'Deleted', 'vehicle_status' => '', 'payment_status' => '',
                'report_category' => 'Deleted', 'report_reason' => $deleted['remark'],
                'report_date' => $deleted['deleted_at'], 'cash_finance_status' => 'N/A',
            ];
        }
        $bookingStatuses = $vehicleStatuses = $paymentStatuses = [];
        foreach ($rows as $row) {
            $bookingStatus = trim((string) ($row['booking_status'] ?? ''));
            $vehicleStatus = trim((string) ($row['vehicle_status'] ?? ''));
            $paymentStatus = trim((string) ($row['payment_status'] ?? ''));
            if ($bookingStatus !== '' && !in_array($bookingStatus, $bookingStatuses, true)) $bookingStatuses[] = $bookingStatus;
            if ($vehicleStatus !== '' && !in_array($vehicleStatus, $vehicleStatuses, true)) $vehicleStatuses[] = $vehicleStatus;
            if ($paymentStatus !== '' && !in_array($paymentStatus, $paymentStatuses, true)) $paymentStatuses[] = $paymentStatus;
        }
        sort($bookingStatuses, SORT_NATURAL | SORT_FLAG_CASE);
        sort($vehicleStatuses, SORT_NATURAL | SORT_FLAG_CASE);
        sort($paymentStatuses, SORT_NATURAL | SORT_FLAG_CASE);
        $cashFinanceStatuses = ['Accepted by Finance', 'Cash Handed Over', 'Pending Cash Handover'];
    } catch (PDOException $e) {
        http_response_code(500);
        die('<div class="alert alert-danger">Unable to load reports: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</div>');
    }

    function report_extra_services($raw): string {
        if ($raw === null || trim((string) $raw) === '') return 'None';
        $decoded = json_decode((string) $raw, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $parts = [];
            foreach ($decoded as $key => $value) {
                if (is_array($value)) {
                    $name = $value['name'] ?? $value['service'] ?? (is_string($key) ? $key : '');
                    $parts[] = trim((string) $name);
                } elseif (is_string($value) && !is_numeric($key)) {
                    $parts[] = $key . ': ' . $value;
                } elseif (is_string($value)) {
                    $parts[] = $value;
                } elseif ($value) {
                    $parts[] = (string) $key;
                }
            }
            return $parts ? implode(', ', array_filter($parts)) : 'None';
        }
        return (string) $raw;
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Airport Parking | Reports</title>
        <link rel="icon" type="image/png" href="assets/images/footer-logo.png">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/2.1.2/css/dataTables.bootstrap5.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

        <style>
            body { font-family: Cambria, sans-serif; background: #f4f6f8; font-size: 12px; }
            .dashboard-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,.08); padding: 20px; margin: 24px 12px; }
            h2 { color: #0a277d; font-weight: 600; }
            table thead th { background: #000 !important; color: #fff !important; white-space: nowrap; }
            .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        </style>
    </head>
    <body>
        <div class="d-flex">
            <?php include __DIR__ . '/assets/includes/sidebar.php'; ?>
            <main class="flex-grow-1">
                <div class="container-fluid">
                    <section class="dashboard-card">
                        <h2 class="text-center mb-4">Reservations Report</h2>
                        <div class="d-flex flex-wrap align-items-end justify-content-end gap-3 mb-3">
                            <div>
                                <label for="periodFilter" class="form-label">Date range</label>
                                <select id="periodFilter" class="form-select">
                                    <option value="all">All dates</option>
                                    <option value="today">Today</option>
                                    <option value="month">This month</option>
                                    <option value="year">This year</option>
                                    <option value="custom">Custom range</option>
                                </select>
                            </div>
                            <div class="custom-date d-none">
                                <label for="dateFrom" class="form-label">From</label>
                                <input type="date" id="dateFrom" class="form-control">
                            </div>
                            <div class="custom-date d-none">
                                <label for="dateTo" class="form-label">To</label>
                                <input type="date" id="dateTo" class="form-control">
                            </div>
                            <div>
                                <label for="categoryFilter" class="form-label">Record type</label>
                                <select id="categoryFilter" class="form-select">
                                    <option value="Active" selected>Active</option><option>No Show</option><option>Trashed</option><option>Deleted</option><option value="">All</option>
                                </select>
                            </div>
                            <div>
                                <label for="statusFilter" class="form-label">Booking status</label>
                                <select id="statusFilter" class="form-select">
                                    <option value="">All</option><?php foreach ($bookingStatuses as $value): ?><option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(ucfirst($value), ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label for="cashFinanceFilter" class="form-label">Cash / Finance</label>
                                <select id="cashFinanceFilter" class="form-select">
                                    <option value="">All</option><?php foreach ($cashFinanceStatuses as $value): ?><option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <button id="clearFilters" class="btn btn-outline-secondary">Clear</button>
                            <button id="exportExcel" class="btn btn-success"><i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Report</button>
                        </div>
                        <div class="table-responsive">
                            <table id="reportsTable" class="table table-bordered table-striped table-hover align-middle w-100">
                                <thead>
                                    <tr>
                                        <th>Report Date</th>
                                        <th>Reference</th>
                                        <th>Customer</th>
                                        <th>Booking Type</th>
                                        <th>Start</th>
                                        <th>End</th>
                                        <th>Total Price (LKR)</th>
                                        <th>Extra Services</th>
                                        <th>Booking Status</th>
                                        <th>Cash / Finance Status</th>
                                        <th>Record Type</th>
                                        <th>Reason / Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($rows as $row):
                                    $total = $row['total_price_final'] ?? null;
                                    if ($total === null || $total === '') $total = $row['total_price'] ?? null;
                                    $escape = static fn($value) => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
                                    $category = $row['report_category'] ?? 'Active';
                                    $bookingStatus = $row['booking_status'] ?? '';
                                ?>
                                    <tr>
                                        <td data-order="<?= $escape($row['report_date'] ?? '') ?>">
                                            <?= $escape(!empty($row['report_date']) ? date('Y-m-d H:i', strtotime($row['report_date'])) : '') ?>
                                        </td>
                                        <td><?= $escape($row['reference_number'] ?? '') ?></td>
                                        <td><?= $escape($row['name'] ?? '') ?></td>
                                        <td><?= $escape($row['booking_type'] ?? '') ?></td>
                                        <td data-order="<?= $escape($row['start_date'] ?? '') ?>">
                                            <?= $escape(!empty($row['start_date']) ? date('Y-m-d H:i', strtotime($row['start_date'])) : '') ?>
                                        </td>
                                        <td data-order="<?= $escape($row['end_date'] ?? '') ?>">
                                            <?= $escape(!empty($row['end_date']) ? date('Y-m-d H:i', strtotime($row['end_date'])) : '') ?>
                                        </td>
                                        <td data-order="<?= $total !== null ? (float) $total : '' ?>">
                                            <?= $total !== null ? number_format((float) $total, 2) : 'N/A' ?>
                                        </td>
                                        <td><?= $escape(report_extra_services($row['extra_services'] ?? '')) ?></td>
                                        <td><?= $escape($bookingStatus) ?></td>
                                        <td><?= $escape($row['cash_finance_status'] ?? 'Pending Cash Handover') ?></td>
                                        <td><?= $escape($category) ?></td>
                                        <td><?= $escape($row['report_reason'] ?? '') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </main>
        </div>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/2.1.2/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.1.2/js/dataTables.bootstrap5.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        <script>
            $(function () {
                const table = $('#reportsTable').DataTable({
                    pageLength: 50, lengthMenu: [10, 25, 50, 100],
                    order: [[0, 'desc']],
                    columnDefs: [{ targets: [10, 11], visible: false, searchable: true }],
                    initComplete: function () { this.api().column(10).search('^Active$', true, false).draw(); },
                    buttons: [{
                        extend: 'excelHtml5', className: 'd-none', text: 'Export styled Excel',
                        filename: 'airport-parking-reservations-report',
                        title: 'Airport Parking Reservations Report',
                        messageTop: function () {
                            let total = 0;
                            table.rows({ search: 'applied' }).every(function () {
                                const amount = Number(this.node().cells[6]?.getAttribute('data-order'));
                                if (Number.isFinite(amount)) total += amount;
                            });
                            return `Generated ${new Date().toLocaleDateString()} | ${table.rows({ search: 'applied' }).count()} records | Total price: LKR ${total.toFixed(2)}`;
                        },
                        exportOptions: { columns: function (index) { return index !== 11; }, modifier: { search: 'applied' } },
                        customize: function (xlsx) {
                            const sheet = xlsx.xl.worksheets['sheet1.xml'];
                            const styles = xlsx.xl['styles.xml'];
                            const $styles = $(styles);
                            const $fonts = $styles.find('fonts');
                            const $fills = $styles.find('fills');
                            const $xfs = $styles.find('cellXfs');
                            const fontId = Number($fonts.attr('count'));
                            const fillId = Number($fills.attr('count'));
                            const headerStyleId = Number($xfs.attr('count'));
                            const priceStyleId = headerStyleId + 1;
                            const totalStyleId = headerStyleId + 2;
                            const titleStyleId = headerStyleId + 3;
                            const summaryStyleId = headerStyleId + 4;

                            $fonts.append('<font><b/><color rgb="FFFFFFFF"/><sz val="11"/><name val="Calibri"/></font>');
                            $fonts.append('<font><b/><color rgb="FF0A277D"/><sz val="11"/><name val="Calibri"/></font>');
                            $fonts.append('<font><b/><color rgb="FFFFFFFF"/><sz val="16"/><name val="Calibri"/></font>');
                            $fonts.append('<font><b/><color rgb="FF0A277D"/><sz val="10"/><name val="Calibri"/></font>');
                            $fonts.attr('count', fontId + 4);
                            $fills.append('<fill><patternFill patternType="solid"><fgColor rgb="FF0A277D"/><bgColor indexed="64"/></patternFill></fill>');
                            $fills.append('<fill><patternFill patternType="solid"><fgColor rgb="FFEAF0FA"/><bgColor indexed="64"/></patternFill></fill>');
                            $fills.attr('count', fillId + 2);
                            $xfs.append(`<xf numFmtId="0" fontId="${fontId}" fillId="${fillId}" borderId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`);
                            $xfs.append(`<xf numFmtId="4" fontId="0" fillId="${fillId + 1}" borderId="0" applyNumberFormat="1" applyFill="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>`);
                            $xfs.append(`<xf numFmtId="4" fontId="${fontId + 1}" fillId="${fillId + 1}" borderId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>`);
                            $xfs.append(`<xf numFmtId="0" fontId="${fontId + 2}" fillId="${fillId}" borderId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`);
                            $xfs.append(`<xf numFmtId="0" fontId="${fontId + 3}" fillId="${fillId + 1}" borderId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>`);
                            $xfs.attr('count', summaryStyleId + 1);

                            const $sheet = $(sheet);
                            const $rows = $sheet.find('sheetData row');
                            const titleRow = $rows.filter(function () { return Number($(this).attr('r')) === 1; });
                            titleRow.attr('ht', '30').attr('customHeight', '1').find('c').attr('s', titleStyleId);
                            const summaryRow = $rows.filter(function () { return Number($(this).attr('r')) === 2; });
                            summaryRow.attr('ht', '22').attr('customHeight', '1').find('c').attr('s', summaryStyleId);
                            const headerRow = $rows.filter(function () { return Number($(this).attr('r')) === 3; });
                            headerRow.attr('ht', '24').attr('customHeight', '1').find('c').attr('s', headerStyleId);
                            $rows.filter(function () { return Number($(this).attr('r')) > 3; })
                                .find('c[r^="G"]')
                                .attr('s', priceStyleId);

                            let total = 0;
                            table.rows({ search: 'applied' }).every(function () {
                                const amount = Number(this.node().cells[6]?.getAttribute('data-order'));
                                if (Number.isFinite(amount)) total += amount;
                            });
                            const lastRow = Math.max(...$rows.map(function () { return Number($(this).attr('r')) || 0; }).get());
                            const totalRowNumber = lastRow + 2;
                            const totalRow = `<row r="${totalRowNumber}"><c r="A${totalRowNumber}" t="inlineStr" s="${totalStyleId}"><is><t>TOTAL PRICE (LKR)</t></is></c><c r="G${totalRowNumber}" s="${totalStyleId}"><v>${total.toFixed(2)}</v></c></row>`;
                            $sheet.find('sheetData').append(totalRow);
                        }
                    }]
                });

                function dateOnly(value) { return value ? new Date(value + 'T00:00:00') : null; }
                $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                    if (settings.nTable.id !== 'reportsTable') return true;
                    const row = table.row(dataIndex).node();
                    const reportDate = (row.cells[0].getAttribute('data-order') || '').slice(0, 10);
                    const d = dateOnly(reportDate);
                    if (!d) return false;
                    const period = $('#periodFilter').val();
                    const now = new Date(); now.setHours(0, 0, 0, 0);
                    const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
                    if (period === 'today' && reportDate !== today) return false;
                    if (period === 'month' && (d.getFullYear() !== now.getFullYear() || d.getMonth() !== now.getMonth())) return false;
                    if (period === 'year' && d.getFullYear() !== now.getFullYear()) return false;
                    if (period === 'custom') {
                        const from = $('#dateFrom').val(), to = $('#dateTo').val();
                        if (from && reportDate < from) return false;
                        if (to && reportDate > to) return false;
                    }
                    return true;
                });

                $('#periodFilter').on('change', function () {
                    $('.custom-date').toggleClass('d-none', this.value !== 'custom');
                    table.draw();
                });
                $('#dateFrom, #dateTo').on('change', () => table.draw());
                $('#categoryFilter').on('change', function () {
                    const value = this.value;
                    table.column(10).search(value ? `^${$.fn.dataTable.util.escapeRegex(value)}$` : '', true, false).draw();
                });
                $('#statusFilter').on('change', function () {
                    table.column(8).search(this.value, false, false).draw();
                });
                $('#cashFinanceFilter').on('change', function () {
                    table.column(9).search(this.value, false, false).draw();
                });
                $('#exportExcel').on('click', () => table.button('.buttons-excel').trigger());
                $('#clearFilters').on('click', function () {
                    $('#periodFilter').val('all'); $('#dateFrom, #dateTo').val('');
                    $('#categoryFilter').val('Active'); $('#statusFilter, #cashFinanceFilter').val('');
                    $('.custom-date').addClass('d-none'); table.search('');
                    table.column(8).search('');
                    table.column(9).search('');
                    table.column(10).search('^Active$', true, false);
                    table.draw();
                });
            });
        </script>
    </body>
</html>
