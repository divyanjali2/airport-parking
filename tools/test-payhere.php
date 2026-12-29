<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/assets/includes/db_connect.php';
require dirname(__DIR__) . '/assets/includes/payhere.php';
$checks = 0;
function check($ok, $label) { global $checks; if (!$ok) throw new RuntimeException($label); $checks++; }
function rejected($fn, $label) { try { $fn(); } catch (InvalidArgumentException $e) { check(true, $label); return; } throw new RuntimeException($label); }
$c = ['merchant_id'=>'123', 'merchant_secret'=>'test-secret', 'sandbox'=>true, 'base_url'=>'https://example.com/airport'];
$data = ['name'=>'Test Customer', 'email'=>'test@example.com', 'whatsapp'=>'0771234567', 'hometown'=>'Colombo'];
$checkout = \AirportPayHere\checkout($c, 'TEST', '1250.00', $data, str_repeat('a', 64));
check($checkout['action'] === 'https://sandbox.payhere.lk/pay/checkout', 'Sandbox endpoint');
check(!isset($checkout['fields']['merchant_secret']), 'Secret stays on server');
check($checkout['fields']['address'] === 'Colombo' && $checkout['fields']['city'] === 'Colombo', 'Existing hometown used without billing fields');
$c['sandbox'] = false;
check(\AirportPayHere\checkout($c, 'TEST', '1250.00', $data, 'token')['action'] === 'https://www.payhere.lk/pay/checkout', 'Live endpoint');
$p = ['merchant_id'=>'123', 'order_id'=>'TEST', 'payment_id'=>'TEST-' . bin2hex(random_bytes(8)), 'payhere_amount'=>'1250.00', 'payhere_currency'=>'LKR', 'status_code'=>'2'];
$p['md5sig'] = strtoupper(md5('123TEST1250.00LKR2' . strtoupper(md5('test-secret'))));
check(\AirportPayHere\verify($c, $p), 'Valid signature');
foreach (['merchant_id'=>'456', 'order_id'=>'OTHER', 'payhere_amount'=>'1.00', 'payhere_currency'=>'USD', 'status_code'=>'0', 'md5sig'=>'bad'] as $field=>$value) {
    $bad = $p; $bad[$field] = $value;
    check(!\AirportPayHere\verify($c, $bad), 'Reject tampered ' . $field);
}
$conn->beginTransaction();
try {
    // Exercise real database logic with changes rolled back, including booking status.
    $bookingId = $conn->query('SELECT id FROM reserved_slots ORDER BY id LIMIT 1')->fetchColumn();
    if (!$bookingId) throw new RuntimeException('A booking is required for rollback tests');
    $p['order_id'] = 'TEST-' . bin2hex(random_bytes(8));
    $stmt = $conn->prepare('INSERT INTO payhere_payments (booking_id, order_id, return_token, amount) VALUES (?, ?, ?, ?)');
    $stmt->execute([$bookingId, $p['order_id'], bin2hex(random_bytes(32)), '1250.00']);
    $id = $conn->lastInsertId();
    $read = function () use ($conn, $id) { $s=$conn->prepare('SELECT status FROM payhere_payments WHERE id = ?'); $s->execute([$id]); return $s->fetchColumn(); };
    $bad = $p; $bad['payhere_amount'] = '1.00';
    rejected(fn()=>\AirportPayHere\applyNotification($conn, $bad), 'Wrong amount');
    $bad = $p; $bad['payhere_currency'] = 'USD';
    rejected(fn()=>\AirportPayHere\applyNotification($conn, $bad), 'Wrong currency');
    \AirportPayHere\applyNotification($conn, $p);
    check($read() === 'paid', 'Successful payment');
    \AirportPayHere\applyNotification($conn, $p);
    check($read() === 'paid', 'Duplicate notification');
    foreach (['0','-1','-2'] as $status) { $p['status_code']=$status; \AirportPayHere\applyNotification($conn, $p); check($read()==='paid', 'Delayed status ' . $status); }
    $bad=$p; $bad['payment_id']='OTHER';
    rejected(fn()=>\AirportPayHere\applyNotification($conn, $bad), 'Wrong payment ID');
    $p['status_code']='-3'; \AirportPayHere\applyNotification($conn, $p);
    check($read()==='chargedback', 'Chargeback');
    $p['status_code']='2'; \AirportPayHere\applyNotification($conn, $p);
    check($read()==='chargedback', 'Delayed success after chargeback');
    foreach (['reservation.php','cash-handover.php','received-cash.php'] as $file) {
        $source = file_get_contents(dirname(__DIR__) . '/' . $file);
        preg_match_all('/\$conn->query\("(.*?)"\)/s', $source, $matches);
        foreach ($matches[1] as $sql) {
            if (strpos(ltrim($sql), 'SELECT') !== 0 || strpos($sql, '$') !== false) continue;
            $conn->query('EXPLAIN ' . $sql)->fetchAll();
            check(true, 'Valid cash report SQL in ' . $file);
        }
    }
} finally { $conn->rollBack(); }
echo "Passed {$checks} PayHere checks. Database changes rolled back.\n";
