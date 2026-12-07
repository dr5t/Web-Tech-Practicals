<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = @mysqli_connect("localhost", "root", "");
if (!$conn) {
    $conn = mysqli_connect("localhost", "shauryatiwari", "");
}
if (!$conn) die("Connection failed: " . mysqli_connect_error());

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS webtech_lab");
mysqli_select_db($conn, "webtech_lab");
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS crud_students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    course VARCHAR(50)
)");

if (isset($_GET["delete"])) {
    $id = intval($_GET["delete"]);
    mysqli_query($conn, "DELETE FROM crud_students WHERE id=$id");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $course = mysqli_real_escape_string($conn, $_POST["course"]);

    if ($_POST["id"] !== "") {
        $id = intval($_POST["id"]);
        $sql = "UPDATE crud_students
                SET name='$name', email='$email', course='$course' WHERE id=$id";
        mysqli_query($conn, $sql);
    } else {
        $sql = "INSERT INTO crud_students (name, email, course)
                VALUES ('$name', '$email', '$course')";
        mysqli_query($conn, $sql);
    }
}

$edit = null;
if (isset($_GET["edit"])) {
    $eid = intval($_GET["edit"]);
    $edit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM crud_students WHERE id=$eid"));
}
$rows = mysqli_query($conn, "SELECT * FROM crud_students");
?>
<!DOCTYPE html>
<html>
  <head>
    <title>PHP MySQL CRUD</title>
  </head>
  <body>

    <h2>Student CRUD Operations</h2>
    <form method="post" action="index.php">
      <input type="hidden" name="id" value="<?php echo $edit ? $edit["id"] : ""; ?>">
      Name: <input type="text" name="name"
        value="<?php echo $edit ? htmlspecialchars($edit["name"]) : ""; ?>" required>
      Email: <input type="email" name="email"
        value="<?php echo $edit ? htmlspecialchars($edit["email"]) : ""; ?>" required>
      Course: <input type="text" name="course"
        value="<?php echo $edit ? htmlspecialchars($edit["course"]) : ""; ?>" required>
      <input type="submit" value="<?php echo $edit ? "Update" : "Add"; ?>">
    </form>

    <h3>Records</h3>
    <table border="1" cellpadding="6">
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th></tr>
      <?php while ($r = mysqli_fetch_assoc($rows)) { ?>
        <tr>
          <td><?php echo $r["id"]; ?></td>
          <td><?php echo htmlspecialchars($r["name"]); ?></td>
          <td><?php echo htmlspecialchars($r["email"]); ?></td>
          <td><?php echo htmlspecialchars($r["course"]); ?></td>
          <td>
            <a class="btn-edit" href="index.php?edit=<?php echo $r["id"]; ?>">Edit</a> |
            <a href="index.php?delete=<?php echo $r["id"]; ?>">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </table>

  </body>
</html>
