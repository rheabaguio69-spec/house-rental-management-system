<?php
require_once(__DIR__ . "/../includes/auth.php");
require_once(__DIR__ . "/../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);

    try {
        $conn->beginTransaction();

        $stmt = $conn->prepare("SELECT name FROM house_rental.house_types WHERE id = ?");
        $stmt->execute([$id]);
        $house_type_name = $stmt->fetchColumn();

        if ($house_type_name !== false) {
            $stmt = $conn->prepare("DELETE FROM house_rental.houses WHERE house_type = ?");
            $stmt->execute([$house_type_name]);

            $stmt = $conn->prepare("DELETE FROM house_rental.house_types WHERE id = ?");
            $stmt->execute([$id]);
        }

        $conn->commit();
    } catch (Exception $e) {
        $conn->rollBack();
        die("Delete failed: " . $e->getMessage());
    }

    header("Location: house_types.php");
    exit;
}

?>
