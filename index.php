<!DOCTYPE html>
<html>
<head>
    <title>php example activity2</title>
</head>
<body>

    <h1>PHP Examples</h1>
    <hr>

    <!-- Math Functions -->
    <h2>Math Functions</h2>
    <?php
    $number = 25;

    echo "Absolute Value: " . abs($number) . "<br>";
    echo "Rounded Value: " . round($number) . "<br>";
    echo "Square Root of 16: " . sqrt(16) . "<br>";
    echo "Random Number (1-100): " . rand(1, 100) . "<br>";
    echo "Power of 2^3: " . pow(2, 3) . "<br>";
    ?>

    <hr>

    <!-- Loops -->
    <h2>Loops</h2>
    <?php
    echo "<h3>For Loop Example:</h3>";
    for ($i = 1; $i <= 5; $i++) {
        echo "Number: $i <br>";
    }

    echo "<h3>While Loop Example:</h3>";
    $j = 1;
    while ($j <= 3) {
        echo "Count: $j <br>";
        $j++;
    }
    ?>

    <hr>

    <!-- Concatenate Strings -->
    <h2>Concatenate Strings</h2>
    <?php
    $firstName = "Juan";
    $lastName = "Tactay";
    $fullName = $firstName . " " . $lastName;

    echo "Full Name: " . $fullName;
    ?>

    <hr>

    <!-- Constants -->
    <h2>Constants</h2>
    <?php
    define("SITE_NAME", "My Awesome Website");
    define("PI", 3.14159);

    echo "Welcome to " . SITE_NAME . "!<br>";
    echo "The value of PI is " . PI;
    ?>

    <hr>

    <!-- PHP Superglobals -->
    <h2>PHP Superglobals</h2>
    <?php
    echo "<h3>Using Superglobals</h3>";

    echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
    echo "Server Address: " . $_SERVER['SERVER_ADDR'] . "<br>";
    echo "Request Method: " . $_SERVER['REQUEST_METHOD'] . "<br>";
    echo "Script Filename: " . $_SERVER['SCRIPT_FILENAME'] . "<br>";
    ?>

    <hr>

    <!-- Sample Form Handling -->
    <h2>PHP Form Handling Example</h2>
    <form action="" method="post">
        Name: <input type="text" name="name"><br><br>
        Email: <input type="email" name="email"><br><br>
        <input type="submit" value="Submit">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = htmlspecialchars($_POST["name"]);
        $email = htmlspecialchars($_POST["email"]);

        echo "<h2>Form Submitted Successfully!</h2>";
        echo "Name: " . $name . "<br>";
        echo "Email: " . $email;
    } else {
        echo "Please submit the form.";
    }
    ?>

</body>
</html>
