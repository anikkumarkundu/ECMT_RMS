<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Result Management System</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    nav {
      background: #2c3e50;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
      flex-wrap: wrap; /* responsive fix */
    }
    nav .logo {
      font-size: 1.4rem;
      font-weight: bold;
    }
    nav .user {
      font-size: 1rem;
    }

    /* Main Content */
    .container {
      flex: 1;
      max-width: 1200px;
      margin: 40px auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      padding: 30px 20px;
      border-radius: 10px;
      text-align: center;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card h3 {
      margin-bottom: 10px;
      color: #2c3e50;
    }
    .card p {
      font-size: 0.9rem;
      margin-bottom: 15px;
      color: #555;
    }
    .card a {
      display: inline-block;
      padding: 10px 20px;
      background:#2c3e50;/* #1abc9c*/
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-size: 0.9rem;
      transition: background 0.3s;
    }
    .card a:hover {
      background: #34495e; /*#16a085>*/
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
    }

    /* ✅ Responsive */
    @media (max-width: 768px) {
      nav {
        flex-direction: row;
        align-items: flex-start;
      }
      nav .user {
        margin-top: 8px;
      }
      .container {
        margin: 20px auto;
        grid-template-columns: 1fr;
        gap: 15px;
      }
      .card {
        padding: 20px 15px;
      }
    }

    @media (max-width: 480px) {
      nav .logo {
        font-size: 1.2rem;
      }
      nav .user {
        font-size: 0.9rem;
      }
      .card h3 {
        font-size: 1.1rem;
      }
      .card p {
        font-size: 0.8rem;
      }
      .card a {
        padding: 8px 15px;
        font-size: 0.8rem;
      }
      .card a:hover{
        background: #34495e; /*#16a085;*/
      }
      footer {
        font-size: 0.85rem;
      }
    }

    .logo{
    letter-spacing: 2px;
  }
  </style>
  
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">ECMT RMS</div>
    <div class="user"><p id="date"></p> </div>
  </nav>

  <script>
    // Display current date
    const dateElement = document.getElementById('date');
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const today = new Date();
    dateElement.textContent = "Date : " +today.toLocaleDateString(undefined, options);
  </script>

  <!-- Body Content -->

  <div class="container">
    <!-- <div class="card">
      <h3>Check Results</h3>
      <p>View semester wise results by entering your Roll/Reg No.</p>
      <a href="check_result.php">View Results</a>
    </div> -->

    <div class="card">
      <h3>Student Login</h3>
      <p>Login with your Roll/Reg No and password to access marksheet.</p>
      <a href="student_login.php">Login</a>
    </div>

    <div class="card">
      <h3>Teacher Login</h3>
      <p>Teachers can enter marks, update records, and see student performance.</p>
      <a href="teacher_login.php">Login</a>
    </div>

    <div class="card">
      <h3>Admin Login</h3>
      <p>Admin can manage departments, semesters, students, teachers, and results.</p>
      <a href="admin_login.php">Login</a>
    </div>

    <div class="card">
      <h3>Notices</h3>
      <p>Check exam notifications, schedules, and latest result updates.</p>
      <a href="notices.php">View Notices</a>
    </div>

    <div class="card">
      <h3>Contact</h3>
      <p>Need help? Contact support for login or technical issues.</p>
      <a href="contactUs.php">Contact Us</a>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Eminent College of Management and Technology | All Rights Reserved</p>
  </footer>

</body>
</html>
