<?php
// Clear auth cookie for Vercel serverless environment
setcookie('mekarin_admin', '', time() - 3600, '/', '', true, true);
header('Location: /login.php');
exit();
?>

