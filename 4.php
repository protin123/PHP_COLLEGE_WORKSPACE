// Simple PHP browser detection script
<?php
$userAgent = $_SERVER['HTTP_USER_AGENT'];
echo "Your User-Agent is: " . htmlspecialchars($userAgent);
?>
