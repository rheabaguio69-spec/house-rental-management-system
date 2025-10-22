<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $new_name = trim($_POST['houses'] ?? '');

    if ($id > 0 && $new_name !== '') {
        $stmt = $conn->prepare("UPDATE houses SET type = ? status = ? WHERE id = ?");
        try {
            $stmt->execute([$new_name, $id]);
            header("Location: /public/edit_houses.php");
            exit;
        } catch (PDOException $e) {
            header("Location: /public/edit_houses.php?error=update_failed");
            exit;
        }
    } else {
        header("Location: /public/edit_houses.php?error=invalid_input");
        exit;
    }
} else {
    header("Location: /public/edit_houses.php");
    exit;
}
?>
