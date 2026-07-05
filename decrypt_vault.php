<?php
//======================================================
// Secure decrypt_vault.php
// AES-256-GCM Decryption
//======================================================

$result = "";
$error = "";

require_once 'load_env.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {

        $payload = trim($_POST['encrypted_payload']);

        if (empty($payload)) {
            throw new Exception("Encrypted payload cannot be empty.");
        }

        /*
        ------------------------------------------
        Decode Base64 Payload
        ------------------------------------------
        */

        $decodedPayload = base64_decode($payload, true);

        if ($decodedPayload === false) {
            throw new Exception("Invalid Base64 payload.");
        }

        /*
        ------------------------------------------
        Extract IV (12 bytes)
        ------------------------------------------
        */

        $iv = substr($decodedPayload, 0, 12);

        /*
        ------------------------------------------
        Extract Authentication Tag (16 bytes)
        ------------------------------------------
        */

        $tag = substr($decodedPayload, 12, 16);

        /*
        ------------------------------------------
        Extract Ciphertext
        ------------------------------------------
        */

        $ciphertext = substr($decodedPayload, 28);

        /*
        ------------------------------------------
        Decrypt
        ------------------------------------------
        */

        $plaintext = openssl_decrypt(

            $ciphertext,

            'aes-256-gcm',

            $secretKey,

            OPENSSL_RAW_DATA,

            $iv,

            $tag

        );

        /*
        ------------------------------------------
        Authentication Tag Verification
        ------------------------------------------
        */

        if ($plaintext === false) {

            throw new Exception(
                "Authentication failed. The encrypted payload has been modified or is invalid."
            );

        }

        /*
        ------------------------------------------
        Decode JSON
        ------------------------------------------
        */

        $medicalRecord = json_decode($plaintext, true);

        if (!$medicalRecord) {

            throw new Exception(
                "Unable to decode decrypted medical record."
            );

        }

        $result = $medicalRecord;

    }

    catch (Exception $e) {

        $error = $e->getMessage();

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<title>MediChain Secure Decryption</title>

<style>

body{

    background:#f4f4f4;
    font-family:Arial, Helvetica, sans-serif;

}

.container{

    width:750px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 10px rgba(0,0,0,.2);

}

textarea{

    width:100%;
    padding:10px;
    box-sizing:border-box;
    margin-top:10px;
    margin-bottom:20px;

}

button{

    width:100%;
    padding:12px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;

}

button:hover{

    background:#218838;

}

.output{

    margin-top:20px;
    padding:20px;
    background:#f8f8f8;
    border-radius:5px;

}

.success{

    color:green;

}

.error{

    color:red;

}

</style>

</head>

<body>

<div class="container">

<h2>Secure Medical Record Decryption</h2>

<form method="POST">

<label>Encrypted Payload (Base64)</label>

<textarea
name="encrypted_payload"
rows="10"
placeholder="Paste encrypted payload here..."
required></textarea>

<button type="submit">

Decrypt Record

</button>

</form>

<?php if($error!=""){ ?>

<div class="output error">

<strong>Error:</strong>

<br><br>

<?php echo htmlspecialchars($error); ?>

</div>

<?php } ?>

<?php if(!empty($result)){ ?>

<div class="output">

<h3 class="success">Medical Record Successfully Decrypted</h3>

<p>

<strong>Patient Name:</strong>

<?php echo htmlspecialchars($result['patient_name']); ?>

</p>

<p>

<strong>Illness History:</strong>

</p>

<textarea
rows="6"
readonly><?php echo htmlspecialchars($result['illness_history']); ?></textarea>

</div>

<?php } ?>

</div>

</body>

</html>