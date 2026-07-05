<?php
// =======================================================
// Secure search.php
// Refactored using PDO Prepared Statements
// =======================================================

require_once 'db_config.php';

$keyword = $_GET['keyword'] ?? '';

// Remove leading/trailing spaces
$keyword = trim($keyword);

try {

    // Prepare SQL statement
    $stmt = $pdo->prepare("
        SELECT id, name, illness_history
        FROM patient_records
        WHERE name LIKE :keyword
    ");

    // Bind parameter
    $stmt->bindValue(
        ':keyword',
        "%{$keyword}%",
        PDO::PARAM_STR
    );

    // Execute query
    $stmt->execute();

    $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(count($records) > 0){

        foreach($records as $row){

            echo "<div>";
            echo "<strong>Result found for keyword:</strong> "
                . htmlspecialchars(
                    $keyword,
                    ENT_QUOTES,
                    'UTF-8'
                );

            echo "<br>";

            echo "<strong>Patient:</strong> "
                . htmlspecialchars(
                    $row['name'],
                    ENT_QUOTES,
                    'UTF-8'
                );

            echo " | ";

            echo "<strong>History:</strong> "
                . htmlspecialchars(
                    $row['illness_history'],
                    ENT_QUOTES,
                    'UTF-8'
                );

            echo "</div><hr>";

        }

    }
    else{

        echo "No records found for "
            . htmlspecialchars(
                $keyword,
                ENT_QUOTES,
                'UTF-8'
            );

    }

}
catch(PDOException $e){

    die("Database Error.");

}
?>