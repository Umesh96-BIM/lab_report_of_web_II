<?php
class Demo {
    public $a = 10;             //access by anywhere
    private $b = 20;            //only acess to the class
    protected $c = 30;          //can only be access by the class and subclass

    public function show() {
        echo "Public: $this->a <br>";
        echo "Private: $this->b <br>";
        echo "Protected: $this->c <br>";
    }

    private function secret() {
        echo "Private method";
    }

    protected function test() {
        echo "Protected method";
    }
}

$obj = new Demo();
echo $obj->a . "<br>";
$obj->show();
?>