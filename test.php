<?php
$hash = '$2y$10$B/67IqtKZDDgvyUAYyJ3vOBhG1Acc3oZYNPfg6x4pqD2naDjANAPq'; 
$input_password = 'admin123'; 

if (password_verify($input_password, $hash)) {
    echo "Password matches!";
} else {
    echo "Password does NOT match.";
}
