<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "blood_donation_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Search handling
$donors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
  $blood_group = $_POST['blood_group'];
  $division    = $_POST['division'];
  $district    = $_POST['district'];
  $upazila     = $_POST['upazila'];

  $stmt = $conn->prepare("
      SELECT name, phone, contact
      FROM donors
      WHERE curr_division = ?
        AND curr_district = ?
        AND curr_upazila = ?
        AND blood_group = ?
        AND future_donor = 'Yes'
  ");
  $stmt->bind_param("ssss", $division, $district, $upazila, $blood_group);
  $stmt->execute();
  $result = $stmt->get_result();

  while ($row = $result->fetch_assoc()) {
    $donors[] = $row;
  }

  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Request For Blood</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #fff5f5, #f0f8ff);
      padding: 40px;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
    }
    .container {
      background: #fff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,0,0,0.1);
      width: 600px;
    }
    h2 {
      text-align: center;
      color: #e63946;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    select, button {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
    }
    button {
      background: #e63946;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 20px;
    }
    button:hover {
      background: #b5171b;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: left;
    }
    th {
      background-color: #f8f8f8;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
  </style>

  <script>
    const districtData = {
      "Dhaka": ["Gazipur", "Narayanganj", "Tangail", "Narsingdi", "Dhaka"],
      "Chittagong": ["Cox's Bazar", "Feni", "Khagrachari", "Chittagong", "Lakshmipur"],
      "Rajshahi": ["Naogaon", "Natore", "Pabna"],
      "Khulna": ["Bagerhat", "Jessore", "Satkhira"],
      "Barisal": ["Bhola", "Patuakhali", "Jhalokathi"],
      "Sylhet": ["Habiganj", "Moulvibazar", "Sunamganj"],
      "Rangpur": ["Dinajpur", "Kurigram", "Gaibandha"],
      "Mymensingh": ["Netrokona", "Sherpur", "Jamalpur"]
    };

    const upazilaData = {
      "Gazipur": ["Sreepur", "Kaliakair", "Kapasia"],
      "Narayanganj": ["Sonargaon", "Rupganj", "Araihazar"],
      "Narsingdi" : ["Monohardi", "Raipur"],
      "Dhaka": ["Tongi", "West Panthapath", "Gulshan-2", "Dhaka Sadar", "Bashundhara"],
      "Tangail": ["Madhupur", "Mirzapur", "Ghatail", "Dhanbari"],
      "Cox's Bazar": ["Teknaf", "Ukhiya", "Ramu"],
      "Chittagong": ["Kotwali", "Anwara", "Patiya", "Patenga"],
      "Feni": ["Chhagalnaiya", "Sonagazi", "Daganbhuiyan"],
      "Khagrachari": ["Dighinala", "Panchari", "Laxmichhari"],
      "Rangpur": ["Rangpur Sadar", "Gangachara", "Badarganj"],
      "Dinajpur": ["Birganj", "Parbatipur", "Bochaganj"]
    };

    function updateDistricts() {
      const division = document.getElementById("division").value;
      const districtSelect = document.getElementById("district");
      districtSelect.innerHTML = "<option value=''>Select District</option>";

      if (districtData[division]) {
        districtData[division].forEach(district => {
          const option = document.createElement("option");
          option.value = district;
          option.text = district;
          districtSelect.appendChild(option);
        });
      }
      document.getElementById("upazila").innerHTML = "<option value=''>Select Upazila</option>";
    }

    function updateUpazilas() {
      const district = document.getElementById("district").value;
      const upazilaSelect = document.getElementById("upazila");
      upazilaSelect.innerHTML = "<option value=''>Select Upazila</option>";

      if (upazilaData[district]) {
        upazilaData[district].forEach(upazila => {
          const option = document.createElement("option");
          option.value = upazila;
          option.text = upazila;
          upazilaSelect.appendChild(option);
        });
      }
    }
  </script>
</head>

<body>
  <div class="container">
    <h2>Request For Blood</h2>

    <form method="POST" action="">
      <label>Blood Group:</label>
      <select name="blood_group" required>
        <option value="">Select Blood Group</option>
        <option value="A+">A+</option>
        <option value="A-">A-</option>
        <option value="B+">B+</option>
        <option value="B-">B-</option>
        <option value="AB+">AB+</option>
        <option value="AB-">AB-</option>
        <option value="O+">O+</option>
        <option value="O-">O-</option>
      </select>

      <label>Division:</label>
      <select id="division" name="division" onchange="updateDistricts()" required>
        <option value="">Select Division</option>
        <option value="Dhaka">Dhaka</option>
        <option value="Chittagong">Chittagong</option>
        <option value="Rajshahi">Rajshahi</option>
        <option value="Khulna">Khulna</option>
        <option value="Barisal">Barisal</option>
        <option value="Sylhet">Sylhet</option>
        <option value="Rangpur">Rangpur</option>
        <option value="Mymensingh">Mymensingh</option>
      </select>

      <label>District:</label>
      <select id="district" name="district" onchange="updateUpazilas()" required>
        <option value="">Select District</option>
      </select>

      <label>Upazila:</label>
      <select id="upazila" name="upazila" required>
        <option value="">Select Upazila</option>
      </select>

      <button type="submit" name="search">Search</button>
    </form>

    <?php if (isset($_POST['search'])): ?>
      <hr>
      <h3>Search Results:</h3>
      <?php if (count($donors) > 0): ?>
        <table>
          <tr><th>Name</th><th>Phone</th><th>Email</th></tr>
          <?php foreach ($donors as $donor): ?>
            <tr>
              <td><?= htmlspecialchars($donor['name']); ?></td>
              <td><?= htmlspecialchars($donor['phone']); ?></td>
              <td><?= htmlspecialchars($donor['contact']); ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      <?php else: ?>
        <p>No donors found for the selected criteria.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>
