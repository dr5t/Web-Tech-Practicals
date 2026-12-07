<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect("localhost", "root", "");
if (!$conn) {
    $conn = mysqli_connect("localhost", "shauryatiwari", "");
}
if (!$conn) die("Connection failed: " . mysqli_connect_error());

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS webtech_lab");
mysqli_select_db($conn, "webtech_lab");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS student_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20),
    name VARCHAR(100),
    html INT,
    js INT,
    php INT,
    total INT,
    result VARCHAR(10)
)");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll = mysqli_real_escape_string($conn, $_POST["roll_no"]);
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $h = intval($_POST["html"]);
    $j = intval($_POST["js"]);
    $p = intval($_POST["php"]);
    $total = $h + $j + $p;
    $res = ($h >= 33 && $j >= 33 && $p >= 33) ? "PASS" : "FAIL";
    $sql = "INSERT INTO student_marks (roll_no, name, html, js, php, total, result)
            VALUES ('$roll', '$name', $h, $j, $p, $total, '$res')";
    mysqli_query($conn, $sql);
}

$rows = mysqli_query($conn, "SELECT * FROM student_marks");
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Student Result</title>
  </head>
  <body>

    <h2>Student Marks Entry</h2>
    <form method="post">
      Roll No: <input type="text" name="roll_no" required><br><br>
      Name: <input type="text" name="name" required><br><br>
      HTML: <input type="number" name="html" min="0" max="100" required>
      JS: <input type="number" name="js" min="0" max="100" required>
      PHP: <input type="number" name="php" min="0" max="100" required><br><br>
      <input type="submit" value="Save Marks">
    </form>

    <h3>Student Results</h3>
    <table border="1" cellpadding="6">
      <tr>
        <th>Roll No</th><th>Name</th><th>HTML</th><th>JS</th>
        <th>PHP</th><th>Total</th><th>Result</th>
      </tr>
      <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
        <tr>
          <td><?php echo htmlspecialchars($r["roll_no"]); ?></td>
          <td><?php echo htmlspecialchars($r["name"]); ?></td>
          <td><?php echo $r["html"]; ?></td>
          <td><?php echo $r["js"]; ?></td>
          <td><?php echo $r["php"]; ?></td>
          <td><?php echo $r["total"]; ?></td>
          <td><?php echo $r["result"]; ?></td>
        </tr>
      <?php } ?>
    </table>

  </body>
</html>
