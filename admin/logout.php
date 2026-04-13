<?php
// admin/logout.php
require_once '../includes/config.php';

$result = logoutAdmin();

$_SESSION['message'] = $result['message'];
$_SESSION['message_type'] = 'success';

header('Location: login.php');
exit();
?>