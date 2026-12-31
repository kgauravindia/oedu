<?php
// database/allow_null_user_email.php — Allow NULL email in `user` table and clear virtual student_*@oedu.in emails
require_once dirname(__DIR__) . '/includes/db.php';

$pdo->exec("ALTER TABLE `user` MODIFY `email` VARCHAR(255) NULL DEFAULT NULL");
$affected = $pdo->exec("UPDATE `user` SET `email` = NULL WHERE `email` LIKE 'student\\_%@oedu.in'");

echo "Updated `user.email` to allow NULL. Cleared {$affected} virtual email(s).\n";
