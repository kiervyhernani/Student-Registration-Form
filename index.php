<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <form action="display.php" method="POST">
    <h1>Student Registration Form</h1>

    <label for="fname">First Name:</label>
    <input type="text" id="fname" name="fname" required>

    <label for="lname">Last Name:</label>
    <input type="text" id="lname" name="lname" required>

    <label for="course">Course:</label>
    <input type="text" id="course" name="course" required>

    <label for="idNum">ID Number:</label>
    <input type="text" id="idNum" name="idNum" required>

    <input type="submit" value="Submit">
  </form>

</body>
</html>
