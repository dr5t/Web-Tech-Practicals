<?php
$file = __DIR__ . "/employees.txt";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n = trim($_POST["name"]);
    $b = floatval($_POST["basic"]);
    $d = floatval($_POST["da"]);
    $h = floatval($_POST["hra"]);
    $line = "$n|$b|$d|$h\n";
    $fp = fopen($file, "a");
    fwrite($fp, $line);
    fclose($fp);
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Employee Salary File</title>
  </head>
  <body>

    <h2>Employee Salary Details</h2>
    <form method="post">
      Employee Name: <input type="text" name="name" required><br><br>
      Basic Pay: <input type="number" name="basic" required><br><br>
      DA: <input type="number" name="da" required><br><br>
      HRA: <input type="number" name="hra" required><br><br>
      <input type="submit" value="Save &amp; Display">
    </form>

    <h3>Stored Records (employees.txt)</h3>
    <?php if (file_exists($file)) { ?>
      <table border="1" cellpadding="6">
        <tr><th>Name</th><th>Basic</th><th>DA</th><th>HRA</th><th>Total</th></tr>
        <?php
        $fp = fopen($file, "r");
        while (!feof($fp)) {
            $row = trim(fgets($fp));
            if ($row !== "") {
                list($n, $b, $d, $h) = explode("|", $row);
                $t = $b + $d + $h;
                $safe = htmlspecialchars($n);
                echo "<tr><td>$safe</td><td>$b</td><td>$d</td><td>$h</td><td>$t</td></tr>";
            }
        }
        fclose($fp);
        ?>
      </table>
    <?php } ?>

  </body>
</html>
