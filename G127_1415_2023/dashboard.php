<?php
// dashboard.php
session_start();

// ... (database connection code)

if (isset($_POST['data_field1'])) {
    // ... (query to insert data into the data table)
}

if (isset($_POST['search_query'])) {
    $search_query = $_POST['search_query'];
    // ... (query to search data based on the query)
}

// ... (query to fetch and display data)
// dashboard.php (or a separate delete.php)
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    // ... (query to delete data from the data table)
    header('Location: dashboard.php');
}
?>