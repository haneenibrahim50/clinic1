<?php
// --- 1. OOP: Classes ---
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
            die("DB Error: " . $e->getMessage());
        }
        return $this->conn;
    }
}

class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }
}

// --- 2. Logic: Handle Form Submission ---
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $database = new Database();
    $db = $database->connect();
    $user = new User($db);

    $email = $_POST['email'];
    $password = $_POST['password'];

    $login = $user->login($email, $password);

    if ($login) {
        session_start();
        $_SESSION['user'] = $login['name'];
        $message = "<div class='alert alert-success'>Welcome, {$login['name']}!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Invalid Email or Password!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VCare Login</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .account-form {
            max-width: 400px;
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 10px #ccc;
        }
        .bg-blue { background-color: #2b7a78 !important; }
        .btn-primary { background-color: #2b7a78; border: none; }
        footer { margin-top: 50px; }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-blue sticky-top">
        <div class="container">
            <a class="fw-bold text-white text-decoration-none h3" href="./index.html">VCare</a>
            <div class="collapse navbar-collapse justify-content-end">
                <div class="d-flex gap-3">
                    <a class="btn btn-outline-light" href="./index.html">Home</a>
                    <a class="btn btn-outline-light" href="./majors.html">Majors</a>
                    <a class="btn btn-outline-light" href="./doctors/index.html">Doctors</a>
                    <a class="btn btn-outline-light" href="./login.php">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb" class="fw-bold my-4 h4 text-center">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a class="text-decoration-none" href="./index.html">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Login</li>
            </ol>
        </nav>

        <?= $message ?>

        <div class="account-form mx-auto mt-3">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label required-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label required-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="text-center mt-3">
                <span>Don't have an account?</span>
                <a class="link" href="./register.php">Create account</a>
            </div>
        </div>
    </div>

    <footer class="container-fluid bg-blue text-white py-3">
        <div class="container text-center">
            <h5>About Us</h5>
            <p>VCare Clinic — your health, our care.</p>
        </div>
    </footer>
</body>
</html>
