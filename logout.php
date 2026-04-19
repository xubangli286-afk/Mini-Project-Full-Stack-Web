<!-- Simply unset and destroy the session -->
<?php
	session_start();
	session_unset();
	session_destroy();
	header("Location: index.php");
?>