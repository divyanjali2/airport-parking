<?php
session_start();
ob_start();
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json');

use Dompdf\Dompdf;
use Dompdf\Options;

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/booking-pricing.php';
require_once __DIR__ . '/payhere.php';

try {
    $data = $_POST;
    $paymentChoice = $data['paymentChoice'] ?? 'pay_at_arrival';
    if (!in_array($paymentChoice, ['pay_now', 'pay_at_arrival'], true)) throw new InvalidArgumentException('Invalid payment choice.');
    $payhereConfig = null;
    $checkout = null;
    if ($paymentChoice === 'pay_now') {
        $payhereConfig = \AirportPayHere\ready();
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Please enter a valid email address.');
    }
    $required = [
        'slot','vehicleType','hometown',
        'startDate','endDate','name',
        'email','whatsapp','passenger_count',
        'vehicleNumber'
    ];

    function uploadImage($file, $uploadDir, $publicPath, $label) {
        $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            throw new InvalidArgumentException("Please attach the {$label} image before booking.");
        }
        if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
            throw new InvalidArgumentException("The {$label} image exceeds the server upload size limit. Please upload a smaller image.");
        }
        if ($uploadError === UPLOAD_ERR_PARTIAL) {
            throw new InvalidArgumentException("The {$label} image was only partially uploaded. Please select the image again and retry.");
        }
        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new RuntimeException("The server could not receive the {$label} image. Please contact support if this continues.");
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $ext;
        $targetPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new RuntimeException("The server could not save the {$label} image. Please check that the uploads folder is writable.");
        }

        return $publicPath . $filename;
    }

    function formatDaysHours($decimalDays) {
        $days = floor($decimalDays);
        $hours = round(($decimalDays - $days) * 24);
        return "{$days} days" . ($hours > 0 ? " {$hours} hours" : "");
    }

    function formatDateTime($isoString) {
        $dt = new DateTime($isoString);
        return $dt->format('d M Y, H:i'); 
    }

    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception("Missing field: {$field}");
        }
    }

    // Recheck promotions and calculate the payable price on the server.
    $pricing = \AirportBookingPricing\quote($conn, $data);
    $data['days'] = $pricing['days'];
    $data['pricePerDay'] = $pricing['price_per_day'];
    $data['totalPrice'] = $pricing['total'];
    if ($paymentChoice === 'pay_now' && $pricing['total'] <= 0) throw new InvalidArgumentException('This booking has no amount to pay. Please select Pay at arrival.');
    $data['extras'] = array_values(array_unique($data['extras'] ?? []));

    // ===============================
    // BASE URL
    // ===============================
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $projectRoot = dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])));
    $baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . $projectRoot;

    $uploadDir = __DIR__ . '/../../uploads/';
    $publicPath = $baseUrl . '/uploads/';

    $airTicketUrl = uploadImage($_FILES['air_ticket_image_url'] ?? null, $uploadDir, $publicPath, 'air ticket');
    $passportCopyUrl = uploadImage($_FILES['passport_copy_image_url'] ?? null, $uploadDir, $publicPath, 'passport copy');

    // ===============================
    // GENERATE REFERENCE
    // ===============================

    // Current month and day (MMDD)
    $datePart = date('md');

    // Count today's bookings for this slot
    $stmt = $conn->prepare("
        SELECT COUNT(*)
        FROM reserved_slots
        WHERE slot_number = :slot
        AND DATE(created_at) = CURDATE()
    ");
    $stmt->execute([
        ':slot' => $data['slot']
    ]);

    $sequence = (int)$stmt->fetchColumn() + 1;

    // Generate reference
    $reference = sprintf(
        "%s-AP-%02d-%s",
        strtoupper($data['slot']),
        $sequence,
        $datePart
    );

    // ===============================
    // INSERT BOOKING
    // ===============================
    $extras = isset($data['extras']) ? implode(', ', $data['extras']) : '';
    $remarks = $data['remarks'] ?? '';
    $receiverName = $data['receiverName'] ?? '';
    $meterReading = $data['meter_reading'] ?? null;
    $images = isset($data['images']) ? json_encode($data['images']) : null;

    $conn->beginTransaction();

    $stmt = $conn->prepare("
        INSERT INTO reserved_slots (
        slot_number,
        vehicle_number,
        reference_number,
        vehicle_type,
        hometown,
        flight_number,
        start_date,
        end_date,
        end_date_edited,
        name,
        email,
        whatsapp_number,
        passenger_count,
        days,
        price_per_day,
        total_price,
        promo_code,
        promo_discount,
        shuttle_discount,
        subtotal_before_discount,
        total_price_final,
        late_fee_percent,
        late_fee_amount,
        extra_services,
        booking_type,
        payment_choice,
        payment_status,
        created_by,
        remarks,
        is_trashed,
        receiver_name,
        meter_reading,
        images,
        air_ticket_image_url,
        passport_copy_image_url,
        end_date_edited_at,
        created_at,
        updated_at
        ) VALUES (
        :slot,
        :vehicleNumber,
        :ref,
        :vehicle,
        :home,
        :flight,
        :start,
        :end,
        :endEdited,
        :name,
        :email,
        :whatsapp,
        :passenger_count,
        :days,
        :ppd,
        :total,
        :promoCode,
        :promoDiscount,
        :shuttleDiscount,
        :subtotalBeforeDiscount,
        :totalFinal,
        :lateFeePercent,
        :lateFeeAmount,
        :extras,
        :bookingType,
        :paymentChoice,
        'Unpaid',
        :createdBy,
        :remarks,
        :isTrashed,
        :receiverName,
        :meter,
        :images,
        :airTicket,
        :passportCopy,
        :endEditedAt,
        NOW(),
        NOW()
        )
    ");

    $stmt->execute([
        ':slot'         => $data['slot'],
        ':ref'          => $reference,
        ':vehicleNumber' => $data['vehicleNumber'] ?? '',
        ':vehicle'      => $data['vehicleType'],
        ':home'         => $data['hometown'],
        ':flight'       => $data['flightNumber'] ?? '',
        ':start'        => $data['startDate'],
        ':end'          => $data['endDate'],
        ':endEdited'      => null,
        ':totalFinal'     => null,
        ':lateFeePercent' => 0,
        ':lateFeeAmount'  => 0,
        ':endEditedAt'    => null,
        ':name'         => $data['name'],
        ':email'        => $data['email'],
        ':whatsapp'     => $data['whatsapp'],
        ':passenger_count'     => $data['passenger_count'],
        ':days'         => $data['days'],
        ':ppd'          => $data['pricePerDay'],
        ':total'        => $data['totalPrice'],
        ':promoCode'     => $pricing['promo_code'],
        ':promoDiscount' => $pricing['promo_discount'],
        ':shuttleDiscount' => $pricing['shuttle_discount'],
        ':subtotalBeforeDiscount' => $pricing['subtotal'],
        ':extras'       => $extras,
        ':bookingType'  => $data['booking_type'] ?? 'website',
        ':paymentChoice' => $paymentChoice,
        ':createdBy'    => $_SESSION['user_id'] ?? 'system',  
        ':remarks'      => $remarks,
        ':isTrashed'    => false,
        ':receiverName' => $data['receiver_name'] ?? '',
        ':meter'        => $meterReading,
        ':images'       => $images,
        ':airTicket'    => $airTicketUrl,
        ':passportCopy' => $passportCopyUrl,
    ]);

    // Schedule ERP delivery after the booking response has been sent.
    $erpBookingId = (string) $conn->lastInsertId();
    if ($paymentChoice === 'pay_now') {
        $order = 'AP-' . $erpBookingId . '-' . bin2hex(random_bytes(8));
        $token = bin2hex(random_bytes(32));
        $amount = number_format($pricing['total'], 2, '.', '');
        $stmt = $conn->prepare('INSERT INTO payhere_payments (booking_id, order_id, return_token, amount) VALUES (?, ?, ?, ?)');
        $stmt->execute([$erpBookingId, $order, $token, $amount]);
        $checkout = \AirportPayHere\checkout($payhereConfig, $order, $amount, $data, $token);
    }
    $conn->commit();
    try {
        require_once __DIR__ . '/erp-platform-events.php';
        \AirportErpEvents\deferBooking($erpBookingId, $reference);
    } catch (Throwable $notificationError) {
        error_log('[airport-erp] Booking saved, but ERP notification helper could not run.');
    }


    $stmtTotal = $conn->prepare("SELECT days, price_per_day, total_price FROM reserved_slots WHERE reference_number = :ref");
    $stmtTotal->execute([':ref' => $reference]);
    $booking = $stmtTotal->fetch(PDO::FETCH_ASSOC);

    require_once __DIR__ . '/booking-invoice.php';
    $data['paymentChoice'] = $paymentChoice;
    $invoicePdf = \AirportBookingInvoice\render($data, $pricing, $reference);

    // ===============================
    // SAVE PDF
    // ===============================
    $invoiceDir = __DIR__ . '/../../assets/invoices/';
    if (!is_dir($invoiceDir)) {
        mkdir($invoiceDir, 0777, true);
    }

    $pdfFile = "Invoice_{$reference}.pdf";
    $pdfPath = $invoiceDir . $pdfFile;
    file_put_contents($pdfPath, $invoicePdf);

    $stmt = $conn->prepare("UPDATE reserved_slots SET pdf_path = :p WHERE reference_number = :r");
    $stmt->execute([
        ':p' => realpath($pdfPath),
        ':r' => $reference
    ]);

    // ===============================
    // RESPONSE
    // ===============================
    ob_clean();
    echo json_encode([
        'success'   => true,
        'reference' => $reference,
        'pricing'   => $pricing,
        'payment_choice' => $paymentChoice,
        'checkout' => $checkout,
        'pdf_url'   => $baseUrl . '/assets/invoices/' . $pdfFile
    ]);

} catch (Throwable $e) {
    if ($conn->inTransaction()) $conn->rollBack();
    ob_clean();
    http_response_code($e instanceof InvalidArgumentException ? 422 : 500);

    echo json_encode([
        'success' => false,
        'error'   => 'Server error',
        'detail'  => $e->getMessage() 
    ]);
}
