<?php

    // Check if the form was actually submitted via POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $name    = htmlspecialchars($_POST['cname']);
        $phone   = htmlspecialchars($_POST['cphone']);
        $email = htmlspecialchars($_POST['cemail']);
        $message = htmlspecialchars($_POST['cmessage']);

        // 2. Simple Validation
        if (empty($name)==true && empty($phone)==true && empty($email)==true && empty($message)==true) {
            echo "Name $name ";
            echo "Name $phone ";
            echo "Name $email ";
            echo "Name $message ";
            header("Location: contact.html?error='validation errors'");
        }

        $host = 'localhost';
        $db   = 'website';
        $user = 'web_user';
        $pass = 'sUa5E!H^7t7O';
        $charset = 'utf8mb4';

        // Data Source Name
        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);

            $sql = "INSERT INTO contacts (name, phone, email, message) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$name, $phone, $email, $message]);

        } catch (\PDOException $e) {
            // In production, you should log the error instead of echoing it
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
        header("Location: contact.html?status=ok");
    } else {
        // Redirect back to the form if they try to access this page directly
        header("Location: contact.html");
    }

?>