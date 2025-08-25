<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="style.css">
</head>
<body class="display-page">

  <div class="card">
    <h2>Hello!!!</h2>
    <h1>University of Cebu</h1>

    <p><strong>Welcome:</strong> <?php echo $_POST["fname"]; ?></p>
    <p><strong>Family name:</strong> <?php echo $_POST["lname"]; ?></p>
    <p><strong>Course:</strong> <?php echo $_POST["course"]; ?></p>
    <p><strong>ID Number:</strong> <?php echo $_POST["idNum"]; ?></p>
  </div>

</body>
</html>
