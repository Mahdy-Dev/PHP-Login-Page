<?php
session_start();
include_once 'includes/config.php';
require_once 'functions/functions.php';

$sql5 = "SELECT * FROM settings;";
$result5 = $conn->query($sql5);
$row5 = $result5->fetch_assoc();
$_SESSION['web-name'] = $row5['website_name'];
$_SESSION['web-img'] = $row5['website_logo'];
$_SESSION['web-footer'] = $row5['website_footer'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login (USER)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
        }
        .login-container {
            width: 400px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .logo-box {
            text-align: center;
            margin-bottom: 20px;
        }
        .social-login button {
            width: 100%;
            margin-bottom: 10px;
        }
        .divider {
            text-align: center;
            margin: 15px 0;
        }
    </style>
</head>
<body>

<?php 
if (!(isset($_SESSION['id']))){
?>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post"  autocomplete="on">
    <div class="login-container">
        <div class="logo-box">
            <img src="admin/upload/<?php echo $_SESSION['web-img']; ?>" alt="logo" width="200px" />
        </div>
        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email" required autocomplete="username"  />
        </div>
        <div class="mb-3 position-relative">
            <input type="password" name="pwd" id="password" class="form-control" placeholder="Password" required autocomplete="current-password"/>
            <i class="fa fa-eye position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword" style="cursor: pointer;"></i>
        </div>

        <div class="mb-3">
            <div class="g-recaptcha" data-sitekey="6LcxNlsrAAAAAH3pwBfccGLDzPuvefcFbtDV_SHq"></div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="forgot-password.php" class="text-decoration-none">Forgot Password?</a>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-3" name="login">Sign In</button>
    </form>
    <div class="text-center mt-3">
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </div>
    <div class="divider">OR</div>
    <div class="social-login">
        <a href="google-login.php" class="btn btn-outline-dark w-100">
            <i class="fab fa-google"></i> Continue with Google
        </a>
        <button class="btn btn-outline-dark w-100 mt-2" onclick="window.location.href='phone-login.php';">
            <i class="fas fa-phone"></i> Continue with Phone
        </button>
    </div>
</div>

<script>
document.getElementById("togglePassword").addEventListener("click", function () {
    var passwordField = document.getElementById("password");
    if (passwordField.type === "password") {
        passwordField.type = "text";
        this.classList.remove("fa-eye");
        this.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        this.classList.remove("fa-eye-slash");
        this.classList.add("fa-eye");
    }
});
</script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<?php } ?>

<?php
if(isset($_POST['login'])){

    // Validate reCAPTCHA
    $recaptcha_secret = '6LcxNlsrAAAAAJB4J7hjtIIBPvcDZ7kKIP6GSFVk';
    $recaptcha_response = $_POST['g-recaptcha-response'];
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$recaptcha_secret}&response={$recaptcha_response}");
    $captcha_success = json_decode($verify);

    if (!$captcha_success->success) {
        echo "<h4 id='error_login'>Please verify you are not a bot</h4>";
        exit;
    }

    if(empty($_POST['email'])){
        echo "<h4 id='error_login'>Enter email</h4>";
        exit;
    }

    if(empty($_POST['pwd'])){
        echo "<h4 id='error_login'>Enter password</h4>";
        exit;
    }

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['pwd']);

    $sql ="SELECT * FROM customers WHERE email='{$email}';";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['id'] = $row['id'];
            $_SESSION['customer_role'] = $row['customer_role'];
            header("location:index.php?id={$_SESSION['id']}");
            exit;
        } else {
            echo "<h4 id='error_login'>Incorrect password</h4>";
        }
    } else {
        if($_POST['email']){
            echo "<h4 id='error_login'>(unavailable) please signup first</h4>";
        }
    }
}
?>

</body>
</html>
