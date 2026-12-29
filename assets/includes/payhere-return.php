<?php
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');
require __DIR__ . '/db_connect.php';
$token = $_GET['token'] ?? '';
if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) { http_response_code(404); exit('Payment not found'); }
$stmt = $conn->prepare('SELECT b.* FROM payhere_payments p JOIN reserved_slots b ON b.id = p.booking_id WHERE p.return_token = ?');
$stmt->execute([$token]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$booking) { http_response_code(404); exit('Payment not found'); }
$invoiceDir = realpath(__DIR__ . '/../invoices');
$invoicePath = !empty($booking['pdf_path']) ? realpath($booking['pdf_path']) : false;
if (!$invoiceDir || !$invoicePath || !is_file($invoicePath)
    || strcasecmp(dirname($invoicePath), $invoiceDir) !== 0
    || strtolower(pathinfo($invoicePath, PATHINFO_EXTENSION)) !== 'pdf') {
    http_response_code(404); exit('Invoice not available');
}
try {
    require_once __DIR__ . '/booking-invoice.php';
    $data = [
        'name' => $booking['name'], 'email' => $booking['email'],
        'whatsapp' => $booking['whatsapp_number'], 'flightNumber' => $booking['flight_number'],
        'passenger_count' => $booking['passenger_count'],
        'startDate' => $booking['start_date'], 'endDate' => $booking['end_date'],
        'vehicleNumber' => $booking['vehicle_number'], 'days' => $booking['days'],
        'pricePerDay' => $booking['price_per_day'], 'totalPrice' => $booking['total_price'],
        'paymentChoice' => $booking['payment_choice'] ?? 'pay_now',
        'extras' => array_filter(array_map('trim', explode(',', $booking['extra_services'] ?? ''))),
    ];
    $pricing = [
        'promo_code' => $booking['promo_code'] ?? null,
        'promo_discount' => $booking['promo_discount'] ?? 0,
        'shuttle_discount' => $booking['shuttle_discount'] ?? 0,
    ];
    $pdf = \AirportBookingInvoice\render($data, $pricing, $booking['reference_number']);
    // Refresh older invoices with their saved payment choice as well.
    if (file_put_contents($invoicePath, $pdf, LOCK_EX) === false) throw new RuntimeException('Could not save invoice');
    $disposition = ($_GET['invoice'] ?? '') === 'download' ? 'attachment' : 'inline';
    $filename = preg_replace('/[^A-Za-z0-9_.-]/', '_', basename($invoicePath));
    header('Content-Type: application/pdf');
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: ' . $disposition . '; filename="' . $filename . '"');
    header('Content-Length: ' . strlen($pdf));
    echo $pdf;
} catch (Throwable $e) {
    error_log('[invoice] Could not prepare booking invoice: ' . $e->getMessage());
    http_response_code(500);
    echo 'Invoice could not be prepared. Please try again shortly.';
}
