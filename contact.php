<?php
class Database {
    private $host = "localhost";
    private $db_name = "clinic_db";
    private $username = "root";
    private $password = "";
    private $conn;

    public function connect() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                                  $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
        return $this->conn;
    }
}

class Contact {
    private $conn;
    private $table = "contact_messages";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function sendMessage($name, $email, $subject, $message) {
        $query = "INSERT INTO {$this->table} (name, email, subject, message)
                  VALUES (:name, :email, :subject, :message)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":subject", $subject);
        $stmt->bindParam(":message", $message);
        return $stmt->execute();
    }
}

$database = new Database();
$db = $database->connect();
$contact = new Contact($db);

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    if ($contact->sendMessage($name, $email, $subject, $message)) {
        $msg = "Message sent successfully!";
    } else {
        $msg = "Error sending message.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact - Clinic</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f7f9fa;
            text-align: center;
        }
        h2 { color: #2b7a78; }
        form {
            background: #fff;
            padding: 20px;
            margin: 40px auto;
            width: 400px;
            box-shadow: 0 0 10px #ccc;
            border-radius: 10px;
        }
        input, textarea {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #2b7a78;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
        button:hover { background-color: #205a58; }
        p { color: green; }
    </style>
</head>
<body>
    <h2>Contact Us</h2>

    <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br>

        <label>Subject:</label><br>
        <input type="text" name="subject" required><br>

        <label>Message:</label><br>
        <textarea name="message" rows="5" required></textarea><br>

        <button type="submit">Send</button>
    </form>
</body>
</html>