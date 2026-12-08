<!-- 
// Q38: Constructor and destructor using a BankAccount class -->
<?php
class BankAccount {
    private $holder;
    private $balance;

    // Runs automatically when the object is created
    public function __construct($holder, $balance = 0) {
        $this->holder = $holder;
        $this->balance = $balance;
        echo "Constructor: Account opened for {$this->holder} with balance Rs. {$this->balance}<br>";
    }

    public function deposit($amount) {
        $this->balance += $amount;
        echo "{$this->holder} deposited Rs. $amount. New balance: Rs. {$this->balance}<br>";
    }

    // Runs automatically when the object is destroyed
    public function __destruct() {
        echo "Destructor: Account of {$this->holder} closed. Final balance: Rs. {$this->balance}<br>";
    }
}

echo "<h3>Constructors and Destructors</h3>";

$acc1 = new BankAccount("Ravi", 1000);
$acc1->deposit(500);

$acc2 = new BankAccount("Sita");
$acc2->deposit(2000);

echo "<br>Destroying \$acc1 manually using unset()...<br>";
unset($acc1);                      // destructor called immediately

echo "<br>End of script reached. Remaining objects are destroyed now.<br>";
// $acc2's destructor runs automatically after this point
?>