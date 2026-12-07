<?php
class Person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
}

class Student extends Person {
    private $course;

    public function __construct($name, $age, $course) {
        parent::__construct($name, $age);
        $this->course = $course;
    }

    public function show() {
        echo "Name: $this->name <br> Age: $this->age <br> Course: $this->course <br><br>";
    }
}
?>
<!DOCTYPE html>
<html>
  <head>
    <title>PHP Inheritance and Constructor</title>
  </head>
  <body>

    <h2>PHP OOP: Inheritance &amp; Constructor</h2>
    <?php
    $s1 = new Student("Rohan Verma", 20, "B.Sc. (IT)");
    $s2 = new Student("Priya Nair", 21, "B.Sc. (IT)");
    $s1->show();
    $s2->show();
    ?>

  </body>
</html>
