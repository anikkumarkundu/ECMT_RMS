<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Sidebar Layout</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Navbar */
    nav {
      background: #2c3e50;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav .title {
      font-size: 20px;
      font-weight: bold;
    }

    nav .date {
      font-size: 16px;
    }

    /* Layout */
    .main {
      flex: 1;
      display: flex;
      min-height: 0;
    }

    /* Sidebar */
    .sidebar {
      width: 220px;
      background: #34495e;
      color: white;
      padding-top: 20px;
      flex-shrink: 0;
    }

    .sidebar button {
      display: block;
      width: 100%;
      padding: 15px;
      background: none;
      border: none;
      color: white;
      font-size: 16px;
      text-align: left;
      cursor: pointer;
      transition: 0.3s;
    }

    .sidebar button:hover,
    .sidebar button.active {
      background: #3498db;
    }

    /* Content area */
    .content {
      flex: 1;
      padding: 20px;
      background: #ecf0f1;
      overflow-y: auto;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      max-width: 500px;
      margin: auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 15px;
      color: #34495e;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-weight: bold;
      font-size: 14px;
      color: #333;
    }

    input, select {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    button.submit-btn {
      background: #3498db;
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      width: 100%;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
    }

    button.submit-btn:hover {
      background: #2980b9;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: white;
      text-align: center;
      padding: 12px;
      font-size: 14px;
    }

    /* Responsive */
    @media(max-width: 768px) {
      .main {
        flex-direction: column;
      }
      .sidebar {
        width: 100%;
        display: flex;
      }
      .sidebar button {
        flex: 1;
        text-align: center;
      }
    }

     #back{
      color: #fff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="title">Admin Panel</div>
    <p><a id="back"   href="dashboard.php">Back to Home</a></p>
    <div class="date" id="currentDate"></div>
  </nav>

  <!-- Main layout -->
  <div class="main">
    <!-- Sidebar -->
    <div class="sidebar">
      <button class="active" onclick="showForm('studentForm', this)">➕ Add Student</button>
      <button onclick="showForm('teacherForm', this)">➕ Add Teacher</button>
    </div>

    <!-- Content -->
    <div class="content">
      <!-- Student Form -->
      <div id="studentForm" class="card">
        <h2>Register Student</h2>
        <form>
          <label>Student Name</label>
          <input type="text" placeholder="Enter full name" required>

          <label>College ID</label>
          <input type="text" placeholder="Enter College ID" required>

          <label>Mobile Number</label>
          <input type="tel" placeholder="Enter mobile no." required>

          <label>Course</label>
          <select required>
            <option value="">-- Select Course --</option>
            <option>BCA</option>
            <option>BBA</option>
            <option>B.OPT</option>
            <option>B.PHARM</option>
          </select>

          <label>College Email</label>
          <input type="email" placeholder="Enter email" required>

          <label>Password</label>
          <input type="password" placeholder="Create password" required>

          <button type="submit" class="submit-btn">Add Student</button>
        </form>
      </div>

      <!-- Teacher Form -->
      <div id="teacherForm" class="card" style="display:none;">
        <h2>Register Teacher</h2>
        <form>
          <label>Teacher Name</label>
          <input type="text" placeholder="Enter full name" required>

          <label>Teacher ID</label>
          <input type="text" placeholder="Enter Teacher ID" required>

          <label>Mobile Number</label>
          <input type="tel" placeholder="Enter mobile no." required>

          <label>Subject</label>
          <input type="text" placeholder="Enter subject" required>

          <label>Job Title</label>
          <select required>
            <option value="">-- Select Job Title --</option>
            <option>Faculty</option>
            <option>Assistant Professor</option>
            <option>HOD</option>
          </select>

          <label>College Email</label>
          <input type="email" placeholder="Enter email" required>

          <label>Password</label>
          <input type="password" placeholder="Create password" required>

          <button type="submit" class="submit-btn">Add Teacher</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    © 2025 Eminent College of Management and Technology | Admin Panel
  </footer>

  <script>
    // Show current date
    const today = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById("currentDate").textContent = today.toLocaleDateString('en-US', options);

    // Sidebar switching
    function showForm(formId, btn) {
      document.getElementById("studentForm").style.display = "none";
      document.getElementById("teacherForm").style.display = "none";
      document.getElementById(formId).style.display = "block";
      document.querySelectorAll(".sidebar button").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
    }
  </script>

</body>
</html>
