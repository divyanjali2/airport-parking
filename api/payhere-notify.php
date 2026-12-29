<?php
require_once __DIR__ . '/../assets/includes/payhere.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
try {
    $c = \AirportPayHere\ready();
    if (!\AirportPayHere\verify($c, $_POST)) { http_response_code(400); exit('Invalid notification'); }
    require __DIR__ . '/../assets/includes/db_connect.php';
    $conn->beginTransaction();
    \AirportPayHere\applyNotification($conn, $_POST);
    $conn->commit();
    echo 'OK';
} catch (Throwable $e) {
    if (isset($conn) && $conn->inTransaction()) $conn->rollBack();
    error_log('[payhere] Notification could not be processed.');
    http_response_code($e instanceof InvalidArgumentException ? 400 : 500);
}
