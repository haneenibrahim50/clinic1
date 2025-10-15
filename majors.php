<?php
class Database {
    private $host = "localhost";
    private $db_name = "clinic_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO("mysql:host={$this->host};dbname={$this->db_name};charset=utf8", $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("DB Connection failed: " . $e->getMessage());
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
        return $stmt;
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Majors - VCare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/styles/pages/main.css">
    <style>
        .majors-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .card {
            width: 18rem;
            box-shadow: 0 0 10px #ddd;
        }
        .bg-blue {
            background-color: #2b7a78 !important;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">
        <nav class="navbar navbar-expand-lg bg-blue sticky-top">
            <div class="container">
                <a class="fw-bold text-white text-decoration-none h3" href="./index.php">VCare</a>
                <div class="collapse navbar-collapse justify-content-end">
                    <div class="d-flex gap-3 flex-wrap">
                        <a class="btn btn-outline-light" href="./index.php">Home</a>
                        <a class="btn btn-outline-light" href="./majors.php">Majors</a>
                        <a class="btn btn-outline-light" href="./doctors/index.php">Doctors</a>
                        <a class="btn btn-outline-light" href="./login.php">Login</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4 text-center">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a class="text-decoration-none" href="./index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Majors</li>
                </ol>
            </nav>

            <div class="majors-grid">
                <?php while($row = $majors->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="card p-2">
                        <img src="assets/images/<?= htmlspecialchars($row['image']) ?>" class="card-img-top rounded-circle card-image-circle" alt="major">
                        <div class="card-body d-flex flex-column gap-1 justify-content-center">
                            <h4 class="card-title fw-bold text-center"><?= htmlspecialchars($row['title']) ?></h4>
                            <a href="./doctors/index.php?major=<?= urlencode($row['title']) ?>" class="btn btn-outline-primary card-button">Browse Doctors</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <footer class="container-fluid bg-blue text-white py-3 mt-5">
        <div class="container text-center">
            <h5>About Us</h5>
            <p>VCare Clinic — your health, our care.</p>
        </div>
    </footer>
</body>
</html>
