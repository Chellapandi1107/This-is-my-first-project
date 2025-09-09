
<html >
<head>
 
  <title>Student Registration Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      max-width: 500px;
      margin: auto;
      padding: 20px;
      background: #f4f4f4;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    select, input {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      box-sizing: border-box;
    }
    button {
      margin-top: 20px;
      padding: 10px;
      width: 100%;
      background: #f37021;
      border: none;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }
    button:hover {
      background: #d86017;
    }
  </style>
</head>
<body>

  <h2>Student Registration Form</h2>

  <form id="studentForm" method="POST" action="submitForm.php">
    
    <label for="course">Select Course:</label>
    <select id="course" name="course" required>
      <option value="">-- Select Course --</option>
      <option value="UG">Undergraduate (UG)</option>
      <option value="PG">Postgraduate (PG)</option>
    </select>

    <label for="department">Select Department:</label>
    <select id="department" name="department" required>
      <option value="">-- Select Department --</option>
      <option value="CSC">Computer Science (CSC)</option>
      <option value="MCA">Master of Computer Application (MCA)</option>
    </select>

    <label for="joiningYear">Select Joining Year:</label>
    <select id="joiningYear" name="joiningYear" required>
      <option value="">-- Select Year --</option>
     
    </select>

    <label for="year">Select Year of Study:</label>
    <select id="year" name="year" required>
      <option value="">-- Select Year --</option>
      <!-- Options updated based on course -->
    </select>

    <label for="rollNumber">Select Roll Number:</label>
    <select id="rollNumber" name="rollNumber" required>
      <option value="">-- Roll Number will appear here --</option>
    </select>

    <label for="aadhaar">Aadhaar Number:</label>
    <input type="text" name="aadhaar" id="aadhaar" maxlength="12" required />

    <label for="aadhaarName">Aadhaar Name:</label>
    <input type="text" name="aadhaarName" id="aadhaarName" required />

    <label for="umid">UMIS ID:</label>
    <input type="text" name="umid" id="umid" required />

    <label for="apaar">APAAR ID:</label>
    <input type="text" name="apaar" id="apaar" required />

    <label for="mobile">Mobile Number:</label>
    <input type="text" name="mobile" id="mobile" maxlength="10" required />

    <label for="dob">Date of Birth:</label>
    <input type="date" name="dob" id="dob" required />

    <button type="submit">Submit</button>
  </form>

  <script>
    // Elements references
    const courseSelect = document.getElementById('course');
    const departmentSelect = document.getElementById('department');
    const joiningYearSelect = document.getElementById('joiningYear');
    const yearSelect = document.getElementById('year');
    const rollNumberSelect = document.getElementById('rollNumber');

  
    const currentYear = new Date().getFullYear();
    for(let i = 0; i <= 4; i++) {
      const option = document.createElement('option');
      option.value = currentYear - i;
      option.textContent = currentYear - i;
      joiningYearSelect.appendChild(option);
    }

    // Update Year of Study dropdown based on course selection
    function updateYearOptions() {
      yearSelect.innerHTML = '<option value="">-- Select Year --</option>'; // reset options

      if(courseSelect.value === 'UG') {
        // UG has 3 years: I, II, III
        yearSelect.innerHTML += `
          <option value="1">I</option>
          <option value="2">II</option>
          <option value="3">III</option>
        `;
      } else if(courseSelect.value === 'PG') {
        // PG has 2 years: I, II
        yearSelect.innerHTML += `
          <option value="1">I</option>
          <option value="2">II</option>
        `;
      }

      // Clear roll numbers when course changes
      rollNumberSelect.innerHTML = '<option value="">-- Select Year first --</option>';
    }

    // Fetch roll numbers based on selected fields
    async function fetchRollNumbers() {
      const course = courseSelect.value;
      const department = departmentSelect.value;
      const joiningYear = joiningYearSelect.value;
      const year = yearSelect.value;

      // Only proceed if all required fields are selected
      if(course && department && joiningYear && year) {
        rollNumberSelect.innerHTML = '<option>Loading...</option>';

        try {
          const response = await fetch(`getRollNumbers.php?course=${course}&department=${department}&joiningYear=${joiningYear}&year=${year}`);
          const data = await response.json();

          if(data.error) {
            rollNumberSelect.innerHTML = `<option disabled>${data.error}</option>`;
            return;
          }

          if(data.length === 0) {
            rollNumberSelect.innerHTML = '<option disabled>No roll numbers found</option>';
            return;
          }

          // Populate roll numbers
          rollNumberSelect.innerHTML = '<option value="">-- Select Roll Number --</option>';
          data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.roll_number;
            option.textContent = item.roll_number;
            rollNumberSelect.appendChild(option);
          });

          
        } catch(error) {
          console.error('Error fetching roll numbers:', error);
          rollNumberSelect.innerHTML = '<option disabled>Error loading roll numbers</option>';
        }
      } else {
        rollNumberSelect.innerHTML = '<option disabled>-- Select all fields above first --</option>';
      }
    }

    // Event listeners
    courseSelect.addEventListener('change', () => {
      updateYearOptions();
      fetchRollNumbers();
    });

    departmentSelect.addEventListener('change', fetchRollNumbers);
    joiningYearSelect.addEventListener('change', fetchRollNumbers);
    yearSelect.addEventListener('change', fetchRollNumbers);

  </script>
</body>
</html>
