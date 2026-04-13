<?php
require_once 'includes/config.php';

require_once 'includes/functions.php';

$result = logoutUserRole();

$_SESSION['message'] = $result['message'];
$_SESSION['message_type'] = 'success';

header('Location: login.php');
exit();
?>
