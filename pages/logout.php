<?php
session_start();

// hapus semua data session (seperti buang kartu nama)
session_destroy();

// paksa browser tidak menyimpan cache halaman ini
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// arahkan ke halaman login
header("Location: ../index.php");
exit;
?>
