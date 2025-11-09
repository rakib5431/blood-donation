<?php
include('hospital_connection.php');

$division = $_POST['division'] ?? '';
$district = $_POST['district'] ?? '';
$upazila = $_POST['upazila'] ?? '';

// Example query (adjust to your database)
$sql = "SELECT * FROM hospitals WHERE division=? AND district=? AND upazila=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $division, $district, $upazila);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div class='hospital-item'>" . htmlspecialchars($row['hospital_name']) . "</div>";
  }
} else {
  echo "<p>No hospitals found in this area.</p>";
}
?>
