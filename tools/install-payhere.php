<?php
// Run from the project root: php tools/install-payhere.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('MODX_API_MODE', true);
require dirname(__DIR__) . '/index.php';
require dirname(__DIR__) . '/assets/includes/db_connect.php';
require __DIR__ . '/payhere-form.php';
$forms = [];
$resourceIds = [];
foreach ($modx->getCollection(\MODX\Revolution\modResource::class) as $r) {
    $content = str_replace("\r\n", "\n", $r->get('content'));
    if (strpos($content, "fetch('assets/includes/save-booking.php'") === false) continue;
    $resourceIds[] = (int)$r->get('id');
    if (strpos($content, 'id="payment-choice"') !== false) {
        $updated = upgradePayHereForm($content);
        if ($updated !== $content) $forms[] = [$r, $updated];
        continue;
    }
    $markup = <<<'HTML'
                                    <div class="form-group mt-2">
                                        <label for="payment-choice">Payment option</label>
                                        <select class="form-select" id="payment-choice" name="paymentChoice" required>
                                            <option value="pay_at_arrival">Pay at arrival</option>
                                            <option value="pay_now">Pay now</option>
                                        </select>
                                        <p class="small">Pay now opens secure PayHere checkout after your booking is saved.</p>
                                    </div>
                                    <div id="payhere-billing" hidden>
                                        <div class="form-group"><label for="billing-address">Billing address</label><input id="billing-address" maxlength="255" autocomplete="street-address"></div>
                                        <div class="form-group"><label for="billing-city">Billing city</label><input id="billing-city" maxlength="255" autocomplete="address-level2"></div>
                                        <div class="form-group"><label for="billing-country">Billing country</label><input id="billing-country" maxlength="255" value="Sri Lanka" autocomplete="country-name"></div>
                                    </div>
HTML;
    $redirect = <<<'JS'
            if (response.checkout) {
                const checkoutForm = document.createElement('form');
                checkoutForm.method = 'POST';
                checkoutForm.action = response.checkout.action;
                for (const [name, value] of Object.entries(response.checkout.fields)) {
                    const input = document.createElement('input');
                    input.type = 'hidden'; input.name = name; input.value = value;
                    checkoutForm.appendChild(input);
                }
                document.body.appendChild(checkoutForm);
                checkoutForm.submit();
                return;
            }

JS;
    $replacements = [
        '                                    <div class="price-summary mt-2">' => $markup . "\n                                    <div class=\"price-summary mt-2\">",
        '            slot: slotInput.value,' => "            paymentChoice: document.getElementById('payment-choice').value,\n            billingAddress: document.getElementById('billing-address').value,\n            billingCity: document.getElementById('billing-city').value,\n            billingCountry: document.getElementById('billing-country').value,\n            slot: slotInput.value,",
        "            Swal.fire({\n                icon: 'success',\n                title: 'Booking Successful'," => $redirect . "            Swal.fire({\n                icon: 'success',\n                title: 'Booking Successful',",
        "    bookingForm.addEventListener('submit', e => {" => "    const paymentChoice = document.getElementById('payment-choice');\n    paymentChoice.addEventListener('change', () => {\n        const online = paymentChoice.value === 'pay_now';\n        document.getElementById('payhere-billing').hidden = !online;\n        for (const id of ['billing-address', 'billing-city', 'billing-country']) document.getElementById(id).required = online;\n    });\n\n    bookingForm.addEventListener('submit', e => {",
    ];
    foreach ($replacements as $from => $to) {
        if (substr_count($content, $from) !== 1) throw new RuntimeException('Unrecognized form on resource ' . $r->get('id'));
        $content = str_replace($from, $to, $content);
    }
    $forms[] = [$r, upgradePayHereForm($content)];
}
$conn->exec(file_get_contents(__DIR__ . '/payhere.sql'));
if (!$conn->query("SHOW COLUMNS FROM reserved_slots LIKE 'payment_choice'")->fetch()) {
    $conn->exec("ALTER TABLE reserved_slots ADD payment_choice VARCHAR(20) NOT NULL DEFAULT 'pay_at_arrival'");
}
foreach ($forms as [$r, $content]) {
    $backup = dirname(__DIR__) . '/core/config/booking-before-payhere-' . $r->get('id') . '.json';
    if (!is_file($backup)) file_put_contents($backup, json_encode(['content' => $r->get('content')]));
    $r->set('content', $content);
    if (!$r->save()) throw new RuntimeException('Failed to save booking form');
    echo 'Updated booking resource ' . $r->get('id') . PHP_EOL;
}
$modx->cacheManager->refresh();
foreach ($resourceIds as $id) {
    $cache = MODX_CORE_PATH . 'cache/resource/web/resources/' . $id . '.cache.php';
    if (is_file($cache) && !@unlink($cache)) {
        throw new RuntimeException('Form saved, but cached page could not be removed. Clear MODX cache in the manager or remove this generated file with appropriate filesystem permissions: ' . $cache);
    }
}
echo "PayHere schema and booking form installed. Configure credentials before online checkout.\n";
