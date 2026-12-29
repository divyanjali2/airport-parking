<?php
function upgradePayHereForm(string $content): string {
    $terms = <<<'HTML'
<div id="pay-now-terms" style="grid-column:1 / -1;margin:0" hidden>
    <strong>Terms and conditions (sample)</strong>
    <ul style="margin:4px 0 0;padding-left:18px">
        <li>Refund policy: Cancellations made at least 24 hours before arrival are eligible for a refund, processed within 5–7 working days.</li>
        <li>Late cancellations and no-shows are non-refundable.</li>
        <li>Booking date changes are subject to availability. Additional charges may apply if the parking duration increases.</li>
    </ul>
</div>
HTML;
    if (strpos($content, 'id="pay-now-terms"') === false) {
        $content = str_replace(
            '<button type="submit" id="submit-booking-btn">Reserve Now</button>',
            $terms . "\n                                    " . '<button type="submit" id="submit-booking-btn">Reserve Now</button>',
            $content,
            $count
        );
        if ($count !== 1) throw new RuntimeException('Could not place payment terms before Reserve Now');
    } else {
        $content = preg_replace('/<p id="pay-now-terms"[^>]*>.*?<\/p>|<div id="pay-now-terms"[^>]*>.*?<\/div>/s', $terms, $content, 1, $count);
        if ($count !== 1) throw new RuntimeException('Could not update sample payment terms');
    }
    if (strpos($content, 'class="vehicle-fields-column') === false) {
        $content = preg_replace(
            '/(<div class="form-group">\s*<label>Vehicle Number.*?<\/div>)\s*(<div class="form-group">\s*<label>Vehicle Type.*?<\/div>)/s',
            '<div class="vehicle-fields-column">$1$2</div>',
            $content,
            1,
            $count
        );
        if ($count !== 1) throw new RuntimeException('Could not group vehicle fields');
    }
    $content = str_replace('class="vehicle-fields-column d-flex flex-column gap-2"', 'class="vehicle-fields-column"', $content);
    $content = str_replace(
        '<p class="small">Pay now opens secure PayHere checkout',
        '<p class="small text-danger" style="font-size:12px;line-height:1.4">Pay now opens secure PayHere checkout',
        $content
    );
    $content = str_replace('<select id="payment-choice" name="paymentChoice" required>', '<select class="form-select" id="payment-choice" name="paymentChoice" required>', $content);
    $content = str_replace('<option value="pay_now">Pay now (PayHere)</option>', '<option value="pay_now">Pay now</option>', $content);
    if (strpos($content, 'assets/js/booking-payhere.js') !== false) return $content;
    $content = preg_replace('/^[ \t]*<div id="payhere-billing" hidden>\n.*?^[ \t]*<\/div>\n/ms', '', $content, 1, $count);
    if ($count !== 1) throw new RuntimeException('Unrecognized PayHere billing markup');
    $content = preg_replace('/^.*billing(?:Address|City|Country): document\.getElementById\(.*\n/m', '', $content);
    $content = preg_replace('/    const paymentChoice = document\.getElementById\(\'payment-choice\'\);\n    paymentChoice\.addEventListener\(\'change\', \(\) => \{.*?\n    \}\);\n\n/s', '', $content, 1, $count);
    if ($count !== 1) throw new RuntimeException('Unrecognized PayHere billing listener');
    $start = <<<'JS'
        const checkoutWindow = payload.paymentChoice === 'pay_now' ? window.AirportPayHereCheckout.open() : null;
        if (payload.paymentChoice === 'pay_now' && !checkoutWindow) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Reserve Now';
            Swal.fire({icon: 'info', title: 'Allow a new tab', text: 'Please allow pop-ups for this site, then click Reserve Now again. Your booking has not been saved yet.'});
            return;
        }

JS;
    $content = str_replace("        fetch('assets/includes/save-booking.php', {", $start . "        fetch('assets/includes/save-booking.php', {", $content, $count);
    if ($count !== 1) throw new RuntimeException('Unrecognized booking request');
    $content = str_replace('            if (!response.success) {', "            if (!response.success) {\n                window.AirportPayHereCheckout.close(checkoutWindow);", $content);
    $content = str_replace("        .catch(error => {\n            submitBtn.disabled", "        .catch(error => {\n            window.AirportPayHereCheckout.close(checkoutWindow);\n            submitBtn.disabled", $content);
    $redirect = <<<'JS'
            if (response.checkout) {
                const opened = window.AirportPayHereCheckout.submit(checkoutWindow, response.checkout);
                const slotElement = slots.find(s => s.dataset.slot === payload.slot);
                if (slotElement) slotElement.classList.add('booked');
                modal.style.display = 'none';
                bookingForm.reset();
                submitBtn.disabled = false;
                submitBtn.textContent = 'Reserve Now';
                Swal.fire({
                    icon: opened ? 'success' : 'info',
                    title: 'Booking saved',
                    text: `Reference: ${response.reference}. ${opened ? 'Complete your payment in the PayHere tab.' : 'The payment tab was closed. Your booking is unpaid; contact us to arrange payment.'}`
                });
                return;
            }
JS;
    $content = preg_replace('/            if \(response\.checkout\) \{\n.*?                return;\n            \}/s', $redirect, $content, 1, $count);
    if ($count !== 1) throw new RuntimeException('Unrecognized checkout response');
    $content = str_replace('Pay now opens secure PayHere checkout after your booking is saved.', 'Pay now opens secure PayHere checkout in a new tab after your booking is saved.', $content);
    $content = str_replace('<script src="assets/js/booking-promotions.js"></script>', '<script src="assets/js/booking-payhere.js"></script>' . "\n" . '<script src="assets/js/booking-promotions.js"></script>', $content, $count);
    if ($count !== 1) throw new RuntimeException('Could not add checkout script');
    return $content;
}
