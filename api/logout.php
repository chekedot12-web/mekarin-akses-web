<?php
// Clear auth cookie for Vercel serverless environment
setcookie('admin_auth', '', time() - 3600, '/', '', true, true);
header('Location: /api/login.php');
exit();
?>

