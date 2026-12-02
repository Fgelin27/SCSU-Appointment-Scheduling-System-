<?php
session_start();
require_once 'db_login.php';
$key = '0CVwf74NxScWWzwanssafFVf9dNdNTEt';
$providerSecretCode = 'TheSecretCodeIsASecretNoSpace';
$providerRoles = ['Professor', 'Advisor', 'Faculty', 'Tutor'];
$conn = new mysqli($hn, $un, $pw, $db);
if($conn -> connect_error) die ("Fatal Error");

if(isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $role = $_POST['role'];

    if($username === '' || $password === '' || $first_name === '' || $last_name === ''){
        $_SESSION['create_error'] = "All fields are required.";
        header("Location: account_create.php");
        exit;
    }

    //check provider secret code

    if(in_array($role, $providerRoles)) {

        $provider_code = $_POST['provider_code'] ?? '';

        if(!hash_equals($providerSecretCode, $provider_code)) {
            $_SESSION['create_error'] = "Invalid provider secret code.";
            header("Location: account_create.php");
            exit;
        }

    }

    //Prevent Duplicate Username

    $check_stmt = $conn->prepare("SELECT AccountID FROM account WHERE Username = ?");
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if($check_result->num_rows > 0){
        $_SESSION['create_error'] = "Username already exists. Please choose another one.";
        $check_stmt->close();
        header("Location: account_create.php");
        exit;
    }
    $check_stmt->close();

    $account_statement = "INSERT INTO account (Username, Password, First_name, Last_name, Role) VALUES ('$username', AES_ENCRYPT('$password', '$key'), '$first_name', '$last_name', '$role')";


    if($conn->query($account_statement)) {

        $_SESSION['account_created'] = "New account created successfully";

        header("Location: account_login.php");
        exit;
    } else {
        echo "Error: could not create account.";
    }
    $conn->close();
}
?>