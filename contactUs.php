<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif;}
    body{background:#f4f6f9;color:#333;}
    
    nav{
      background:#2c3e50;
      color:#fff;
      padding:12px 20px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:nowrap; /* no wrapping */
    }
    nav .college-name{font-size:1.2rem;font-weight:bold;white-space:nowrap;}
    nav a{
      color:#fff;
      text-decoration:none;
      font-size:1rem;
      transition:0.3s;
      white-space:nowrap;
    }
    nav a:hover{text-decoration:underline;}

    .container{
      max-width:700px;
      margin:30px auto;
      padding:20px;
      background:#fff;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      border-radius:10px;
    }
    .logo{display:flex;justify-content:center;margin-bottom:15px;}
    .logo img{width:100px;height:100px;border-radius:50%;object-fit:cover;box-shadow:0 2px 6px rgba(0,0,0,0.2);}
    h2{text-align:center;margin-bottom:20px;color:#2c3e50;}
    form{display:flex;flex-direction:column;gap:15px;}
    input,select,textarea{
      padding:12px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:1rem;
      width:100%;
    }
    textarea{resize:none;height:100px;}
    button{
      padding:12px;
      background:#2c3e50;
      color:#fff;
      border:none;
      border-radius:8px;
      font-size:1rem;
      cursor:pointer;
      transition:0.3s;
    }
    button:hover{background:#1a252f;}
    
    /* Mobile Responsive */
    @media(max-width:500px){
      nav{
        padding:10px 15px;
      }
      nav .college-name{font-size:1rem;}
      nav a{font-size:0.9rem;}
      .container{margin:15px;}
      .logo img{width:80px;height:80px;}
    }

    .college-name{
    letter-spacing: 2px;
  }
  </style>
</head>
<body>
  <nav>
    <div class="college-name">ECMT RMS</div>
    <a href="dashboard.php">Back to Home</a>
  </nav>

  <div class="container">
    <div class="logo">
      <!-- এখানে তোমার কলেজের লোগো বসবে -->
      <img src="logo.jpeg" alt="College Logo">
    </div>
    <h2>Contact Us</h2>
    <form action="submit_contact.php" method="post">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="text" name="college_id" placeholder="College ID" required>
      
      <select name="semester" required>
        <option value="">Select Semester</option>
        <option value="1">Semester 1</option>
        <option value="2">Semester 2</option>
        <option value="3">Semester 3</option>
        <option value="4">Semester 4</option>
        <option value="5">Semester 5</option>
        <option value="6">Semester 6</option>
        <option value="7">Semester 7</option>
        <option value="8">Semester 8</option>
      </select>
      
      <select name="department" required>
        <option value="">Select Department</option>
        <option value="BCA">BCA</option>
        <option value="BBA">BBA</option>
        <option value="B.OPT">B.OPT</option>
        <option value="B.PHARM">B.PHARM</option>
      </select>
      
      <textarea name="reason" placeholder="Reason / Query" required></textarea>
      
      <button type="submit">Submit</button>
    </form>
  </div>
</body>
</html>
