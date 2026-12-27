<?php
    // PHP Script for Login Page
    requireFile(dirname(__DIR__) . "/Config/Database_Connection.php");
    requireFile(dirname(__DIR__) . '/Helpers/sanitize_input_helper.php');
    requireFile(dirname(__DIR__) . '/Filters/validationFilters.php');
    requireFile(dirname(__DIR__) . '/Filters/IsPost.php');
    requireFile(dirname(__DIR__) . '/Filters/csrf.php');

    // Do not display the error to the user
    ini_set("display_errors", 0);

    // Report MySQL Database errors
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    IsPost('login', 'login', false);

    /* If the session variable csrf_token and post variable csrf_token are not set OR 
        both of these variables are not equal to one another, then 
    */
    csrf('login', 'login');

    // Loop through the key value pairs in $_POST superglobal array
    foreach($_POST as $x => $y)
    {
        // Check and sanitize the user input that is form data
        $$x = sanitize_input($y);
        // Put form data in a session variable array in case validation fails
        $_SESSION['login']['formData'][$x] = $y;
    }

    // Validate email
    validateEmail('login', $email, false);
    
    // Validate password
    validatePassword('login', $password);

    // sql statement to get particular user record from user table in contact_manager_db database
    $sql = "SELECT user_password FROM user WHERE email='{$email}'";

    try
    {
        //global $conn;
        $conn = $GLOBALS['conn'];
        if(!$conn)
        {
            $_SESSION['login']['error'] = "Database server unavailable. Please try again later!";
            header("Location: login");
            exit();
        }

        $result = $conn->query($sql);

        if($result->num_rows == 1)
        {
            $row = $result->fetch_assoc();

            // Verify the password
            if(password_verify($password, $row['user_password']))
            {
                // Update the token field of the respective user id with a new one
                $token = bin2hex(random_bytes(32));
                $UpdateTokenQuery = "UPDATE user SET token='{$token}' WHERE email='{$email}'";

                try
                {
                    $result = $conn->query($UpdateTokenQuery);

                    if($result === TRUE)
                    {
                        // Again retrieve that particular user record with newly inserted token
                        $RetrieveUserRecordWithToken = 
                        "SELECT firstname, token FROM user WHERE email='{$email}' 
                        AND token='{$token}'";

                        try
                        {
                            $result = $conn->query($RetrieveUserRecordWithToken);

                            if($result->num_rows == 1)
                            {
                                $row = $result->fetch_assoc();

                                session_regenerate_id(true);

                                $_SESSION['user_token'] = $row['token'];
                                $_SESSION['username'] = $row['firstname'];
                                header("Location: dashboard");
                                exit();
                            }
                        }
                        catch(mysqli_sql_exception $e)
                        {
                            error_log($e->getMessage(), 3, dirname(__DIR__, 2) . "/writable/logs/error_log.txt");
                            $_SESSION['login']['error'] = "Database server unavailable. Please try again later!";
                            header("Location: login");
                            exit();
                        }
                    }
                    else
                    {
                        $_SESSION['login']['error'] = "Database server unavailable. Please try again later!";
                        header("Location: login");
                        exit();
                    }
                }
                catch(mysqli_sql_exception $e)
                {
                    error_log($e->getMessage(), 3, dirname(__DIR__, 2) . "/writable/logs/error_log.txt");
                    $_SESSION['login']['error'] = "Database server unavailable. Please try again later!";
                    header("Location: login");
                    exit();
                }
            }
            else
            {
                $_SESSION['login']['error'] = "Wrong Credentials!";
                header("Location: login");
                exit();
            }
        }
        else
        {
            $_SESSION['login']['error'] = "Wrong Credentials!";
            header("Location: login");
            exit();
        }
    }
    catch(mysqli_sql_exception $e)
    {
        error_log($e->getMessage(), 3, dirname(__DIR__, 2) . "/writable/logs/error_log.txt");
        $_SESSION['login']['error'] = "Wrong Credentials!";
        header("Location: login");
        exit();
    }
?>
