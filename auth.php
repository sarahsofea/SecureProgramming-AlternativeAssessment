<?php
// =======================================================
// Secure auth.php
// Unicode-safe validation + Argon2id hashing
// =======================================================

require_once 'db_config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $inputKey = trim($_POST['auth_key']);

    /*
    -----------------------------------------
    Unicode-aware boundary validation
    -----------------------------------------
    */

    if(mb_strlen($inputKey,'UTF-8') > 256){

        die("Authentication key exceeds maximum length.");

    }

    /*
    -----------------------------------------
    Retrieve stored password hash
    -----------------------------------------
    */

    $stmt = $pdo->prepare(
        "SELECT auth_key_hash
        FROM staff_credentials
        WHERE username = :username"
    );

    $stmt->execute([

        ':username' => $_POST['username']

    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if(!$user){

        die("Invalid credentials.");

    }

    /*
    -----------------------------------------
    Verify Argon2id password
    -----------------------------------------
    */

    if(password_verify($inputKey,$user['auth_key_hash'])){

        echo "Access Granted.";

    }
    else{

        echo "Invalid Authentication Key.";

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>Medical Staff Login</title>

<style>

body{

    background:#f4f4f4;
    font-family:Arial;
    margin:40px;

}

.container{

    width:450px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,.2);

}

input{

    width:100%;
    padding:10px;
    margin-top:10px;
    margin-bottom:20px;

}

button{

    padding:10px 20px;
    background:green;
    color:white;
    border:none;
    cursor:pointer;

}

button:hover{

    background:darkgreen;

}

</style>

</head>

<body>

<div class="container">

<h2>Staff Authentication</h2>

<form action="auth.php" method="POST">

<label>Username</label>

<input
type="text"
name="username"
required>

<label>Authentication Key</label>

<input
type="password"
name="auth_key"
required>

<button type="submit">

Login

</button>

</form>

</div>

</body>

</html>