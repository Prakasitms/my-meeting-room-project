
<?php 

    $host = 'localhost'; // Database host
    $dbname = 'meeting_room'; // Database name
    $user = 'root'; // Database username
    $pass = ''; // Database password

    try {
        $con = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        // Set PDO attributes if needed
        $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "Connected successfully";
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }

?>