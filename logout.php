<?php
// Destroy the session
session_destroy();

// Redirect to the index page with a logout message
header("Location: index.php?logout=success");
exit();
?>