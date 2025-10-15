<?php
class Database {
    private $host = "localhost";
    private $db_name = "clinic_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection error: " . $e->getMessage());
        }
        return $this->conn;
    }
}

class History {
    private $conn;
    private $table = "history";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}

$database = new Database();
$db = $database->connect();
$history = new History($db);
$records = $history->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Appointments History</title>
    <style>
        body { font-family: "Poppins", sans-serif; background: #f8f9fa; }
        h2 { text-align: center; color: #2b7a78; margin-top: 30px; }
        table { width: 80%; margin: 30px auto; border-collapse: collapse; background: white; box-shadow: 0 0 10px #ccc; border-radius: 10px; overflow: hidden; }
        th, td { padding: 12px; text-align: center; border-bottom: 1px solid #ddd; }
        th { background: #2b7a78; color: white; }
        tr:hover { background-color: #f1f1f1; }
        a { color: #2b7a78; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Appointments History</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Doctor</th>
                <th>Major</th>
                <th>Location</th>
                <th>Completed</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $count = 1;
            while ($row = $records->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$count}</td>
                        <td>{$row['date']}</td>
                        <td>{$row['doctor_name']}</td>
                        <td>{$row['major']}</td>
                        <td><a href='{$row['location']}' target='_blank'>View</a></td>
                        <td>{$row['completed']}</td>
                    </tr>";
                $count++;
            }
            ?>
        </tbody>
    </table>
</body>
</html>
