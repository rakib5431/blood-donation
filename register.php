<?php
include('connection.php'); 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $blood_group = $_POST['blood_group'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $future_donor = $_POST['future_donor'];
    $contact = $_POST['contact'];

    
    $perm_division = $_POST['perm_division'];
    $perm_district = $_POST['perm_district'];
    $perm_upazila = $_POST['perm_upazila'];

    
    $curr_division = $_POST['curr_division'];
    $curr_district = $_POST['curr_district'];
    $curr_upazila = $_POST['curr_upazila'];

    
    $check = $conn->prepare("SELECT id FROM donors WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "⚠️ Username already exists! Please choose another.";
    } else {
        // Insert data
        $sql = "INSERT INTO donors (name, phone, blood_group, username, password, age, gender, future_donor, contact, 
                perm_division, perm_district, perm_upazila, curr_division, curr_district, curr_upazila)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssssisssssssss",
            $name,
            $phone,
            $blood_group,
            $username,
            $password,
            $age,
            $gender,
            $future_donor,
            $contact,
            $perm_division,
            $perm_district,
            $perm_upazila,
            $curr_division,
            $curr_district,
            $curr_upazila
        );

        if ($stmt->execute()) {
            $message = "✅ Registration successful! <br> <a href='login.php' style='color:#fff;text-decoration:underline;'>Click here to login</a>";
        } else {
            $message = "❌ Error: " . $stmt->error;
        }
    }

    $check->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Blood Donation Portal</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #ff4b2b, #ff416c);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: auto;
      padding: 30px 0;
    }

    .container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(8px);
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      width: 450px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: none;
      border-radius: 5px;
    }

    input[type="radio"] {
      width: auto;
      margin-right: 5px;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    input[type="submit"] {
      background: #fff;
      color: #ff4b2b;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    input[type="submit"]:hover {
      background: #ff4b2b;
      color: #fff;
    }

    .message {
      text-align: center;
      margin-bottom: 15px;
      color: #fff;
      font-weight: bold;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #fff;
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Donor Registration</h2>
    <div class="message"><?= $message ?></div>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="phone" placeholder="Phone Number" required>

      
      <select name="blood_group" required>
        <option value="">Select Blood Group</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
      </select>

      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="number" name="age" placeholder="Age" required>
      <select name="gender" required>
        <option value="">Select Gender</option>
        <option>Male</option><option>Female</option><option>Other</option>
      </select>
      <input type="text" name="contact" placeholder="Email or Contact Info" required>

      <!-- Future Donor Radio Buttons -->
      <label>Do you want to be a donor in future?</label>
      <input type="radio" name="future_donor" value="Yes" required> Yes
      <input type="radio" name="future_donor" value="No" required> No

      <!-- Permanent Address -->
      <h4>Permanent Address</h4>
      <select id="perm_division" name="perm_division" required></select>
      <select id="perm_district" name="perm_district" required></select>
      <select id="perm_upazila" name="perm_upazila" required></select>

      
      <h4>Current Address</h4>
      <select id="curr_division" name="curr_division" required></select>
      <select id="curr_district" name="curr_district" required></select>
      <select id="curr_upazila" name="curr_upazila" required></select>

      <input type="submit" value="Register">
    </form>

    <div class="login-link">
      Already registered? <a href="login.php">Go to Login</a>
    </div>
  </div>

  <script>
  const data = {
    "Dhaka": {
      "Dhaka": ["Dhanmondi","Mirpur","Gulshan","Uttara","Banani","Mohammadpur","Rampura","Tejgaon","Savar","Keraniganj"],
      "Gazipur": ["Tongi","Kaliakoir","Sreepur","Kapasia","Kaliganj","Rajendrapur","Chandona","Pubail","Konabari","Baria"],
      "Narayanganj": ["Araihazar","Rupganj","Sonargaon","Fatullah","Siddhirganj","Kanchpur","Bandar","Pagla","Alirtek","Baidderbazar"]
    },
    "Chittagong": {
      "Chittagong": ["Pahartali","Kotwali","Panchlaish","Halishahar","Double Mooring","Patenga","Bakalia","Sitakunda","Boalkhali","Anwara"],
      "Cox's Bazar": ["Teknaf","Ukhiya","Ramu","Chakaria","Pekua","Maheshkhali","Kutubdia","Eidgaon","Khurushkul","Kolatoli"]
    },
    "Khulna": {
      "Khulna": ["Khalishpur","Daulatpur","Sonadanga","Batiaghata","Dighalia","Rupsha","Paikgacha","Terkhada","Phultala","Dumuria"]
    },
    "Rajshahi": {
      "Rajshahi": ["Boalia","Rajpara","Paba","Tanore","Godagari","Bagha","Charghat","Durgapur","Mohanpur","Bagmara"]
    },
    "Barisal": {
      "Barisal": ["Kotwali","Airport","Banaripara","Bakerganj","Muladi","Mehendiganj","Gournadi","Babuganj","Agailjhara","Wazirpur"]
    },
    "Sylhet": {
      "Sylhet": ["South Surma","Beanibazar","Golapganj","Bishwanath","Companiganj","Kanaighat","Zakiganj","Jaintapur","Dakshin Surma","Osmani Nagar"]
    },
    "Rangpur": {
      "Rangpur": ["Badarganj","Gangachara","Kaunia","Mithapukur","Pirgachha","Pirganj","Taraganj","Haragachh","Rangpur Sadar","Pairabandh"]
    },
    "Mymensingh": {
      "Mymensingh": ["Muktagachha","Trishal","Bhaluka","Ishwarganj","Phulpur","Gaffargaon","Haluaghat","Dhobaura","Gouripur","Tarakanda"]
    }
  };

  const populateDivisions = (divisionSelect) => {
    divisionSelect.innerHTML = "<option value=''>Select Division</option>";
    for (const division in data) {
      let option = document.createElement("option");
      option.value = division;
      option.textContent = division;
      divisionSelect.appendChild(option);
    }
  };

  const handleAddressChange = (divisionSelect, districtSelect, upazilaSelect) => {
    divisionSelect.addEventListener("change", () => {
      districtSelect.innerHTML = "<option value=''>Select District</option>";
      upazilaSelect.innerHTML = "<option value=''>Select Upazila</option>";
      const selectedDivision = divisionSelect.value;
      if (selectedDivision && data[selectedDivision]) {
        const districts = data[selectedDivision];
        for (const district in districts) {
          let option = document.createElement("option");
          option.value = district;
          option.textContent = district;
          districtSelect.appendChild(option);
        }
      }
    });

    districtSelect.addEventListener("change", () => {
      upazilaSelect.innerHTML = "<option value=''>Select Upazila</option>";
      const selectedDivision = divisionSelect.value;
      const selectedDistrict = districtSelect.value;
      if (selectedDivision && selectedDistrict && data[selectedDivision][selectedDistrict]) {
        const upazilas = data[selectedDivision][selectedDistrict];
        upazilas.forEach(u => {
          let option = document.createElement("option");
          option.value = u;
          option.textContent = u;
          upazilaSelect.appendChild(option);
        });
      }
    });
  };

  // Permanent Address
  const permDivision = document.getElementById("perm_division");
  const permDistrict = document.getElementById("perm_district");
  const permUpazila = document.getElementById("perm_upazila");
  populateDivisions(permDivision);
  handleAddressChange(permDivision, permDistrict, permUpazila);

  // Current Address
  const currDivision = document.getElementById("curr_division");
  const currDistrict = document.getElementById("curr_district");
  const currUpazila = document.getElementById("curr_upazila");
  populateDivisions(currDivision);
  handleAddressChange(currDivision, currDistrict, currUpazila);
</script>

</body>
</html>
