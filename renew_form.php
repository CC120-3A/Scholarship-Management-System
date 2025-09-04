<?php
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'scholar') {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Scholarship Renewal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6f9;
            margin: 0;
            padding: 0;
        }

        /* Invisible floating logo + text */
        .page-header {
            text-align: center;
            padding: 25px 0 15px 0;
            background: transparent;
            box-shadow: none;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
        }

        .page-header img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
        }

        .page-header h1 {
            color: #00695c;
            font-size: 32px;
            margin: 0;
            font-weight: bold;
        }

        /* Bigger container */
        .container {
            max-width: 800px;
            margin: 30px auto;
            background: white;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
            color: #00695c;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }

        textarea, input[type="file"] {
            width: 100%;
            margin-top: 10px;
            padding: 14px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background: #fafafa;
            box-sizing: border-box;
        }

        textarea {
            min-height: 140px;
        }

        textarea:focus, input[type="file"]:focus {
            outline: none;
            border-color: #00695c;
            background: white;
        }

        button {
            width: 100%;
            padding: 16px;
            margin-top: 30px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            background: #00695c;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #004d40;
        }

        .back-btn {
    display: inline-block;
    margin-bottom: 15px;
    font-size: 16px;
    color: #00695c;
    text-decoration: none;
    font-weight: bold;
}

.back-btn:hover {
    text-decoration: underline;
}
    </style>
</head>
<body>

<!-- Floating logo + text -->
<div class="page-header">
    <img src="k.jpg" alt="LUMIN-AWA Logo">
    <h1>LUMIN-AWA SCHOLAR 2025</h1>
</div>

<div class="container">
    <!-- Back button -->
    <a href="javascript:history.back()" class="back-btn">← Back</a>
    
    <h2>Scholarship Renewal Form</h2>
    
<form action="submit_renewal.php" method="POST" enctype="multipart/form-data">
    <label>Remarks (optional):</label>
    <textarea name="remarks"></textarea>

    <label>Upload picture for assessment (JPG/PNG):</label>
    <input type="file" name="photo" accept=".jpg,.jpeg,.png" required>

    <label>Upload grades (JPG/PNG):</label>
    <input type="file" name="grades" accept=".jpg,.jpeg,.png" required>

    <button type="submit">Submit Renewal</button>
</form>
</div>

</body>
</html>
