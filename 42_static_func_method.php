<!-- Static function and Properties -->
<?php
class Counter {
    public static $count = 0;
    //creating static function with static properties    
    static function increase() {
        self::$count++;
    }

    static function display() {
        echo "Count: " . self::$count;
    }
}

Counter::increase();        //calling static methods
Counter::increase();
Counter::increase();

Counter::display();
?>