<?php
    session_start();
    require_once __DIR__ . '/assets/includes/db_connect.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }

    try {
        $stmt = $conn->query("
            SELECT
                rs.id,
                rs.reference_number,
                rs.slot_number,
                rs.vehicle_type,
                rs.flight_number,
                rs.start_date,
                rs.end_date,
                rs.total_price,
                rs.pdf_path,
                rs.name AS customer_name,
                rs.email,
                rs.booking_type,
                rs.whatsapp_number,
                rs.confirmed_by,
                rs.total_price_final,
                rs.booking_status,

                pr.receipt_path

            FROM reserved_slots rs

            LEFT JOIN payment_receipts pr
                ON pr.reserved_slot_id = rs.id

            WHERE rs.is_trashed = 0
            AND rs.is_no_show = 0
            AND rs.cash_handover = 0
           

            ORDER BY rs.created_at DESC
        ");

        $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

        /*
         * Cash Handover Modal Data
         * Only customer_handling records that are still check_in.
         * Match customer_handling.reference_number with reserved_slots.reference_number
         * and show reserved_slots.total_price as price.
         */


    } catch (PDOException $e) {
        die('<div style="color:red;">Database error: ' . $e->getMessage() . '</div>');
    }

    try {
        $cashStmt = $conn->query("
            SELECT
                ch.id AS customer_handling_id,
                ch.reference_number,
                ch.check_in_datetime,
                ch.check_in_by_name,
                ch.check_out_datetime,
                ch.check_out_by_name,
                ch.status,

                rs.id AS reserved_slot_id,
                rs.name AS customer_name,
                rs.whatsapp_number,
                rs.total_price,
                rs.total_price_final,

                CASE
                    WHEN ch.status = 'check_out'
                        AND rs.total_price_final IS NOT NULL
                        AND rs.total_price_final != rs.total_price
                    THEN rs.total_price_final - rs.total_price
                    ELSE rs.total_price
                END AS cash_collected

            FROM customer_handling ch
            INNER JOIN reserved_slots rs
                ON rs.reference_number = ch.reference_number

            WHERE
                (
                    ch.status = 'check_in'
                    OR (
                        ch.status = 'check_out'
                        AND rs.total_price_final IS NOT NULL
                        AND rs.total_price_final != rs.total_price
                    )
                )
                AND rs.is_trashed = 0
                AND rs.is_no_show = 0
                AND rs.booking_status = 'confirmed'

                AND rs.cash_handover = 0

            ORDER BY ch.check_in_datetime DESC
        ");

        $cashHandovers = $cashStmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die('<div style="color:red;">Database error: ' . htmlspecialchars($e->getMessage()) . '</div>');
    }

    $totalPendingCash = array_sum(array_column($cashHandovers, 'cash_collected'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Airport Parking | Reservations Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="assets/images/footer-logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.2/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">

    <style>
        body { font-family: "Cambria", sans-serif; background-color: #f4f6f8; font-size: 12px; }
        .container { max-width: max-content; }
        .dashboard-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); padding: 20px; margin-top: 40px; }
        h2 { color: #0a277d; font-weight: 600; margin-bottom: 20px; }
        table thead { background-color: #000 !important; color: #fff !important; }
        table thead tr th { background-color: #000; color: #fff; }
        .dataTables_wrapper .dataTables_filter input { border-radius: 8px; border: 1px solid #ccc; padding: 4px 8px; }
        .dataTables_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #ccc; }
        #redirectMessage { margin-top: 15px; font-weight: 600; color: #dc3545; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include __DIR__ . '/assets/includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-grow-1">
            <div class="container-fluid">
                <div class="card dashboard-card">
                    <!-- <div class="d-flex justify-content-end">
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#cashHandoverModal">
                            <i class="bi bi-cash-coin me-1"></i> Cash Handover
                        </button>
                    </div> -->
                    
                    <h2 class="text-center fw-bold">🚘 Booking Dashboard</h2>
                    <div id="redirectMessage" class="text-center"></div>
                    <div class="mb-3 d-flex align-items-end gap-3 justify-content-end">

                        <div>
                            <label for="bookingStatusFilter" class="form-label">Filter by Status:</label>
                            <select id="bookingStatusFilter" class="form-select w-auto">
                                <option value="">All</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div>
                            <label for="bookingTypeFilter" class="form-label">Filter by Booking Type:</label>
                            <select id="bookingTypeFilter" class="form-select w-auto">
                                <option value="">All</option>
                                <option value="direct booking">Direct Booking</option>
                                <option value="website">Website</option>
                            </select>
                        </div>
                        <div>
                            <label for="commonDateFilter" class="form-label">Filter by Date:</label>
                            <input type="date" id="commonDateFilter" class="form-control" style="width:160px;">
                        </div>
                        <div class="align-self-end">
                            <button id="clearDateFilter" class="btn btn-danger">Clear</button>
                        </div>
                        <div class="align-self-end">
                            <button id="exportCSV" class="btn btn-info">Export CSV</button>
                        </div>
                        <div class="align-self-end">
                            <button id="bulkDeleteBookings" class="btn btn-danger" type="button" disabled>
                                <i class="bi bi-trash"></i> Delete selected (<span id="selectedBookingCount">0</span>)
                            </button>
                        </div>
                        <?php if (!empty($_SESSION['user_role']) && strtolower($_SESSION['user_role']) === 'admin'): ?>
                            <div class="align-self-end">
                                <button id="openBalanceSheet" class="btn btn-secondary" style="display:none;">
                                    Balance Sheet
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="table-responsive">
                        <table id="bookingsTable" class="table table-bordered table-striped align-middle">
                           <thead>
                                <tr class="table-dark">
                                    <th><input type="checkbox" id="selectAllBookings" aria-label="Select all bookings on this page"></th>
                                    <th>#</th>
                                    <th>Booking Type</th>
                                    <th>Reference No</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th>Total Price</th>
                                    <th>Booking Status</th>
                                    <th>Invoice</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookings as $i => $b): ?>
                                    <tr>
                                        <td>
                                            <?php if (strtolower($b['booking_status']) === 'pending'): ?>
                                                <input type="checkbox" class="booking-select" value="<?= (int) $b['id'] ?>" data-reference="<?= htmlspecialchars($b['reference_number'], ENT_QUOTES, 'UTF-8') ?>" aria-label="Select reservation <?= htmlspecialchars($b['reference_number'], ENT_QUOTES, 'UTF-8') ?>">
                                            <?php else: ?>
                                                <span class="text-muted" title="Only pending bookings can be deleted">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= ucfirst(htmlspecialchars($b['booking_type'])) ?></td>
                                        <td><?= htmlspecialchars($b['reference_number']) ?></td>
                                        <td><?= htmlspecialchars($b['customer_name']) ?></td>
                                        <td data-order="<?= $b['start_date'] ?>">
                                            <?= date('d M Y', strtotime($b['start_date'])) ?> - <?= date('d M Y', strtotime($b['end_date'])) ?>
                                        </td>
                                        <td><?= number_format(!empty($b['total_price_final']) ? $b['total_price_final'] : $b['total_price'], 2) ?></td>  
                                        <td>
                                            <?php
                                                $status = strtolower($b['booking_status']);

                                                $textClass = match ($status) {
                                                    'confirmed' => 'text-success',
                                                    'pending'   => 'text-primary',
                                                    default     => 'text-secondary',
                                                };
                                            ?>

                                            <span class="<?= $textClass ?> fw-bold">
                                                <?= htmlspecialchars(ucfirst($b['booking_status'])) ?>
                                            </span>

                                            <?php if (!empty($b['confirmed_by'])): ?>
                                            
                                                <small class="text-muted">
                                                by <?= htmlspecialchars($b['confirmed_by']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($b['pdf_path'])): ?>
                                                <?php 
                                                    $webPath = str_replace('\\', '/', $b['pdf_path']); 
                                                    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
                                                    if (strpos($webPath, $docRoot) === 0) {
                                                        $webPath = substr($webPath, strlen($docRoot));
                                                    }
                                                ?>
                                                <a href="<?= htmlspecialchars($webPath) ?>" target="_blank" class="btn btn-sm btn-primary">
                                                    PDF
                                                </a>
                                            <?php else: ?>
                                                N/A
                                            <?php endif; ?>
                                        </td>
                       
                                        <td class="d-flex gap-1">
                                            <?php if (!empty($b['receipt_path'])): ?>

                                                <?php
                                                    $receiptPath = str_replace('\\', '/', $b['receipt_path']);

                                                    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);

                                                    if (strpos($receiptPath, $docRoot) === 0) {
                                                        $receiptPath = substr($receiptPath, strlen($docRoot));
                                                    }
                                                ?>

                                                <a
                                                    href="<?= htmlspecialchars($receiptPath) ?>"
                                                    target="_blank"
                                                    class="btn btn-sm btn-outline-primary"
                                                >
                                                    Receipt
                                                </a>

                                            <?php else: ?>

                                                <button
                                                    class="btn btn-sm btn-outline-secondary"
                                                    disabled
                                                >
                                                Receipt
                                                </button>

                                            <?php endif; ?>

                                            <!-- Edit button -->
                                            <button class="btn btn-sm btn-outline-success edit-booking" data-id="<?= $b['id'] ?>">Edit</button>

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-danger no-show-btn"
                                                data-id="<?= (int) $b['id'] ?>"
                                                data-reference="<?= htmlspecialchars($b['reference_number'], ENT_QUOTES, 'UTF-8') ?>"
                                                title="Mark as No Show"
                                                aria-label="Mark reservation <?= htmlspecialchars($b['reference_number'], ENT_QUOTES, 'UTF-8') ?> as no show">
                                                <i class="bi bi-person-x"></i>
                                            </button>

                                            <?php if (!empty($b['whatsapp_number']) && !empty($b['pdf_path'])): 
                                                $waNumber = preg_replace('/\D+/', '', $b['whatsapp_number']);
                                                $pdfPath = '/' . ltrim(str_replace('\\', '/', str_replace($_SERVER['DOCUMENT_ROOT'], '', $b['pdf_path'])), '/');
                                                $pdfUrl  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}$pdfPath";
                                                $waLink  = "https://wa.me/{$waNumber}?text=" . urlencode(
                                                    "Hello {$b['customer_name']}, this is your booking invoice from Airport Parking. Your reference number is {$b['reference_number']}. View your invoice here: {$pdfUrl}"
                                                );
                                            ?>
                                                <a href="<?= $waLink ?>" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-whatsapp"></i>
                                                </a>

                                            <?php endif; ?>

                                            <?php if (strtolower($b['booking_status']) === 'pending'): ?>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm btn-outline-danger delete-booking-btn"
                                                    data-id="<?= (int) $b['id'] ?>"
                                                    data-reference="<?= htmlspecialchars($b['reference_number'], ENT_QUOTES, 'UTF-8') ?>"
                                                    title="Delete pending reservation"
                                                    aria-label="Delete pending reservation">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editBookingModal" tabindex="-1">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content" id="editBookingContent">
                        <!-- Loaded via AJAX -->
                    </div>
                </div>
            </div>

            <div class="modal fade" id="paymentReceiptModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content" id="paymentReceiptContent">
                        <!-- Loaded via AJAX -->
                    </div>
                </div>
            </div>
            <div class="modal fade" id="deleteBookingModal" tabindex="-1" aria-labelledby="deleteBookingModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="deleteBookingForm">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteBookingModalLabel">Delete Reservation</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p id="deleteBookingPrompt">Are you sure you want to permanently delete these pending reservations?</p>
                                <ul id="deleteBookingSelectionList" class="mb-3"></ul>
                                <div class="mb-3">
                                    <label for="delete_booking_remark" class="form-label">Deletion remark <span class="text-danger">*</span></label>
                                    <textarea id="delete_booking_remark" class="form-control" rows="3" maxlength="2000" required placeholder="Enter the reason for deleting"></textarea>
                                </div>
                                <p class="mb-0 text-danger">This action cannot be undone.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete Reservation</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="noShowModal" tabindex="-1" aria-labelledby="noShowModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form id="noShowForm">
                            <div class="modal-header">
                                <h5 class="modal-title" id="noShowModalLabel">Mark as No Show</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <input type="hidden" id="no_show_booking_id">
                                <div class="mb-3">
                                    <label for="no_show_reference" class="form-label">Reference No</label>
                                    <input type="text" id="no_show_reference" class="form-control" readonly>
                                </div>
                                <div class="mb-3">
                                    <label for="no_show_reason" class="form-label">Reason <span class="text-danger">*</span></label>
                                    <textarea id="no_show_reason" class="form-control" rows="4" placeholder="Enter reason" required></textarea>
                                </div>
                                <p class="mb-0 text-danger">This booking will be marked as no show and hidden from the active list.</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Yes, Mark No Show</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.1.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>


    <script>
        let reservationIdsToDelete = [];
        const selectedReservationIds = new Map();

        function updateSelectedBookingCount() {
            const count = selectedReservationIds.size;
            $('#selectedBookingCount').text(count);
            $('#bulkDeleteBookings').prop('disabled', count === 0);
            $('#selectAllBookings').prop('checked', $('.booking-select').length > 0 && $('.booking-select:not(:checked)').length === 0);
        }

        $(document).on('change', '.booking-select', function () {
            const id = parseInt(this.value, 10);
            if (this.checked) selectedReservationIds.set(id, $(this).data('reference'));
            else selectedReservationIds.delete(id);
            updateSelectedBookingCount();
        });

        $('#bookingsTable').on('draw.dt', function () {
            $('.booking-select').each(function () {
                this.checked = selectedReservationIds.has(parseInt(this.value, 10));
            });
            updateSelectedBookingCount();
        });

        $(document).on('change', '#selectAllBookings', function () {
            $('.booking-select').each(function () {
                const id = parseInt(this.value, 10);
                this.checked = $('#selectAllBookings').prop('checked');
                if (this.checked) selectedReservationIds.set(id, $(this).data('reference'));
                else selectedReservationIds.delete(id);
            });
            updateSelectedBookingCount();
        });

        function showDeleteBookingModal(ids, reference) {
            reservationIdsToDelete = ids;
            $('#delete_booking_remark').val('');
            if (ids.length === 1) {
                $('#deleteBookingPrompt').text('Are you sure you want to permanently delete this pending reservation?');
                $('#deleteBookingSelectionList').empty().append($('<li>').text(reference || selectedReservationIds.get(ids[0]) || 'Selected reservation'));
            } else {
                $('#deleteBookingPrompt').text(`Are you sure you want to permanently delete these ${ids.length} pending reservations?`);
                const list = $('#deleteBookingSelectionList').empty();
                ids.forEach(id => list.append($('<li>').text(selectedReservationIds.get(id) || 'Selected reservation')));
            }
            bootstrap.Modal.getOrCreateInstance(document.getElementById('deleteBookingModal')).show();
        }

        $(document).on('click', '.delete-booking-btn', function () {
            showDeleteBookingModal([parseInt($(this).data('id'), 10)], $(this).data('reference'));
        });

        $(document).on('click', '#bulkDeleteBookings', function () {
            const ids = Array.from(selectedReservationIds.keys());
            if (ids.length) showDeleteBookingModal(ids);
        });

        $(document).on('submit', '#deleteBookingForm', function (e) {
            e.preventDefault();
            const remark = $('#delete_booking_remark').val().trim();
            if (!remark) {
                alert('Please enter a deletion remark.');
                $('#delete_booking_remark').trigger('focus');
                return;
            }

            $.ajax({
                url: 'assets/includes/delete-reservation.php',
                type: 'POST',
                dataType: 'json',
                data: { ids: reservationIdsToDelete, remark: remark },
                success: function (res) {
                    if (res.success) {
                        bootstrap.Modal.getInstance(document.getElementById('deleteBookingModal')).hide();
                        location.reload();
                    } else {
                        alert(res.message || 'Failed to delete reservation.');
                    }
                },
                error: function (xhr) {
                    const message = xhr.responseJSON && xhr.responseJSON.message;
                    alert(message || 'Server error while deleting reservation.');
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            function setMinDateTime() {
                const now = new Date();

                const year  = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                const day   = String(now.getDate()).padStart(2, '0');
                const hours = String(now.getHours()).padStart(2, '0');
                const mins  = String(now.getMinutes()).padStart(2, '0');

                const minDateTime = `${year}-${month}-${day}T${hours}:${mins}`;

                $('#start-date, #end-date').attr('min', minDateTime);
            }

            setMinDateTime();
        });
    </script>

    <script>
        $(function () {
            const table = $('#bookingsTable, #cashHandoverTable').DataTable({
                pageLength: 50,
                lengthMenu: [5, 10, 25, 50],
                // order: [[7, 'desc']],
                responsive: true,
                buttons: [{
                    extend: 'csvHtml5',
                    className: 'd-none',
                    text: 'Export CSV',
                    exportOptions: {
                        columns: ':not(:last-child):not(:nth-last-child(2))',
                        modifier: { search: 'applied' }
                    }
                }]
            });

            $('#exportCSV').on('click', () =>
                table.button('.buttons-csv').trigger()
            );

            $('#bookingTypeFilter').on('change', e =>
                table.column(1)
                    .search(e.target.value ? `^${e.target.value}$` : '', true, false)
                    .draw()
            );

            $('#bookingStatusFilter').on('change', function () {
                table.column(6).search($(this).val()).draw();
            });

            const normalizeDate = v => {
                const d = new Date(v);
                return isNaN(d) ? null : d.toISOString().slice(0, 10);
            };

            $.fn.dataTable.ext.search.push((_, data) => {
                const filterDate = $('#commonDateFilter').val();
                if (!filterDate) return true;

                const rowStart = normalizeDate(data[6]);
                const rowEnd   = normalizeDate(data[7]); 

                if (!rowStart || !rowEnd) return true;

                return filterDate >= rowStart && filterDate <= rowEnd;
            });

            $('#commonDateFilter').on('change', () => table.draw());

            $('#clearDateFilter').on('click', () => {
                location.reload();
            });

            // $.fn.dataTable.ext.search.push(function (settings, data) {

            //     const bookingType = $('#bookingTypeFilter').val().toLowerCase();
            //     const bookingStatus = $('#bookingStatusFilter').val().toLowerCase();

            //     const rowType = (data[1] || '').toLowerCase();
            //     const rowStatus = (data[6] || '').toLowerCase();

            //     return (
            //         (bookingType === '' || rowType === bookingType) &&
            //         (bookingStatus === '' || rowStatus.includes(bookingStatus))
            //     );
            // });

            $('#bookingTypeFilter, #bookingStatusFilter').on('change', function () {
                table.draw();
            });
            
            $(function () {
                const $dateInput = $('#commonDateFilter');
                const $balanceBtn = $('#openBalanceSheet');

                function isValidDate(dateStr) {
                    if (!dateStr) return false;

                    const selected = new Date(dateStr);
                    selected.setHours(0,0,0,0);

                    const today = new Date();
                    today.setHours(0,0,0,0);

                    return selected <= today;
                }

                function toggleBalanceButton() {
                    const dateVal = $dateInput.val();

                    if (isValidDate(dateVal)) {
                        $balanceBtn.show();
                    } else {
                        $balanceBtn.hide();
                    }
                }

                // Toggle visibility when date changes
                $dateInput.on('change', toggleBalanceButton);

                // Navigate on click
                $balanceBtn.on('click', function () {
                    const date = $dateInput.val();
                    if (!isValidDate(date)) return;

                    window.location.href = `balance-sheet.php?from=${encodeURIComponent(date)}`;
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            function calculateTotal() {
                const startVal = $('#start-date').val();
                const endVal = $('#end-date').val();
                if (!startVal || !endVal) {
                    $('#calculated-price').text('');
                    return 0;
                }

                const start = new Date(startVal);
                const end = new Date(endVal);

                if (end <= start) {
                    $('#calculated-price').text('0');
                    return 0;
                }

                // Difference in milliseconds
                const diffMs = end - start;

                // Fractional days
                const daysFraction = diffMs / (1000 * 60 * 60 * 24); 

                const daysWhole = Math.floor(daysFraction);
                const hours = Math.round((daysFraction - daysWhole) * 24);
                const displayDuration = `${daysWhole} days${hours > 0 ? ' ' + hours + ' hours' : ''}`;

                // Price per day
                const pricePerDay = 1000;

                // Extras
                let extrasTotal = 0;
                $('.extra-service:checked').each(function() {
                    extrasTotal += parseInt($(this).data('price')) || 0;
                });

                // Total price including fractional days
                const totalPrice = Math.round(daysFraction * pricePerDay + extrasTotal);

                $('#calculated-price').text(totalPrice.toLocaleString() + ' ( ' + displayDuration + ' )');

                return totalPrice;
            }

            // Recalculate when inputs change
            $('#start-date, #end-date, .extra-service').on('change', calculateTotal);

        });
    </script>

    <script>
        $(document).on('click', '.no-show-btn', function () {
            $('#no_show_booking_id').val($(this).data('id'));
            $('#no_show_reference').val($(this).data('reference'));
            $('#no_show_reason').val('');

            bootstrap.Modal.getOrCreateInstance(document.getElementById('noShowModal')).show();
        });

        $(document).on('submit', '#noShowForm', function (e) {
            e.preventDefault();

            const id = $('#no_show_booking_id').val();
            const reason = $('#no_show_reason').val().trim();
            if (!reason) {
                alert('Please enter a reason.');
                $('#no_show_reason').focus();
                return;
            }

            $.ajax({
                url: 'assets/includes/mark-no-show.php',
                type: 'POST',
                dataType: 'json',
                data: { id, reason },
                success: function (res) {
                    if (res.success) {
                        bootstrap.Modal.getInstance(document.getElementById('noShowModal')).hide();
                        location.reload();
                    } else {
                        alert(res.message || 'Failed to mark as no show.');
                    }
                },
                error: function () {
                    alert('Server error while marking as no show.');
                }
            });
        });
    </script>

    <script>
        $(document).on('click', '.edit-booking', function () {
            const id = $(this).data('id');

            $('#editBookingContent')
                .load(`assets/includes/edit-booking-modal.php?id=${id}`, () => {
                    bootstrap.Modal.getOrCreateInstance(
                        document.getElementById('editBookingModal')
                    ).show();
                });
        });

        $(document).on('click', '#saveRemark', function (e) {
            e.preventDefault();

            const isTrashChecked = $('#move-to-trash').is(':checked');
            const remark = $('#edit-remark').val().trim();
            const meterReading = $('#meter_reading').val().trim();
            const editedEndDate = $('#edited_end_date').val();
            const files = $('#images')[0].files;

            if (isTrashChecked && remark === '') {
                alert('Staff Remarks are required when moving a booking to trash.');
                $('#edit-remark').focus();
                return;
            }

            if (!meterReading) {
                alert('Meter reading is required.');
                $('#meter_reading').focus();
                return;
            }

            const hasExistingImages = <?= !empty($images) ? 'true' : 'false' ?>;
            if (!files.length && !hasExistingImages) {
                alert('Please upload booking images.');
                $('#images').focus();
                return;
            }

            const payload = {
                id: $(this).data('id'),
                remark: remark,
                is_trashed: isTrashChecked ? 1 : 0,
                meter_reading: meterReading,
                edited_end_date: editedEndDate,
                vehicle_status: 'completed',
                images: []
            };

            if (!files.length) {
                send(payload);
                return;
            }

            Promise.all([...files].map(readBase64))
                .then(images => {
                    payload.images = images;
                    send(payload);
                });

            function send(data) {
                $.ajax({
                    url: 'assets/includes/update-remark.php',
                    type: 'POST',
                    contentType: 'application/json',
                    dataType: 'json',
                    data: JSON.stringify(data),
                    success(res) {
                        if (res.success) {
                            bootstrap.Modal
                                .getInstance(document.getElementById('editBookingModal'))
                                .hide();
                            location.reload();
                        } else {
                            alert(res.message || 'Failed to save changes');
                        }
                    },
                    error() {
                        alert('Server error while saving changes');
                    }
                });
            }

            function readBase64(file) {
                return new Promise(resolve => {
                    const reader = new FileReader();
                    reader.onload = e => resolve(e.target.result);
                    reader.readAsDataURL(file);
                });
            }
        });
    </script>

    <script>
        $(document).on('click', '.payment-receipt-btn', function () {
            const id = $(this).data('id');

            $('#paymentReceiptContent').load(`assets/includes/payment-receipt-modal.php?id=${id}`, function () {
                bootstrap.Modal.getOrCreateInstance(
                    document.getElementById('paymentReceiptModal')
                ).show();
            });
        });
    </script>

    <script>
        $(document).on('change', '.cash-handover-check', function () {
            let total = 0;

            $('.cash-handover-check:checked').each(function () {
                total += parseFloat($(this).data('amount')) || 0;
            });

            $('#cashHandoverTotal').text(
                total.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                })
            );
        });

        $(document).on('submit', '#cashHandoverForm', function (e) {
            e.preventDefault();

            const bookingIds = [];
            $('.cash-handover-check:checked').each(function () {
                bookingIds.push($(this).val());
            });

            if (bookingIds.length === 0) {
                alert('Please select at least one booking.');
                return;
            }

            $('#saveCashHandover').prop('disabled', true).text('Saving...');

            $.ajax({
                url: 'assets/includes/save-cash-handover.php',
                type: 'POST',
                dataType: 'json',
                data: {
                    booking_ids: bookingIds
                },
                success: function (res) {
                    if (res.success) {
                        alert('Cash handover saved successfully.');
                        location.reload();
                    } else {
                        alert(res.message || 'Failed to save cash handover.');
                        $('#saveCashHandover').prop('disabled', false).text('Save Handover');
                    }
                },
                error: function () {
                    alert('Server error while saving cash handover.');
                    $('#saveCashHandover').prop('disabled', false).text('Save Handover');
                }
            });
        });
    </script>

    
     <script>
    document.getElementById('paymentReceiptModal')
        .addEventListener('hidden.bs.modal', function () {
            location.reload();
        });
</script>                               
</body>
</html>
