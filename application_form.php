<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'applicant') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Scholarship Application Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      padding: 30px;
      display: flex;
      justify-content: center;
    }

    .form-container {
      background: white;
      padding: 40px;
      width: 850px; /* Bond paper width ratio */
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      border: 1px solid #ccc;
    }

    .top-bar {
      position: relative;
      height: 70px;
      margin-bottom: 20px;
    }

    .back-arrow {
      position: absolute;
      top: 50%;
      left: 10px;
      transform: translateY(-50%);
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      color: #007BFF;
      font-size: 16px;
    }
    .back-arrow:hover {
      color: #0056b3;
    }
    .back-arrow svg {
      margin-right: 5px;
      width: 25px;
      height: 25px;
    }

    .tiny-logo {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      height: 90px;
      width: auto;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      text-transform: uppercase;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    input, textarea, select {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      box-sizing: border-box;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .row {
      display: flex;
      gap: 20px;
    }
    .row .field {
      flex: 1;
    }

    button {
      display: block;
      margin: 30px auto;
      padding: 15px 40px;
      background-color: #e60000;
      color: white;
      font-size: 18px;
      font-weight: bold;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background-color: #cc0000;
    }

    textarea {
      resize: vertical;
    }
  </style>
</head>
<body>

<div class="form-container">
  <div class="top-bar">
    <a href="javascript:history.back()" class="back-arrow">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
      Back
    </a>
    <img src="k.jpg" alt="Logo" class="tiny-logo">
  </div>

  <h2>Scholarship Application Form</h2>

  <form method="POST" action="submit_application.php">

    <label>School:</label>
    <input type="text" name="school" required>

    <label>Address:</label>
    <textarea name="address" rows="3" placeholder="Purok, Barangay, City, Province" required></textarea>

    <!-- Row: Age, Gender, Contact Number -->
    <div class="row">
      <div class="field">
        <label>Age:</label>
        <input type="number" name="age" min="10" max="100" required>
      </div>
      <div class="field">
        <label>Gender:</label>
        <select name="gender" required>
          <option value="">Select Gender</option>
          <option value="Male">Male</option>
          <option value="Female">Female</option>
          <option value="Other">Other</option>
        </select>
      </div>
      <div class="field">
        <label>Contact Number:</label>
        <input type="text" name="contact_number" placeholder="09XXXXXXXXX" required>
      </div>
    </div>

    <label>Course:</label>
    <input type="text" name="course" required>

    <div class="row">
      <div class="field">
        <label>Year Level:</label>
        <select name="year_level" required>
          <option value="1st Year">1st Year</option>
          <option value="2nd Year">2nd Year</option>
          <option value="3rd Year">3rd Year</option>
          <option value="4th Year">4th Year</option>
        </select>
      </div>
      <div class="field">
        <label>Semester:</label>
        <select name="semester" required>
          <option value="1st Semester">1st Semester</option>
          <option value="2nd Semester">2nd Semester</option>
        </select>
      </div>
    </div>

    <label>Application Date:</label>
    <input type="date" name="application_date" required>

    <label>GPA (General Weighted Average):</label>
    <input type="number" step="0.01" name="gpa" min="1.00" max="5.00" required>

    <label>Reason for applying:</label>
    <textarea name="reason" rows="5" required></textarea>

    <label>Father's Information:</label>
    <div class="row">
      <div class="field">
        <input type="text" name="father_name" placeholder="Father's Name" required>
      </div>
      <div class="field">
        <input type="text" name="father_occupation" placeholder="Father's Occupation" required>
      </div>
    </div>

    <label>Mother's Information:</label>
    <div class="row">
      <div class="field">
        <input type="text" name="mother_name" placeholder="Mother's Name" required>
      </div>
      <div class="field">
        <input type="text" name="mother_occupation" placeholder="Mother's Occupation" required>
      </div>
    </div>

    <button type="submit">Submit Application</button>
  </form>
</div>

</body>
</html>
