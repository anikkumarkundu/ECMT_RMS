<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>College Notices</title>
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
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav .logo {
      font-weight: bold;
      font-size: 1.2rem;
    }
    nav .user {
      font-size: 0.95rem;
    }

    /* Notice Section */
    .container {
      flex: 1;
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 15px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    .notice-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 20px;
    }

    .notice-card {
      background: #fff;
      border-radius: 8px;
      padding: 20px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      transition: transform 0.2s ease;
    }

    .notice-card:hover {
      transform: translateY(-5px);
    }

    .notice-card h3 {
      color: #2c3e50;
      margin-bottom: 10px;
    }

    .date {
      font-size: 0.85rem;
      color: #777;
      margin-bottom: 15px;
    }

    .description {
      font-size: 0.95rem;
      color: #333;
      margin-bottom: 10px;
    }

    .btn-download {
      display: inline-block;
      padding: 8px 12px;
      background: #2c3e50;
      color: #fff;
      font-size: 0.85rem;
      border-radius: 5px;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn-download:hover {
      background: #1a252f;
    }

    /* Add New Notice (visible only for admin/teacher) */
    .add-notice {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 20px;
    }
    .add-notice button {
      padding: 10px 16px;
      background: #27ae60;
      border: none;
      color: #fff;
      font-size: 0.9rem;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    .add-notice button:hover {
      background: #1e8449;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 12px;
      margin-top: auto;
    }

    #back{
        color: #fff;
    }
    .logo{
    letter-spacing: 2px;
  }
  </style>
</head>
<body>

  <nav>
    <div class="logo">ECMT RMS</div>
    <p><a id="back"   href="dashboard.php">Back to Home</a></p>
    <div class="user">Welcome, Anik Kundu</div>
  </nav>

  <div class="container">
    <h2>College Notices</h2>

    <!-- Admin/Teacher can see this button -->
    <div class="add-notice">
      <button>Add New Notice</button>
    </div>

    <div class="notice-grid">
      <div class="notice-card">
        <h3>Semester Exam Schedule</h3>
        <div class="date">Published: 23 Aug 2025</div>
        <div class="description">
          The semester exams will begin from 1st September. Detailed schedule is attached.
        </div>
        <a href="#" class="btn-download">Download PDF</a>
      </div>

      <div class="notice-card">
        <h3>Holiday Announcement</h3>
        <div class="date">Published: 20 Aug 2025</div>
        <div class="description">
          College will remain closed on 15th August due to Independence Day celebrations.
        </div>
      </div>

      <div class="notice-card">
        <h3>Sports Event Registration</h3>
        <div class="date">Published: 18 Aug 2025</div>
        <div class="description">
          Students are invited to register for the upcoming annual sports meet.
        </div>
        <a href="#" class="btn-download">Register Now</a>
      </div>
    </div>
  </div>

  <footer>
    &copy; 2025 Eminent College of Management and Technology | All Rights Reserved.
  </footer>

</body>
</html>
