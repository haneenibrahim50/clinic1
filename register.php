<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "clinic";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("DB connection failed: " . $this->conn->connect_error);
        }
    }
}

class User {
    private $db;
    public function __construct($db) {
        $this->db = $db;
    }
    public function register($name, $phone, $email, $password) {
        $stmt = $this->db->conn->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param("ssss", $name, $phone, $email, $hashed);
        return $stmt->execute();
    }
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $db = new Database();
    $user = new User($db);

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($user->register($name, $phone, $email, $password)) {
        $message = "Account created successfully!";
    } else {
        $message = "Error creating account.";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap.min.css" />
    <link rel="stylesheet" href="./assets/styles/pages/main.css">
    <title>Register</title>
</head>
<body>
    <div class="page-wrapper">
        <nav class="navbar navbar-expand-lg bg-blue sticky-top navbar-light">
            <div class="container">
                <a class="fw-bold text-white m-0 text-decoration-none h3" href="./index.php">VCare</a>
                <div class="collapse navbar-collapse justify-content-end">
                    <div class="d-flex gap-3 flex-wrap justify-content-center" role="group">
                        <a class="btn btn-outline-light" href="./index.php">Home</a>
                        <a class="btn btn-outline-light" href="./majors.php">Majors</a>
                        <a class="btn btn-outline-light" href="./doctors.php">Doctors</a>
                        <a class="btn btn-outline-light" href="./login.php">Login</a>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container">
            <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4">
                <ol class="breadcrumb justify-content-center">
                    <li class="breadcrumb-item"><a href="./index.php">Home</a></li>
                    <li class="breadcrumb-item active">Register</li>
                </ol>
            </nav>

            <?php if ($message): ?>
                <div class="alert alert-info text-center"><?= $message ?></div>
            <?php endif; ?>

            <div class="d-flex flex-column gap-3 account-form mx-auto mt-5" style="max-width: 500px;">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone</label>
                        <input type="tel" class="form-control" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Create Account</button>
                </form>
                <div class="text-center mt-3">
                    <span>Already have an account?</span> <a href="./login.php">Login</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="container-fluid bg-blue text-white py-3 mt-5">
        <div class="row gap-2">
            <div class="col-sm">
                <h1>About Us</h1>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
            </div>
            <div class="col-sm">
                <h1>Links</h1>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="./index.php" class="text-white">Home</a>
                    <a href="./majors.php" class="text-white">Majors</a>
                    <a href="./doctors.php" class="text-white">Doctors</a>
                    <a href="./login.php" class="text-white">Login</a>
                    <a href="./register.php" class="text-white">Register</a>
                    <a href="./contact.php" class="text-white">Contact</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
