<?php
session_start();
include 'config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM teachers WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Use password_verify to check hashed password
        if (password_verify($password, $user['password'])) {
            $_SESSION['teacher'] = $username;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Sai mật khẩu. Vui lòng thử lại.";
        }
    } else {
        $error = "Tên đăng nhập không tồn tại.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('https://images.unsplash.com/photo-1556761175-4b46a572b786') no-repeat center center fixed;
            background-size: cover;
        }
        .login-container {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        .input-group {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 12px;
            top: 10px;
            color: #999;
        }
        .input-group input {
            padding-left: 40px;
            border-radius: 8px;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 10px;
            cursor: pointer;
        }
        .btn-login {
            background-color: #e74c3c;
            color: white;
            border-radius: 8px;
        }
        .btn-login:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-box">
        <h3 class="text-center text-danger mb-3">Welcome to <br>Teacher Portal</h3>
        <form method="POST" action="index.php">
            <div class="input-group mb-3">
                <span class="input-icon"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>
            <div class="input-group mb-3">
                <span class="input-icon"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                <span class="toggle-password" onclick="togglePassword()"><i class="far fa-eye" id="toggleIcon"></i></span>
            </div>
            <button type="submit" class="btn btn-login w-100">SIGN IN</button>
            <div class="text-center mt-3">
                <small>Don't have an account? <a href="register.php" class="text-decoration-none text-primary">Sign up</a></small>
            </div>
            <?php if (!empty($error)) echo "<div class='alert alert-danger mt-3 text-center'>$error</div>"; ?>
        </form>
    </div>
</div>

<!-- JS for password toggle -->
<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>

</body>
</html>
