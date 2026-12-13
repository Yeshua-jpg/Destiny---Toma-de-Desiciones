<?php
session_start();
session_unset();
session_destroy();
header('Location: index.html');
exit;
?>

<?php
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit;
?>
