<?php
require_once('includes/socials/googleconfig.php');
$connection = connect();

$provider = "Google"; // Set the provider explicitly for testing

if ($provider) {
    try {
        $hybridauth = new Hybridauth\Hybridauth($config);
        $adapter = $hybridauth->authenticate($provider);

        // Access user profile after successful authentication
        $userProfile = $adapter->getUserProfile();

        $email = $userProfile->email;
        $lastname = $userProfile->lastName;
        $name = $userProfile->firstName;

        $adapter->disconnect(); // Disconnect the adapter after you've finished using it
        $Registeration_source = 2;


        $query      = "SELECT * FROM `users` WHERE `user_email` = ? AND `Registeration_source` = ?";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, 'si', $email, $Registeration_source);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            $_SESSION['useremail'] = $row['user_email'];
            $_SESSION['userid']    = $row['id'];
            $_SESSION['name']      = $row['username'];
            $_SESSION['loggedin'] = true;

            header("location: index");
        } else {

            // Define the directory path where you want to save the file
            $userProfile = $adapter->getUserProfile();

            // Define the directory path where you want to save the file
            $directoryPath = 'uploads/images/'; // Directory path

            // Retrieve the image URL
            $imageURL = $userProfile->photoURL;

            // Generate a random file name with extension
            $randomFileName = uniqid() . '.jpg'; // Example: 123abc.jpg

            // Get the image data from the URL
            $imageData = file_get_contents($imageURL);

            // Save the profile picture directly to the specified directory with the random file name
            $randomFilePath = $directoryPath . $randomFileName;
            file_put_contents($randomFilePath, $imageData);
            // calling this function from configuration.php
            $status = createwithgoogleaccount($name, $lastname, $email, $randomFileName);
            if ($status === 'account created succesfully') {
                header("location: index");
            } else {
                $_SESSION['logout_message'] = "Something Went Wrong Please Try Laer !";
                header("location: login");
            }
        }
        $adapter->disconnect();
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Error: Provider not specified or unknown.";
}

function createwithgoogleaccount($name, $lastname, $email, $profile_image)
{
    $connection = connect();

    $name               = $name;
    $lastname           = $lastname;
    $email              = $email;
    $profile_image              = $profile_image;

    $name = senitizingdata($name);
    $lastname = senitizingdata($lastname);
    $email = senitizingdata($email);
    $profile_image = senitizingdata($profile_image);


    if (empty($name) || empty($lastname) || empty($email) || empty($profile_image)) {
        return 'missing fields';
    }

    $status =  signupuser($name, $lastname, $email, $profile_image);
    if ($status === true) {
        return 'account created succesfully';
    }
    if ($status === 'data not inserted') {
        return 'data does not insert in the database';
    }
    if ($status === 'insert query does not prepared') {
        return 'data does not insert in the database';
    }
}



function signupuser($name, $lastname, $email, $profile_image)
{
    $connection  = connect();

    $verifytoken = md5(rand());
    $Registeration_source = 2;
    $activity_status = 1;
    $insertsql = "INSERT INTO `users` (`username`, `last_name`, `user_email`, `verify_token`, `Registeration_source`, `user_profile`, `active`) VALUES (?, ? , ? ,?, ?, ?, ?)";

    if ($statement = mysqli_prepare($connection, $insertsql)) {
        mysqli_stmt_bind_param($statement, 'ssssisi', $name, $lastname, $email, $verifytoken, $Registeration_source, $profile_image, $activity_status);
        mysqli_stmt_execute($statement);

        mysqli_stmt_get_result($statement);

        if (mysqli_affected_rows($connection)) {
            $sql      = "SELECT * FROM `users` WHERE `user_email` = ? AND `Registeration_source` = ?";
            $stmt = mysqli_prepare($connection, $sql);
            mysqli_stmt_bind_param($stmt, 'si', $email, $Registeration_source);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_fetch_assoc($result);
            $_SESSION['name'] = $row['username'];
            $_SESSION['userid'] = $row['id'];
            $_SESSION['lastname'] = $row['last_name'];
            $_SESSION['email']    = $row['user_email'];
            $_SESSION['loggedin'] = true;
            return true;
        } else {
            return 'data not inserted';
        }
        mysqli_stmt_close($statement);
    } else {
        return 'insert query does not prepared';
    }
}
