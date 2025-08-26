<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Marksheet - College RMS</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f9;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Navbar */
    nav {
      background: #2c3e50;
      color: #fff;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 20px;
    }
    nav .logo { font-size: 1.4rem; font-weight: bold; }
    nav .user { font-size: 1rem; }

    /* Marksheet */
    .marksheet-container {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .marksheet-box {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      width: 100%;
      max-width: 1000px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .marksheet-box h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #2c3e50;
    }

    .student-info {
      margin-bottom: 15px;
      font-size: 0.95rem;
      color: #333;
    }
    .student-info p { margin-bottom: 5px; }

    .table-container {
      width: 100%;
      overflow-x: auto;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
      font-size: 0.9rem;
    }
    th, td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    th {
      background: #2c3e50;
      color: #fff;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
    .total-row {
      font-weight: bold;
      background: #ecf0f1;
    }

    /* Footer */
    footer {
      background: #2c3e50;
      color: #fff;
      text-align: center;
      padding: 15px;
    }

    #back{
      color: #fff;
    }

    .logo{
    letter-spacing: 2px;
  }
  .logout a{
    color: #fff;
  }

    /* Responsive */
    @media (max-width: 768px) {
      .marksheet-box {
        padding: 20px 15px;
      }
      th, td {
        padding: 8px;
        font-size: 0.85rem;
      }
    }

    @media (max-width: 480px) {
      nav {
        flex-direction: column;
        align-items: flex-start;
      }
      nav .user {
        margin-top: 8px;
      }
      .marksheet-box {
        padding: 15px 10px;
      }
      .marksheet-box h2 {
        font-size: 1.3rem;
      }
      th, td {
        padding: 6px;
        font-size: 0.8rem;
      }
    }

    /* Additional Styles (if needed) */
    .notice {
      border-bottom: 1px solid #ddd;
      padding-bottom: 15px;
      margin-bottom: 15px;
    }

    .notice h3 {
      font-size: 1.1rem;
      color: #2c3e50;
      margin-bottom: 8px;
    }

     .sem-no{
    text-align: left;
    font-weight: bold;
    margin-top: 10px;
    background-color:#2c3e50 ;
    color: #fff;
    padding: 6px;
    border-radius: 5px;
    text-align: center;
  }

  .download-btn {
            background-color: #28a745;
            color: white;
            padding: 7px 20px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .download-btn:hover {
            background-color: #218838;
            transform: scale(1.05);
        }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav>
    <div class="logo">ECMT RMS</div>
    <p><a id="back"   href="dashboard.php">Back to Home</a></p>
    <div class="logout"><a href="">Log out</a></div>
  </nav>

  <!-- Marksheet -->
  <div class="marksheet-container">
    <div class="marksheet-box">
      <h2>Student Marksheet</h2>

      <!-- Student Info -->
      <div class="student-info">
        <p><strong>Name:</strong> Anik Kumar Kundu</p>
        <p><strong>Roll No:</strong> 34842723003</p>
        <p><strong>Reg No:</strong> 233481010003</p>
        <p><strong>Department:</strong> Bachelor of Computer Application</p>
        <p><strong>Semester:</strong> 4th</p>
      </div>

      <!-- Marks Table -->
      <!-- 4st marks table -->
      <div class="table-container">
        <div class="sem-no">Semester 4</div>
        <table>
          <thead>
            <tr>
              <th>Subject</th>
              <th>CA1</th>
              <th>CA2</th>
              <th>CA3</th>
              <th>CA4</th>
              <th>PCA1</th>
              <th>PCA2</th>
              <th>Written</th>
              <th>Total</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Subject 1</td>
              <td>8</td><td>7</td><td>9</td><td>10</td>
              <td>18</td><td>19</td>
              <td>55</td>
              <td>126</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 2</td>
              <td>9</td><td>8</td><td>7</td><td>10</td>
              <td>17</td><td>18</td>
              <td>60</td>
              <td>129</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 3</td>
              <td>10</td><td>9</td><td>8</td><td>10</td>
              <td>19</td><td>20</td>
              <td>62</td>
              <td>138</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 4</td>
              <td>7</td><td>6</td><td>8</td><td>9</td>
              <td>15</td><td>18</td>
              <td>50</td>
              <td>113</td>
              <td>B+</td>
            </tr>
            <tr>
              <td>Subject 5</td>
              <td>9</td><td>9</td><td>10</td><td>9</td>
              <td>20</td><td>19</td>
              <td>65</td>
              <td>141</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 6</td>
              <td>8</td><td>7</td><td>9</td><td>8</td>
              <td>17</td><td>18</td>
              <td>57</td>
              <td>124</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 7</td>
              <td>6</td><td>7</td><td>8</td><td>9</td>
              <td>16</td><td>17</td>
              <td>52</td>
              <td>115</td>
              <td>B+</td>
            </tr>

            <!-- Total -->
            <tr class="total-row">
              <td colspan="8">Grand Total</td>
              <td>886</td>
              <td>A</td>
            </tr>
          </tbody>
        </table>
        <!-- marksheet download -->
        <button class="download-btn" 
        onclick="window.location.href='download_marksheet.php?roll=101'">
        📄 Download Marksheet
    </button>
      </div>
      <!-- 3nd marks table -->
       <div class="table-container">
        <div class="sem-no">Semester 3</div>
        <table>
          <thead>
            <tr>
              <th>Subject</th>
              <th>CA1</th>
              <th>CA2</th>
              <th>CA3</th>
              <th>CA4</th>
              <th>PCA1</th>
              <th>PCA2</th>
              <th>Written</th>
              <th>Total</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Subject 1</td>
              <td>8</td><td>7</td><td>9</td><td>10</td>
              <td>18</td><td>19</td>
              <td>55</td>
              <td>126</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 2</td>
              <td>9</td><td>8</td><td>7</td><td>10</td>
              <td>17</td><td>18</td>
              <td>60</td>
              <td>129</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 3</td>
              <td>10</td><td>9</td><td>8</td><td>10</td>
              <td>19</td><td>20</td>
              <td>62</td>
              <td>138</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 4</td>
              <td>7</td><td>6</td><td>8</td><td>9</td>
              <td>15</td><td>18</td>
              <td>50</td>
              <td>113</td>
              <td>B+</td>
            </tr>
            <tr>
              <td>Subject 5</td>
              <td>9</td><td>9</td><td>10</td><td>9</td>
              <td>20</td><td>19</td>
              <td>65</td>
              <td>141</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 6</td>
              <td>8</td><td>7</td><td>9</td><td>8</td>
              <td>17</td><td>18</td>
              <td>57</td>
              <td>124</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 7</td>
              <td>6</td><td>7</td><td>8</td><td>9</td>
              <td>16</td><td>17</td>
              <td>52</td>
              <td>115</td>
              <td>B+</td>
            </tr>

            <!-- Total -->
            <tr class="total-row">
              <td colspan="8">Grand Total</td>
              <td>886</td>
              <td>A</td>
            </tr>
          </tbody>
        </table>
        <!-- marksheet download -->
        <button class="download-btn" 
        onclick="window.location.href='download_marksheet.php?roll=101'">
        📄 Download Marksheet
    </button>
      </div>

      <!-- 2nd marks table -->
      <div class="table-container">
        <div class="sem-no">Semester 2</div>
        <table>
          <thead>
            <tr>
              <th>Subject</th>
              <th>CA1</th>
              <th>CA2</th>
              <th>CA3</th>
              <th>CA4</th>
              <th>PCA1</th>
              <th>PCA2</th>
              <th>Written</th>
              <th>Total</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Subject 1</td>
              <td>8</td><td>7</td><td>9</td><td>10</td>
              <td>18</td><td>19</td>
              <td>55</td>
              <td>126</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 2</td>
              <td>9</td><td>8</td><td>7</td><td>10</td>
              <td>17</td><td>18</td>
              <td>60</td>
              <td>129</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 3</td>
              <td>10</td><td>9</td><td>8</td><td>10</td>
              <td>19</td><td>20</td>
              <td>62</td>
              <td>138</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 4</td>
              <td>7</td><td>6</td><td>8</td><td>9</td>
              <td>15</td><td>18</td>
              <td>50</td>
              <td>113</td>
              <td>B+</td>
            </tr>
            <tr>
              <td>Subject 5</td>
              <td>9</td><td>9</td><td>10</td><td>9</td>
              <td>20</td><td>19</td>
              <td>65</td>
              <td>141</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 6</td>
              <td>8</td><td>7</td><td>9</td><td>8</td>
              <td>17</td><td>18</td>
              <td>57</td>
              <td>124</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 7</td>
              <td>6</td><td>7</td><td>8</td><td>9</td>
              <td>16</td><td>17</td>
              <td>52</td>
              <td>115</td>
              <td>B+</td>
            </tr>

            <!-- Total -->
            <tr class="total-row">
              <td colspan="8">Grand Total</td>
              <td>886</td>
              <td>A</td>
            </tr>
          </tbody>
        </table>
        <!-- marksheet download -->
        <button class="download-btn" 
        onclick="window.location.href='download_marksheet.php?roll=101'">
        📄 Download Marksheet
    </button>
      </div>

      <!-- 1st marks table -->
       <div class="table-container">
        <div class="sem-no">Semester 1</div>
        <table>
          <thead>
            <tr>
              <th>Subject</th>
              <th>CA1</th>
              <th>CA2</th>
              <th>CA3</th>
              <th>CA4</th>
              <th>PCA1</th>
              <th>PCA2</th>
              <th>Written</th>
              <th>Total</th>
              <th>Grade</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Subject 1</td>
              <td>8</td><td>7</td><td>9</td><td>10</td>
              <td>18</td><td>19</td>
              <td>55</td>
              <td>126</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 2</td>
              <td>9</td><td>8</td><td>7</td><td>10</td>
              <td>17</td><td>18</td>
              <td>60</td>
              <td>129</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 3</td>
              <td>10</td><td>9</td><td>8</td><td>10</td>
              <td>19</td><td>20</td>
              <td>62</td>
              <td>138</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 4</td>
              <td>7</td><td>6</td><td>8</td><td>9</td>
              <td>15</td><td>18</td>
              <td>50</td>
              <td>113</td>
              <td>B+</td>
            </tr>
            <tr>
              <td>Subject 5</td>
              <td>9</td><td>9</td><td>10</td><td>9</td>
              <td>20</td><td>19</td>
              <td>65</td>
              <td>141</td>
              <td>A+</td>
            </tr>
            <tr>
              <td>Subject 6</td>
              <td>8</td><td>7</td><td>9</td><td>8</td>
              <td>17</td><td>18</td>
              <td>57</td>
              <td>124</td>
              <td>A</td>
            </tr>
            <tr>
              <td>Subject 7</td>
              <td>6</td><td>7</td><td>8</td><td>9</td>
              <td>16</td><td>17</td>
              <td>52</td>
              <td>115</td>
              <td>B+</td>
            </tr>

            <!-- Total -->
            <tr class="total-row">
              <td colspan="8">Grand Total</td>
              <td>886</td>
              <td>A</td>
            </tr>
          </tbody>
        </table>
        <!-- marksheet download -->
        <button class="download-btn" 
        onclick="window.location.href='download_marksheet.php?roll=101'">
        📄 Download Marksheet
    </button>
      </div>
      <!-- End of Marks Table -->
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 Eminent College of Management and Technology | All Rights Reserved</p>
  </footer>

</body>
</html>

