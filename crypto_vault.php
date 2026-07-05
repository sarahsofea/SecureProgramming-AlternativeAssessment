<?php

$result = "";
$error = "";

require_once 'load_env.php';

if($_SERVER['REQUEST_METHOD']=="POST"){

    try{

        $patientName = trim($_POST['patient_name']);
        $illnessHistory = trim($_POST['illness_history']);

        if(empty($patientName) || empty($illnessHistory)){

            throw new Exception(
                "All fields are required."
            );

        }

        /*
        ----------------------------------------
        Serialize Medical Record
        ----------------------------------------
        */

        $medicalRecord = json_encode([

            "patient_name"=>$patientName,

            "illness_history"=>$illnessHistory

        ]);

        /*
        ----------------------------------------
        Generate 12-byte IV
        ----------------------------------------
        */

        $iv = random_bytes(12);

        /*
        ----------------------------------------
        Authentication Tag
        ----------------------------------------
        */

        $tag = "";

        /*
        ----------------------------------------
        Encrypt
        ----------------------------------------
        */

        $ciphertext = openssl_encrypt(

            $medicalRecord,

            'aes-256-gcm',

            $secretKey,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        if($ciphertext===false){

            throw new Exception(
                "Encryption Failed."
            );

        }

        /*
        ----------------------------------------
        Payload Serialization

        IV + TAG + Ciphertext

        ----------------------------------------
        */

        $payload = base64_encode(

            $iv .
            $tag .
            $ciphertext

        );

        $result = $payload;

    }

    catch(Exception $e){

        $error = $e->getMessage();

    }

}

?>

<!DOCTYPE html>

<html>

<head>

<title>MediChain Crypto Vault</title>

<style>

body{

font-family:Arial;
background:#f4f4f4;

}

.container{

width:700px;
margin:auto;
margin-top:40px;
background:white;
padding:30px;
border-radius:10px;

}

input,textarea{

width:100%;
padding:10px;
margin-top:10px;
margin-bottom:20px;

}

button{

padding:12px 25px;
background:#007BFF;
color:white;
border:none;
cursor:pointer;

}

button:hover{

background:#0056b3;

}

</style>

</head>

<body>

<div class="container">

<h2>Secure Medical Record Encryption</h2>

<form method="POST">

<label>Patient Name</label>

<input
type="text"
name="patient_name"
required>

<label>Illness History</label>

<textarea
name="illness_history"
rows="6"
required></textarea>

<button>

Encrypt Record

</button>

</form>

<?php

if($error!=""){

echo "<h3 style='color:red;'>$error</h3>";

}

if($result!=""){

echo "

<h3>Encrypted Payload</h3>

<textarea rows='10' readonly>

".$result."

</textarea>

";

}

?>

</div>

</body>

</html>