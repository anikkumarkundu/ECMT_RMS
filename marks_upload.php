<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Teacher – Marks Upload</title>
  <style>
    :root{
      --bg:#f4f6f9;--text:#333;--brand:#2c3e50;--brand-2:#1a252f;--card:#fff;--accent:#1abc9c;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:Arial,Helvetica,sans-serif;background:var(--bg);color:var(--text)}

    /* Navbar */
    nav{background:var(--brand);color:#fff;padding:12px 20px;display:flex;align-items:center;justify-content:space-between}
    nav .college-name{font-size:1.15rem;font-weight:700;white-space:nowrap}
    nav a{color:#fff;text-decoration:none;white-space:nowrap}
    nav a:hover{text-decoration:underline}

    .container{max-width:1100px;margin:28px auto;padding:16px}

    /* Card */
    .card{background:var(--card);border-radius:12px;box-shadow:0 6px 14px rgba(0,0,0,.08);padding:18px}
    h2{color:var(--brand);text-align:center;margin-bottom:14px}

    /* Filters */
    .filters{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin:12px 0 6px}
    .filters select,.filters button{width:100%;padding:11px;border:1px solid #ccd; border-radius:10px;font-size:0.98rem;background:#fff}
    .filters button{background:var(--brand);color:#fff;border:none;cursor:pointer}
    .filters button:hover{background:var(--brand-2)}
    .hint{font-size:.9rem;color:#666;margin:6px 2px 0}

    /* Table */
    .table-wrap{overflow:auto;margin-top:14px}
    table{width:100%;border-collapse:collapse;min-width:720px}
    th,td{border:1px solid #e2e6ea;padding:10px;text-align:center}
    th{background:var(--brand);color:#fff}
    td input{width:100%;padding:8px;border:1px solid #ccd;border-radius:8px}

    .actions{display:flex;gap:10px;justify-content:flex-end;margin-top:14px}
    .btn{padding:11px 14px;border:none;border-radius:10px;cursor:pointer}
    .btn.save{background:var(--accent);color:#fff}
    .btn.save:hover{filter:brightness(.95)}
    .btn.reset{background:#e9eef3}

    /* Responsive */
    @media (max-width: 900px){
      .filters{grid-template-columns:repeat(2,1fr)}
    }
    @media (max-width: 520px){
      nav{padding:10px 14px}
      nav .college-name{font-size:1rem}
      .filters{grid-template-columns:1fr}
      th,td{font-size:.92rem}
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
    <div class="card">
      <h2>Marks Upload (Exam-wise)</h2>

      <!-- Filter / Selector Bar -->
      <div class="filters">
        <select id="semester" required>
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

    <!-- department selection -->
    <select id="department" required>
          <option value="">Select Department</option>
          <option value="BCA">BCA</option>
          <option value="BBA">BBA</option>
          <option value="B.OPT">B.OPT</option>
          <option value="B.PHARM">B.PHARM</option>
        </select>

        <select id="subject" required>
          <option value="">Select Subject</option>
          <option value="SubA">Subject A</option>
          <option value="SubB">Subject B</option>
          <option value="SubC">Subject C</option>
          <option value="SubD">Subject D</option>
          <option value="SubE">Subject E</option>
          <option value="SubF">Subject F</option>
          <option value="SubG">Subject G</option>
        </select>

        <select id="examType" required>
          <option value="">Select Exam Type</option>
          <option value="CA">CA (Class Assessment)</option>
          <option value="PCA">PCA (Practical)</option>
          <option value="WRITTEN">Written Exam</option>
        </select>

        <select id="examNo" style="display:none">
          <option value="">Exam No</option>
          <!-- JS will fill according to exam type -->
        </select>

        <button id="loadBtn">Load Students</button>
      </div>
      <div class="hint">Select <b>Semester → Subject → Exam Type</b> (and <b>Exam No</b> for CA/PCA), then load students to enter marks.</div>

      <!-- Students Table -->
      <div class="table-wrap" id="tableWrap" style="display:none">
        <form id="marksForm">
          <table>
            <thead>
              <tr>
                <th style="width:110px">College ID</th>
                <th style="width:220px">Student Name</th>
                <th style="width:140px" id="marksColHead">Marks</th>
                <th style="width:220px">Remarks (optional)</th>
              </tr>
            </thead>
            <tbody id="studentsBody">
              <!-- rows injected by JS -->
            </tbody>
          </table>
          <div class="actions">
            <button type="reset" class="btn reset">Reset</button>
            <button type="submit" class="btn save">Save Marks</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // --- Demo data (Replace with PHP/MySQL query results) ---
    const demoStudents = [
      { id: 'C-001', name: 'Anik Kumar Kundu' },
      { id: 'C-002', name: 'Shovan Mondal' },
      { id: 'C-003', name: 'Shibam Shadhukhan' },
      { id: 'C-004', name: 'Rupam Roy' },
      { id: 'C-005', name: 'Joy Mondal' },
      { id: 'C-006', name: 'Krishnadas Dey' },
      { id: 'C-007', name: 'Mukesh Modak' },
      { id: 'C-008', name: 'Suvendu Mondal' },
      { id: 'C-009', name: 'Ram Patha' },
      { id: 'C-010', name: 'Haridas Paul' }
    ];

    const examTypeEl = document.getElementById('examType');
    const examNoEl   = document.getElementById('examNo');
    const loadBtn    = document.getElementById('loadBtn');
    const tableWrap  = document.getElementById('tableWrap');
    const studentsBody = document.getElementById('studentsBody');
    const marksColHead = document.getElementById('marksColHead');

    // Show/Hide Exam No selector based on Exam Type
    examTypeEl.addEventListener('change', () => {
      const type = examTypeEl.value;
      examNoEl.innerHTML = '<option value="">Exam No</option>'; // reset
      if(type === 'CA'){
        examNoEl.style.display = '';
        for(let i=1;i<=4;i++){
          const opt = document.createElement('option');
          opt.value = i; opt.textContent = `CA${i}`; examNoEl.appendChild(opt);
        }
      }else if(type === 'PCA'){
        examNoEl.style.display = '';
        for(let i=1;i<=2;i++){
          const opt = document.createElement('option');
          opt.value = i; opt.textContent = `PCA${i}`; examNoEl.appendChild(opt);
        }
      }else{
        examNoEl.style.display = 'none';
      }
    });

    // Load students (in real app, fetch from server for selected semester/subject)
    loadBtn.addEventListener('click', (e)=>{
      e.preventDefault();
      const sem = document.getElementById('semester').value;
      const sub = document.getElementById('subject').value;
      const type = examTypeEl.value;
      const no = examNoEl.value;

      if(!sem || !sub || !type || ((type==='CA'||type==='PCA') && !no)){
        alert('Please select Semester, Subject, Exam Type and Exam No (for CA/PCA).');
        return;
      }

      // Set Marks column heading
      marksColHead.textContent = (type==='WRITTEN') ? 'Written Marks' : `${type}${no} Marks`;

      // Render student rows
      studentsBody.innerHTML = '';
      demoStudents.forEach(s=>{
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><input type="text" name="sid[]" value="${s.id}" readonly /></td>
          <td><input type="text" name="sname[]" value="${s.name}" readonly /></td>
          <td><input type="number" name="marks[]" min="0" max="100" placeholder="Enter marks" required /></td>
          <td><input type="text" name="remarks[]" placeholder="Optional" /></td>
        `;
        studentsBody.appendChild(tr);
      });

      tableWrap.style.display = '';
    });

    // Submit handler (replace with real POST to PHP)
    document.getElementById('marksForm').addEventListener('submit', function(e){
      e.preventDefault();
      const sem = document.getElementById('semester').value;
      const sub = document.getElementById('subject').value;
      const type = examTypeEl.value;
      const no = examNoEl.value || '-';

      // Gather payload
      const rows = Array.from(document.querySelectorAll('#studentsBody tr')).map(tr=>({
        id:   tr.querySelector('input[name="sid[]"]').value,
        name: tr.querySelector('input[name="sname[]"]').value,
        marks:tr.querySelector('input[name="marks[]"]').value,
        remarks:tr.querySelector('input[name="remarks[]"]').value,
      }));

      console.log({semester:sem, subject:sub, exam_type:type, exam_no:no, rows});
      alert('Marks submitted (demo). Hook this to PHP backend to save to DB.');
      this.reset();
      document.getElementById('tableWrap').style.display='none';
    });
  </script>
</body>
</html>
