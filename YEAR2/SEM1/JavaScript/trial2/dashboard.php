<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// ... (Rest of the code for dashboard, post creation, search, and deletion)