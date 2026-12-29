<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/db_connect.php';

try {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        throw new Exception('You must be signed in to delete a reservation.');
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        throw new Exception('Invalid request method.');
    }

    $remark = trim($_POST['remark'] ?? '');
    $remarkLength = function_exists('mb_strlen') ? mb_strlen($remark, 'UTF-8') : strlen($remark);
    if ($remark === '' || $remarkLength > 2000) {
        http_response_code(400);
        throw new Exception('A deletion remark of up to 2000 characters is required.');
    }

    $rawIds = $_POST['ids'] ?? (isset($_POST['id']) ? [$_POST['id']] : []);
    if (!is_array($rawIds) || count($rawIds) === 0 || count($rawIds) > 500) {
        http_response_code(400);
        throw new Exception('Select between 1 and 500 reservations to delete.');
    }

    $ids = [];
    foreach ($rawIds as $rawId) {
        $id = filter_var($rawId, FILTER_VALIDATE_INT);
        if ($id === false || $id <= 0) {
            http_response_code(400);
            throw new Exception('One or more reservation ids are invalid.');
        }
        $ids[] = $id;
    }
    $ids = array_values(array_unique($ids));

    $conn->exec("
        CREATE TABLE IF NOT EXISTS deleted_reservations (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            booking_number VARCHAR(255) NOT NULL,
            deleted_by BIGINT UNSIGNED NOT NULL,
            deleted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            remark TEXT NOT NULL,
            INDEX idx_deleted_reservations_booking_number (booking_number),
            INDEX idx_deleted_reservations_deleted_at (deleted_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $conn->beginTransaction();

    $checkStmt = $conn->prepare("SELECT id, reference_number FROM reserved_slots WHERE booking_status = 'pending' AND id IN ($placeholders) FOR UPDATE");
    $checkStmt->execute($ids);
    $pendingBookings = $checkStmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($pendingBookings) !== count($ids)) {
        $conn->rollBack();
        http_response_code(409);
        throw new Exception('Only pending bookings can be deleted. Refresh the page and try again.');
    }

    $auditStmt = $conn->prepare('INSERT INTO deleted_reservations (booking_number, deleted_by, remark) VALUES (:booking_number, :deleted_by, :remark)');
    foreach ($pendingBookings as $booking) {
        $auditStmt->execute([
            ':booking_number' => $booking['reference_number'],
            ':deleted_by' => (int) $_SESSION['user_id'],
            ':remark' => $remark,
        ]);
    }

    $stmt = $conn->prepare("DELETE FROM reserved_slots WHERE booking_status = 'pending' AND id IN ($placeholders)");
    $stmt->execute($ids);

    $deletedCount = $stmt->rowCount();
    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => $deletedCount === 1
            ? 'Reservation deleted successfully.'
            : "$deletedCount reservations deleted successfully.",
        'deletedCount' => $deletedCount
    ]);
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    if (http_response_code() < 400) {
        http_response_code(500);
    }
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
