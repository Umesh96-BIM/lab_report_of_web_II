<!-- 
// Q40: Inheritance - Person (base), Student and Teacher (derived) -->
<?php
class Person {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    public function display() {
        echo "Name: {$this->name}<br>Age: {$this->age}<br>";
    }
}

class Student extends Person {
    private $course;
    private $marks;

    public function __construct($name, $age, $course, $marks) {
        parent::__construct($name, $age);      // call base class constructor
        $this->course = $course;
        $this->marks = $marks;
    }
    public function display() {                // method overriding
        echo "<b>Student</b><br>";
        parent::display();
        echo "Course: {$this->course}<br>Marks: {$this->marks}<br>";
    }
}

class Teacher extends Person {
    private $subject;
    private $salary;

    public function __construct($name, $age, $subject, $salary) {
        parent::__construct($name, $age);
        $this->subject = $subject;
        $this->salary = $salary;
    }
    public function display() {
        echo "<b>Teacher</b><br>";
        parent::display();
        echo "Subject: {$this->subject}<br>Salary: Rs. {$this->salary}<br>";
    }
}

echo "<h3>Inheritance</h3>";
$p = new Person("Hari", 40);
echo "<b>Person</b><br>";
$p->display();
echo "<br>";

$s = new Student("Ravi Sharma", 20, "BCA", 85);
$s->display();
echo "<br>";

$t = new Teacher("Sita Thapa", 35, "PHP Programming", 60000);
$t->display();
?>