<?php
session_start();
include('connection.php');

// If user not logged in, redirect to login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM donors WHERE username = '$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $donor = $result->fetch_assoc();
} else {
    echo "User not found!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - Blood Donation Portal</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #ff4b2b, #ff416c);
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }

  .dashboard {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(8px);
    border-radius: 20px;
    padding: 30px 40px;
    width: 520px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    text-align: center;
  }

  h2 {
    margin-bottom: 15px;
  }

  .info {
    text-align: left;
    background: rgba(255, 255, 255, 0.1);
    padding: 15px;
    border-radius: 10px;
  }

  .info p {
    margin: 6px 0;
  }

  .buttons {
    margin-top: 20px;
  }

  .btn {
    display: inline-block;
    padding: 12px 25px;
    margin: 10px;
    border: none;
    border-radius: 10px;
    background: #fff;
    color: #ff416c;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
  }

  .btn:hover {
    background: #ff416c;
    color: #fff;
  }

  a.logout {
    display: inline-block;
    background: #fff;
    color: #ff4b2b;
    text-decoration: none;
    font-weight: bold;
    margin-top: 25px;
    padding: 10px 20px;
    border-radius: 8px;
    transition: 0.3s;
  }

  a.logout:hover {
    background: #ff4b2b;
    color: #fff;
  }
</style>
</head>
<body>

<div class="dashboard">
  <h2>Welcome, <?= htmlspecialchars($donor['name']) ?></h2>

  <div class="info">
    <p><strong>Username:</strong> <?= htmlspecialchars($donor['username']) ?></p>
    <p><strong>Blood Group:</strong> <?= htmlspecialchars($donor['blood_group']) ?></p>
    <p><strong>Age:</strong> <?= htmlspecialchars($donor['age']) ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars($donor['gender']) ?></p>
    <p><strong>Contact:</strong> <?= htmlspecialchars($donor['contact']) ?></p>
    <p><strong>Phone:</strong> <?= htmlspecialchars($donor['phone']) ?></p>
    <p><strong>Future Donor:</strong> <?= htmlspecialchars($donor['future_donor']) ?></p>
    <hr>
    <p><strong>Permanent Address:</strong> <?= htmlspecialchars($donor['perm_upazila']) ?>, <?= htmlspecialchars($donor['perm_district']) ?>, <?= htmlspecialchars($donor['perm_division']) ?></p>
    <p><strong>Current Address:</strong> <?= htmlspecialchars($donor['curr_upazila']) ?>, <?= htmlspecialchars($donor['curr_district']) ?>, <?= htmlspecialchars($donor['curr_division']) ?></p>
  </div>

  <div class="buttons">
    <a href="donate_blood.php" class="btn">Donate Blood</a>
    <a href="receive.php" class="btn">Request For Blood </a>
  </div>

  <a href="logout.php" class="logout">Logout</a>
</div>

</body>
</html>
