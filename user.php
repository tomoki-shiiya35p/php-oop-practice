<?php
class User {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce() {
        return "こんにちは、私は{$this->name}です。{$this->age}歳です。<br>";
    }
    
    public function isAdult() {
        return $this->age >= 18;
    }
}

$user1 = new User("山田太郎", 25);
$user2 = new User("鈴木花子", 17);
$user3 = new User("鈴木一郎", 30);

echo $user1->introduce();
echo $user2->introduce();
echo $user3->introduce();

echo $message = $user1->isAdult() ? "成人です。<br>" : "未成年です。<br>";
echo $message = $user2->isAdult() ? "成人です。<br>" : "未成年です。<br>";
echo $message = $user3->isAdult() ? "成人です。<br>" : "未成年です。<br>";
?>