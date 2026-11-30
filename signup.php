<!--<form action="submit.php" method="POST"
<fieldset>

First Name: <?php echo $_POST["myFName"]; ?><br>
Last Name: <?php echo $_POST["myLName"]; ?><br>
Your email address is: <?php echo $_POST["myEmail"]; ?>

</body>
</html>-->

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars(stripslashes(trim($_POST['myFName'])));
    $email = filter_var(trim($_POST['myEmail']), FILTER_SANITIZE_EMAIL);

    // Validate input data
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format";
    } else {
        echo "Thank you, " . $name . "! We have received your details.";
    }
}
?>
