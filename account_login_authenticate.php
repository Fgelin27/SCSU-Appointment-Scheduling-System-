<?php

# Connect to mysql database (Requires an already created database with the name in db_login.php)
session_start();
require_once 'db.php'; #db_login.php stores the database hostname, username, password, and db name
$key = '0CVwf74NxScWWzwanssafFVf9dNdNTEt'; #$key is used for encrypting the entered password
// $conn = new mysqli($hn, $un, $pw, $db);
// if($conn -> connect_error) die ("Fatal Error");

$query = "SELECT * FROM account";
$result = $conn -> query($query);
if(!$result) die ("Fatal Error");
$rows = $result -> num_rows;
if($_SERVER["REQUEST_METHOD"] == "POST") {
    # Get username and password from the form in account_login.php
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === '' || $password === ''){
        $_SESSION['login_error'] = "Username and password are required,";
        header("Location: account_login.php");
        exit;

    }

    # Prepares statement for mysql, retrieves all accounts where username and password match (Two accounts shouldn't share same user and pass)
    $login_statement=$conn->prepare("SELECT * FROM account WHERE Username = ? AND Password = AES_ENCRYPT(?,?);");
    $login_statement->bind_param("sss", $username, $password, $key);
    $login_statement->execute();
    $statement_result = $login_statement->get_result();

    # If there is a row in the result, then an account matches the entered username and password
    if($statement_result->num_rows > 0) {
        # Store the account's info to the session so other pages can access it
        $result_row = mysqli_fetch_assoc($statement_result);
        $_SESSION['accountID'] = $result_row['AccountID'];
        $_SESSION['firstName'] = $result_row['First_name'];
        $_SESSION['lastName'] = $result_row['Last_name'];

        $_SESSION['lastName'] = $result_row['Last_name'];
        $_SESSION['role'] = $result_row['Role'];

        // Redirect students to the appointment scheduling page
        if (strtolower(trim($result_row['Role'])) === 'student') {
            header('Location: appointments/book_appointment.php');
            exit;
        }

        // Redirect providers to the availability management page
        $providerRoles = ['professor', 'advisor', 'faculty', 'tutor'];

        if (in_array(strtolower(trim($result_row['Role'])), $providerRoles)) {
            header('Location: provider/availability.php');
            exit;
        }
        // After main pages are created, display a welcome message
        echo "Welcome " . $_SESSION['firstName'] . " " . $_SESSION['lastName'] . "!";

    } else {
        $_SESSION['login_error'] = "An invalid username or password was entered.";
        header("Location: account_login.php");
        exit;
    }
    /* Debug messages to test reading data from form and storing it in session
    echo "$username";
    echo "$password";
    echo "$key";
    echo $statement_result->num_rows;
    echo $_SESSION['accountID'];
    echo $_SESSION['firstName'];
    echo $_SESSION['lastName'];
    */
}
?>