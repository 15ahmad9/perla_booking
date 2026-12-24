<?php header("Location: booking.php" . (isset($_SERVER["QUERY_STRING"]) && $_SERVER["QUERY_STRING"] !== "" ? "?" . $_SERVER["QUERY_STRING"] : ""));
exit;
