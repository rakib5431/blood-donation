<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blood Donation Portal</title>

  <style>
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    
    body {
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #ff4b2b, #ff416c);
      color: #fff;
    }

    /* ===== Main Container ===== */
    .container {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      padding: 50px 70px;
      text-align: center;
      transition: transform 0.3s ease-in-out;
    }

    .container:hover {
      transform: scale(1.02);
    }

    
    h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.1rem;
      color: #ffeaea;
      margin-bottom: 40px;
    }


    .btn {
      background: #fff;
      color: #ff4b2b;
      border: none;
      padding: 15px 35px;
      font-size: 1.1rem;
      font-weight: bold;
      border-radius: 30px;
      cursor: pointer;
      transition: all 0.3s ease-in-out;
      margin: 10px;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background: #ff4b2b;
      color: #fff;
      box-shadow: 0 5px 15px rgba(255, 75, 43, 0.4);
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Blood Donation Portal</h1>
    <p>Be a hero — donate blood and save lives.</p>
    <a href="register.php" class="btn">Register</a>
    <a href="login.php" class="btn">Login</a>
  </div>
</body>
</html>


<!-- comment -->