<?php
// Database connection details
$servername = "localhost";
$username = "hadil";   // Replace with your MySQL username
$password = "123456";  // Replace with your MySQL password
$dbname = "univ";   // Replace with your database name

// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Fetch total number of applications
$sql_total = "SELECT COUNT(*) as total FROM candidature";
$total_result = $conn->query($sql_total);
$total = ($total_result) ? $total_result->fetch_assoc()['total'] : 0;

// Fetch accepted applications
$sql_acceptes = "SELECT COUNT(*) as acceptes FROM candidature WHERE status = 'acceptée'";
$acceptes_result = $conn->query($sql_acceptes);
$acceptes = ($acceptes_result) ? $acceptes_result->fetch_assoc()['acceptes'] : 0;

// Fetch rejected applications
$sql_refusees = "SELECT COUNT(*) as refusees FROM candidature WHERE status = 'refusée'";
$refusees_result = $conn->query($sql_refusees);
$refusees = ($refusees_result) ? $refusees_result->fetch_assoc()['refusees'] : 0;

// Fetch unread notifications
$sql_notifications = "SELECT COUNT(*) as unread_count FROM notification WHERE status = 'unread'";
$notifications_result = $conn->query($sql_notifications);
$unreadCount = ($notifications_result) ? $notifications_result->fetch_assoc()['unread_count'] : 0;

// Optional: Fetch data for the monthly chart (e.g., by month)
$monthly_data = [];
$sql_monthly = "SELECT MONTH(date_candidature) as month, COUNT(*) as count FROM candidature GROUP BY MONTH(date_candidature)";
$monthly_result = $conn->query($sql_monthly);
while ($row = $monthly_result->fetch_assoc()) {
    $monthly_data[] = $row['count'];
}

// Close connection
$conn->close();

// Return data as JSON for the frontend
echo json_encode([
    'total' => $total,
    'acceptes' => $acceptes,
    'refusees' => $refusees,
    'unread_count' => $unreadCount,
    'monthly' => $monthly_data
]);
?>
