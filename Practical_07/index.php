<?php
$wage = null;
$hours = "";
if (isset($_POST["hours"])) {
    $hours = floatval($_POST["hours"]);
    if ($hours <= 0) {
        $wage = 0;
    } elseif ($hours <= 8) {
        $wage = 100;
    } else {
        $wage = 100;
        $extra = $hours - 8;
        $rates = array(30, 40, 50);
        foreach ($rates as $rate) {
            if ($extra <= 0) break;
            $h = min($extra, 4);
            $wage += $h * $rate;
            $extra -= $h;
        }
        if ($extra > 0) {
            $wage += $extra * 60;
        }
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Daily Laborer Wage</title>
  </head>
  <body>

    <h2>Daily Laborer Wage Calculator</h2>
    <form method="post">
      Hours Worked:
      <input type="number" name="hours" min="0" step="any"
        value="<?php echo htmlspecialchars((string)$hours); ?>" required>
      <input type="submit" value="Calculate">
    </form>

    <?php if ($wage !== null) { ?>
      <p>
        <b>Total Wage for <?php echo $hours; ?> hours: Rs. <?php echo number_format($wage, 2); ?></b>
      </p>
    <?php } ?>

  </body>
</html>
