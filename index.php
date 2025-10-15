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

class Major {
    private $conn;
    private $table = "majors";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

$database = new Database();
$db = $database->connect();
$major = new Major($db);
$majors = $major->getAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clinic - Home</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #f7f9fa;
            margin: 0;
            text-align: center;
        }
        header {
            background-color: #2b7a78;
            color: white;
            padding: 20px;
        }
        h2 {
            color: #2b7a78;
            margin-top: 40px;
        }
        .majors {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin: 20px auto;
            max-width: 1000px;
        }
        .major-card {
            background: #fff;
            width: 250px;
            margin: 15px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            padding: 20px;
            text-align: center;
        }
        .major-card img {
            width: 100%;
            border-radius: 8px;
            height: 150px;
            object-fit: cover;
        }
        .major-card h3 {
            color: #2b7a78;
            margin: 10px 0 5px;
        }
        .major-card p {
            color: #555;
            font-size: 14px;
        }
        footer {
            background-color: #2b7a78;
            color: white;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Welcome to Our Clinic</h1>
        <p>Providing quality healthcare for you and your family</p>
    </header>

    <h2>Our Departments</h2>

    <div class="majors">
        <?php if (!empty($majors)): ?>
            <?php foreach ($majors as $m): ?>
                <div class="major-card">
                    <?php if (!empty($m['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($m['image']); ?>" alt="Department">
                    <?php else: ?>
                        <img src="assets/default.jpg" alt="Default Image">
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($m['name']); ?></h3>
                    <p><?php echo htmlspecialchars($m['description']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No departments available yet.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Clinic Management System</p>
    </footer>

</body>
</html>