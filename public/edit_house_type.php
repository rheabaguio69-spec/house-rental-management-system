<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $new_name = trim($_POST['house_type'] ?? '');

    if ($id > 0 && $new_name !== '') {
        $stmt = $conn->prepare("UPDATE house_types SET name = ? WHERE id = ?");
        try {
            $stmt->execute([$new_name, $id]);
            header("Location: /public/house_types.php");
            exit;
        } catch (PDOException $e) {
            header("Location: /public/house_types.php?error=update_failed");
            exit;
        }
    } else {
        header("Location: /public/house_types.php?error=invalid_input");
        exit;
    }
} else {
    header("Location: /public/house_types.php");
    exit;
}
?>
