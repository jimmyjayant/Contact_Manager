<?php
    declare(strict_types=1);

    requireFile(dirname(__DIR__) . "/Config/Database_Connection.php");
    requireFile(dirname(__DIR__) . '/Helpers/sanitize_input_helper.php');
    requireFile(dirname(__DIR__) . "/Filters/validationFilters.php");
    requireFile(dirname(__DIR__) . "/Filters/IsPost.php");
    requireFile(dirname(__DIR__) . "/Filters/csrf.php");

    ini_set("display_errors", 0);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    IsPost('register', 'register', false);

    csrf('register', 'register');

    // Loop through the key value pairs in $_POST superglobal array
    foreach($_POST as $x => $y)
    {
        // Check and sanitize the user input that is form data
        $$x = sanitize_input($y);
        // Put form data in a session variable array in case validation fails
        $_SESSION['register']['formData'][$x] = $y;
    }

    // Validate user provided form data
    validateFirstname('register', $firstname, 100, false);
    validateLastname('register', $lastname, 100, false);
    validateEmail('register', $email, false);
    validatePassword('register', $password);
    validateMobile('register', $mobile);

    // Redirect to show validation errors
    DisplayValidationErrors('register', 'register', false);

    // Convert plain text password to hash
    $password = password_hash($password, PASSWORD_DEFAULT);

    // user token
    $token = bin2hex(random_bytes(32));

    // sql statement to insert new user into user table in contact_manager_db database
    $sql = "INSERT INTO user(firstname, lastname, email, user_password, contact, token) 
            VALUES('$firstname', '$lastname', '$email', '$password', $mobile, '$token')";

    try
    {
        $conn = $GLOBALS['conn'];
        if(!$conn)
        {
            $_SESSION['register']['error'] = "Database server unavailable. Please try again later!";
            header("Location: register");
            exit();
        }

        $result = $conn->query($sql);
        if($result === true)
        {
            $_SESSION['user_token'] = $token;
            $_SESSION['username'] = $firstname;
            header("Location: dashboard");
            exit();
        }
    }
    catch(mysqli_sql_exception $e)
    {
        //echo $e->getMessage();
        if($e->getCode() == 1062)
        {
            error_log($e->getMessage(), 3, dirname(__DIR__, 2) . "/writable/logs/error_log.txt");
            $_SESSION['register']['error'] = "Email Already Exists!";
            header("Location: register");
            exit();
        }
        else
        {
            error_log($e->getMessage(), 3, dirname(__DIR__, 2) . "/writable/logs/error_log.txt");
            $_SESSION['register']['error'] = "Error Registering User. Please try again later!";
            header("Location: register");
            exit();
        }
    }
?>
