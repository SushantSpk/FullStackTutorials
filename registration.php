<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Collect data
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    $errors = [];


    if (empty($name) || empty($email) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }
    if (!preg_match('/[[:punct:]]/', $password)) {
        $errors[] = "Password must contain at least one special character.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }


    if (empty($errors)) {
        
        $file = 'users.json'; // [cite: 13]


        $json_data = @file_get_contents($file);
        $users = $json_data ? json_decode($json_data, true) : [];

        if ($users === null) {
            $users = [];
        }


        $hashed_password = password_hash($password, PASSWORD_DEFAULT);


        $new_user = [
            'name' => $name,
            'email' => $email,
            'password' => $hashed_password
        ];


        $users[] = $new_user;


        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {

            echo "<div style='color: green; text-align: center;'>
                    <h3>Registration Successful!</h3>
                    <p>User has been added to users.json.</p>
                    <a href='index.html'>Go Back</a>
                  </div>";
        } else {

            echo "<div style='color: red;'>Error: Could not save data.</div>";
        }

    } else {
        echo "<div style='color: red; padding: 20px;'>";
        echo "<h3>Registration Failed:</h3><ul>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul><a href='index.html'>Go Back</a></div>";
    }
}
?>