<?php
namespace AirportPayHere;

function config(): array {
    $config = [
        'merchant_id' => getenv('PAYHERE_MERCHANT_ID') ?: '',
        'merchant_secret' => getenv('PAYHERE_MERCHANT_SECRET') ?: '',
        'base_url' => rtrim(getenv('PAYHERE_BASE_URL') ?: '', '/'),
        'sandbox' => getenv('PAYHERE_SANDBOX') !== 'false',
    ];
    $local = __DIR__ . '/../../core/config/payhere.local.php';
    if (is_file($local)) $config = array_replace($config, require $local);
    return $config;
}

function ready(): array {
    $c = config();
    if (!$c['merchant_id'] || !$c['merchant_secret'] || !filter_var($c['base_url'], FILTER_VALIDATE_URL)) {
        throw new \InvalidArgumentException('Online payments are not configured yet. Please choose Pay at arrival or contact support.');
    }
    return $c;
}

function checkout(array $c, string $order, string $amount, array $data, string $token): array {
    $names = preg_split('/\s+/', trim($data['name']), 2);
    $return = rtrim($c['base_url'], '/') . '/assets/includes/payhere-return.php?token=' . $token;
    $fields = [
        'merchant_id' => $c['merchant_id'], 'order_id' => $order,
        'amount' => $amount, 'currency' => 'LKR', 'items' => 'Airport parking booking',
        'return_url' => $return, 'cancel_url' => $return . '&cancelled=1',
        'notify_url' => rtrim($c['base_url'], '/') . '/api/payhere-notify.php',
        'first_name' => $names[0], 'last_name' => $names[1] ?? $names[0],
        'email' => $data['email'], 'phone' => $data['whatsapp'],
        // Reuse the location already collected by the booking form.
        'address' => trim($data['hometown']), 'city' => trim($data['hometown']),
        'country' => 'Sri Lanka',
    ];
    $fields['hash'] = strtoupper(md5($c['merchant_id'] . $order . $amount . 'LKR' . strtoupper(md5($c['merchant_secret']))));
    return ['action' => $c['sandbox'] ? 'https://sandbox.payhere.lk/pay/checkout' : 'https://www.payhere.lk/pay/checkout', 'fields' => $fields];
}

function verify(array $c, array $p): bool {
    foreach (['merchant_id','order_id','payment_id','payhere_amount','payhere_currency','status_code','md5sig'] as $key) {
        if (!isset($p[$key]) || !is_string($p[$key]) || $p[$key] === '') return false;
    }
    if ($p['merchant_id'] !== (string)$c['merchant_id'] || !preg_match('/^\d+\.\d{2}$/D', $p['payhere_amount'])) return false;
    if (!in_array($p['status_code'], ['2','0','-1','-2','-3'], true)) return false;
    $sig = strtoupper(md5($p['merchant_id'] . $p['order_id'] . $p['payhere_amount'] . $p['payhere_currency'] . $p['status_code'] . strtoupper(md5($c['merchant_secret']))));
    return hash_equals($sig, strtoupper($p['md5sig']));
}

// Caller verifies the signature first and owns the transaction.
function applyNotification(\PDO $conn, array $data): void {
    $stmt = $conn->prepare('SELECT * FROM payhere_payments WHERE order_id = ? FOR UPDATE');
    $stmt->execute([$data['order_id']]);
    $p = $stmt->fetch(\PDO::FETCH_ASSOC);
    if (!$p || $p['amount'] !== $data['payhere_amount'] || $p['currency'] !== $data['payhere_currency']) throw new \InvalidArgumentException('Order mismatch');
    if ($p['payment_id'] && $p['payment_id'] !== $data['payment_id']) throw new \InvalidArgumentException('Payment mismatch');
    $status = ['2'=>'paid', '0'=>'pending', '-1'=>'cancelled', '-2'=>'failed', '-3'=>'chargedback'][$data['status_code']];
    if ($p['status'] === 'chargedback' || ($p['status'] === 'paid' && $status !== 'chargedback')) return;
    $stmt = $conn->prepare('UPDATE payhere_payments SET status = ?, payment_id = ? WHERE id = ?');
    $stmt->execute([$status, $data['payment_id'], $p['id']]);
    $stmt = $conn->prepare('SELECT COALESCE(SUM(amount), 0) FROM payhere_payments WHERE booking_id = ? AND status = \'paid\'');
    $stmt->execute([$p['booking_id']]);
    $onlinePaid = (float)$stmt->fetchColumn();
    $stmt = $conn->prepare('SELECT COALESCE(SUM(payment_amount), 0) FROM payment_receipts WHERE reserved_slot_id = ?');
    $stmt->execute([$p['booking_id']]);
    $paid = $onlinePaid + (float)$stmt->fetchColumn();
    $stmt = $conn->prepare('SELECT COALESCE(total_price_final, total_price) FROM reserved_slots WHERE id = ? FOR UPDATE');
    $stmt->execute([$p['booking_id']]);
    $total = (float)$stmt->fetchColumn();
    $bookingStatus = $status === 'chargedback' ? 'Chargedback' : ($paid >= $total ? 'Paid Fully' : ($paid > 0 ? 'Partially Paid' : 'Unpaid'));
    $stmt = $conn->prepare('UPDATE reserved_slots SET payment_status = ? WHERE id = ?');
    $stmt->execute([$bookingStatus, $p['booking_id']]);
}
