<?php
session_start();

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_GET["clear"])) {
    setcookie("user", "", time() - 3600, "/");
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST["username"]);
    $_SESSION["user"] = $user;
    $_SESSION["visits"] = 0;
    setcookie("user", $user, time() + 86400, "/");
    header("Location: index.php");
    exit();
}

if (isset($_SESSION["user"])) {
    $_SESSION["visits"] = ($_SESSION["visits"] ?? 0) + 1;
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Cookies and Sessions</title>
  </head>
  <body>

    <h2>PHP Cookies &amp; Sessions</h2>
    <?php if (!isset($_SESSION["user"])) { ?>
      <form method="post">
        Username: <input type="text" name="username" required>
        <input type="submit" value="Login">
      </form>
    <?php } else { ?>
      <p>Welcome, <b><?php echo htmlspecialchars($_SESSION["user"]); ?></b></p>
      <p>
        <a href="index.php">Refresh</a> |
        <a href="index.php?clear=1">Clear Cookie</a> |
        <a href="index.php?logout=1">Logout</a>
      </p>
    <?php } ?>

    <table border="1" cellpadding="6">
      <tr><th>Type</th><th>Key</th><th>Value</th></tr>
      <tr>
        <td>Session</td><td>user</td>
        <td><?php echo htmlspecialchars($_SESSION["user"] ?? "Not Set"); ?></td>
      </tr>
      <tr>
        <td>Session</td><td>visits</td>
        <td><?php echo $_SESSION["visits"] ?? 0; ?></td>
      </tr>
      <tr>
        <td>Cookie</td><td>user</td>
        <td><?php echo htmlspecialchars($_COOKIE["user"] ?? "Not Set"); ?></td>
      </tr>
    </table>

  </body>
</html>
