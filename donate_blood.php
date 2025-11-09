<?php
session_start();
include('hospital_connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Donate Blood - Select Location</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f0f8ff, #ffe6e6);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .container {
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
      width: 450px;
      text-align: center;
    }

    h2 {
      margin-bottom: 20px;
      color: #e63946;
    }

    select {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      outline: none;
      font-size: 15px;
    }

    button {
      background: #e63946;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      margin-top: 10px;
      transition: 0.3s;
    }

    button:hover {
      background: #b5171b;
    }

    .hospital-list {
      margin-top: 20px;
    }

    .hospital-item {
      background: #ffe6e6;
      margin: 8px 0;
      padding: 10px;
      border-radius: 8px;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2><i class="fa-solid fa-hand-holding-medical"></i> Donate Blood</h2>
    <p>Select your nearby location:</p>

    <form>
      <select id="division">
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

      <select id="district">
        <option value="">Select District</option>
      </select>

      <select id="upazila">
        <option value="">Select Upazila</option>
      </select>

      <button type="button" onclick="loadHospitals()">Find Hospitals</button>
    </form>

    <div class="hospital-list" id="hospitalList"></div>
  </div>

  <script>
    // Districts under each division
    const districtData = {
  "Dhaka": [
    "Dhaka", "Gazipur", "Kishoreganj", "Manikganj", "Munshiganj",
    "Narayanganj", "Narsingdi", "Rajbari", "Shariatpur", "Tangail", "Faridpur", "Gopalganj", "Madaripur"],

  "Chittagong": ["Bandarban", "Brahmanbaria", "Chandpur", "Chittagong", "Comilla",
    "Cox's Bazar", "Feni", "Khagrachari", "Lakshmipur", "Noakhali", "Rangamati"],

  "Rajshahi": ["Bogra", "Joypurhat", "Naogaon", "Natore", "Chapainawabganj", "Pabna", "Rajshahi", "Sirajganj"],
  
  "Khulna": [
    "Bagerhat", "Chuadanga", "Jessore", "Jhenaidah", "Khulna", "Kushtia", "Magura", "Meherpur", "Narail", "Satkhira"
  ],
  "Barisal": [
    "Barguna", "Barisal", "Bhola", "Jhalokathi", "Patuakhali", "Pirojpur"
  ],
  "Sylhet": [
    "Habiganj", "Moulvibazar", "Sunamganj", "Sylhet"
  ],
  "Rangpur": [
    "Dinajpur", "Gaibandha", "Kurigram", "Lalmonirhat", "Nilphamari", "Panchagarh", "Rangpur", "Thakurgaon"
  ],
  "Mymensingh": [
    "Jamalpur", "Mymensingh", "Netrokona", "Sherpur"
  ]
};


    // Upazilas under each district
    const upazilaData = {
  "Dhaka": ["Dhamrai", "Dohar", "Keraniganj", "Nawabganj", "Savar"],
  "Gazipur": ["Gazipur Sadar", "Kaliakoir", "Kaliganj", "Kapasia", "Sreepur"],
  "Narayanganj": ["Araihazar", "Bandar", "Narayanganj Sadar", "Rupganj", "Sonargaon"],
  "Narsingdi": ["Belabo", "Monohardi", "Narsingdi Sadar", "Palash", "Raipura", "Shibpur"],
  "Tangail": ["Basail", "Bhuapur", "Dhanbari", "Gopalpur", "Ghatail", "Kalihati", "Madhupur", "Mirzapur", "Nagarpur", "Shakhipur", "Tangail Sadar"],
  // and so on…
};


    // Populate districts
    document.getElementById('division').addEventListener('change', function() {
      const division = this.value;
      const districtSelect = document.getElementById('district');
      districtSelect.innerHTML = "<option value=''>Select District</option>";
      if (division && districtData[division]) {
        districtData[division].forEach(d => {
          const opt = document.createElement('option');
          opt.value = d;
          opt.textContent = d;
          districtSelect.appendChild(opt);
        });
      }
      document.getElementById('upazila').innerHTML = "<option value=''>Select Upazila</option>";
    });

    // Populate upazilas
    document.getElementById('district').addEventListener('change', function() {
      const district = this.value;
      const upazilaSelect = document.getElementById('upazila');
      upazilaSelect.innerHTML = "<option value=''>Select Upazila</option>";
      if (district && upazilaData[district]) {
        upazilaData[district].forEach(u => {
          const opt = document.createElement('option');
          opt.value = u;
          opt.textContent = u;
          upazilaSelect.appendChild(opt);
        });
      }
    });

    // AJAX to load hospitals
    function loadHospitals() {
      const division = document.getElementById('division').value;
      const district = document.getElementById('district').value;
      const upazila = document.getElementById('upazila').value;

      if (!division || !district || !upazila) {
        alert("Please select all location fields!");
        return;
      }

      const xhr = new XMLHttpRequest();
      xhr.open("POST", "get_hospitals.php", true);
      xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
      xhr.onload = function() {
        document.getElementById('hospitalList').innerHTML = this.responseText;
      }
      xhr.send("division=" + division + "&district=" + district + "&upazila=" + upazila);
    }
  </script>
</body>
</html>
