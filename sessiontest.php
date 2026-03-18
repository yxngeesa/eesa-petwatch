<?php

session_start();

if (!isset($_SESSION['working'])) {
    $_SESSION['working'] = true;
    echo "Session created. Refresh this page.";
} else {
    echo "✅ Session is working correctly.";
}
