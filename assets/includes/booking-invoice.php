<?php
namespace AirportBookingInvoice;

use Dompdf\Dompdf;
use Dompdf\Options;

require_once __DIR__ . '/../../vendor/autoload.php';

function formatDaysHours($decimalDays) {
    $days = floor($decimalDays);
    $hours = round(($decimalDays - $days) * 24);
    return "{$days} days" . ($hours > 0 ? " {$hours} hours" : '');
}

function formatDateTime($isoString) {
    return (new \DateTime($isoString))->format('d M Y, H:i');
}

function render(array $data, array $pricing, string $reference): string {
    $daysDecimal = (float)$data['days'];
    $formattedDuration = formatDaysHours($daysDecimal);
    $pricePerDay = number_format((float)$data['pricePerDay'], 2);
    $grandTotalFormatted = number_format((float)$data['totalPrice'], 2);

    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('chroot', realpath(__DIR__ . '/../../'));
    $dompdf = new Dompdf($options);

    $logoPath = realpath(__DIR__ . '/../../assets/images/logo.png');
    if (!$logoPath) {
        throw new Exception("Logo image not found");
    }

    $paymentMethod = ($data['paymentChoice'] ?? 'pay_at_arrival') === 'pay_now' ? 'Pay now' : 'Pay at arrival';

    $html = "
    <style>
    body { font-family: Cambria; font-size: 12px; margin: 0; padding: 10px; border: 2px solid #105a85ff; }
    .header { text-align: center; margin-bottom: 5px; }
    .header img { max-width: 120px; margin-bottom: 5px; }
    .company-details { text-align: center; font-size: 12px; margin-bottom: 5px; }
    hr { border: 1px solid #000; margin: 5px 0 15px 0; }
    .invoice-title { text-align: center; font-size: 24px; font-weight: bold; margin-bottom: 5px; }
    .reference { text-align: center; font-size: 14px; margin-bottom: 20px; }
    .info-table { width: 100%; margin-bottom: 20px; }
    .info-table td { padding: 5px; vertical-align: top; }
    .slot-table, .extras-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
    .slot-table th, .slot-table td, .extras-table th, .extras-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    .slot-table th, .extras-table th { background-color: #f2f2f2; }
    .total-row { font-size:16px; font-weight: bold; text-align: right; margin-top: 5px; }
    .footer { margin-top: 50px; text-align: center; font-size: 12px; }
    </style>

    <div class='header'>
        <img src='file://{$logoPath}' alt='Logo'>
    </div>

    <div class='mt-3 company-details'>
        <strong>Airport Parking</strong><br>
        No. 371/5, Negombo Road, Seeduwa, Sri Lanka<br>
        info@airportparking.lk | +94 76 141 4557
    </div>

    <hr>

    <div class='invoice-title'>INVOICE</div>
    <div class='reference'>Reference: {$reference}</div>

    <table class='info-table'>
    <tr>
        <td>
            <strong>Customer Details:</strong><br>
            Name: {$data['name']}<br>
            Email: {$data['email']}<br>
            WhatsApp: {$data['whatsapp']}<br>
            Payment method: {$paymentMethod}
        </td>
        <td>
            <strong>Booking Details:</strong><br>
            Flight Number: {$data['flightNumber']}<br>
            Passenger Count: {$data['passenger_count']}<br>
            Start Date: " . formatDateTime($data['startDate']) . "<br>
            End Date: " . formatDateTime($data['endDate']) . "
        </td>
    </tr>
    </table>

    <table class='slot-table'>
        <tr>
            <th>Vehicle Number</th>
            <th>Duration</th>
            <th>Price / Day</th>
        </tr>
        <tr>
            <td>{$data['vehicleNumber']}</td>
            <td>{$formattedDuration}</td>
            <td>{$pricePerDay}</td>
        </tr>
    </table>
    ";

    // ===============================
    // EXTRAS TABLE IF PRESENT
    // ===============================
    $extraPrices = [
        'Body Wash & Vacuum' => 1000,
        'Shuttle One Way' => 500,
        'Shuttle Two Way' => 1000
    ];

    if (!empty($data['extras'])) {
        $html .= "
        <table class='extras-table'>
            <tr>
                <th>Extra Service</th>
                <th>Price</th>
            </tr>";
        foreach ($data['extras'] as $extra) {
            $price = $extraPrices[$extra] ?? 0;
            if ($pricing['shuttle_discount'] > 0 && strpos($extra, 'Shuttle ') === 0) {
                $price = 'FREE (promo)';
            }
            $html .= "
            <tr>
                <td>{$extra}</td>
                <td>{$price}</td>
            </tr>";
        }
        $html .= "</table>";
    }

    // ===============================
    // GRAND TOTAL
    // ===============================
    if ($pricing['promo_code']) {
        $safePromoCode = htmlspecialchars($pricing['promo_code'], ENT_QUOTES, 'UTF-8');
        $promoDiscountFormatted = number_format($pricing['promo_discount'], 2);
        $html .= "<p>Promo code: {$safePromoCode}<br>Parking discount: LKR {$promoDiscountFormatted}</p>";
        if (!$pricing['shuttle_discount']) {
            $html .= '<p>Free shuttle is only included when a shuttle option is selected and the promo includes free shuttle.</p>';
        }
    }
    $html .= "
    <div class='total-row'>
        <strong>Total: LKR {$grandTotalFormatted}</strong>
    </div>

    <div class='footer'>
        Thank you for choosing Airport Parking Services!
    </div>
    ";

    // ===============================
    // RENDER PDF
    // ===============================
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A5', 'portrait');
    $dompdf->render();
    return $dompdf->output();
}

