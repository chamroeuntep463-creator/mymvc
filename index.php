<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>oop</title>
</head>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 20px;
}

h1 {
    color: #333;
    background-color: #f2f2f2;
    text-align: center;
}
</style>

<body>
    <h1>OOP PHP</h1>
    <?php
    class person{
        public $name;
        public $age;
        public function showperson(){
            return ($this->name.$this->age);
        }
        }
        $person1 = new person();
        
        $person1->name ="John";
        $person1->age = 30;
        echo $person1->showperson();
    ?>

</body>

</html>