<?php
session_start();

if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Teacher Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
        :root {
            --bg-blue: #0c5679;
            --card-blue: #094360;
            --btn-blue: #165d7e;
            --input-bg: #eef3ff;
            --text-white: #ffffff;
            --accent-green: #489379;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Khmer OS Battambang', 'Segoe UI', sans-serif;
        }

        body {
            background-color: var(--bg-blue);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Dynamic background curves matching the green waves in image_dcb3e4.jpg */
        body::before {
            content: "";
            position: absolute;
            bottom: 0;
            right: 0;
            width: 55vw;
            height: 60vh;
            background: var(--accent-green);
            border-top-left-radius: 60% 80%;
            z-index: 1;
        }

        body::after {
            content: "";
            position: absolute;
            bottom: -10vh;
            right: -5vw;
            width: 40vw;
            height: 80vh;
            background: #5ba389;
            border-top-left-radius: 50% 40%;
            z-index: 1;
            opacity: 0.5;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 50px;
            z-index: 2;
        }

        /* Left Side: Login Card */
        .login-section {
            width: 400px;
        }

        .login-card {
            background-color: var(--card-blue);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px 35px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .logo-container {
            width: 85px;
            height: 85px;
            margin: 0 auto 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-white);
            font-size: 12px;
            font-weight: bold;
        }

        .login-card h2 {
            color: var(--text-white);
            font-size: 24px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .login-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            margin-bottom: 30px;
        }

        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
        }

        .input-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: none;
            border-radius: 10px;
            background-color: var(--input-bg);
            color: #333;
            font-size: 15px;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-group input:focus {
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.2);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--btn-blue);
            color: var(--text-white);
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: #1c729b;
        }

        /* Right Side: Illustration Placeholder */
        .illustration-section {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            height: 500px;
        }

        /* Decorative ceiling lamp element mirroring the top middle image detail */
        .ceiling-lamp {
            position: absolute;
            top: -120px;
            left: 10%;
            width: 60px;
            height: 120px;
            background: linear-gradient(to bottom, #ccc 70%, var(--accent-green) 70%);
            border-bottom-left-radius: 50%;
            border-bottom-right-radius: 50%;
        }

        .character-img {
            max-height: 450px;
            object-fit: contain;
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        /* Responsive UI scaling */
        @media (max-width: 900px) {
            .illustration-section { display: none; }
            body::before, body::after { display: none; }
            .container { justify-content: center; }
        }
    </style>

</head>

<body>

<div class="container">
    <!-- Left login box -->
    <div class="login-section">
        <form action="Check_login.php" method="POST" class="login-card">
            <div class="logo-container">
                <span>SONITA</span>
            </div>
            
            <h2>ស្វាគមន៍មកកាន់</h2>
            <p>ការគ្រប់គ្រងវត្តមានគ្រូ</p>

            <!-- Username Field -->
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Enter Name" required>
            </div>

            <!-- Password Field -->
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Password" required>
                <button type="button" class="eye" onclick="togglePassword()">
                    <i id="eyeIcon" class="fas fa-eye"></i>
                </button>
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="d-flex justify-content-between mb-3 text-start small">
                <div>
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" style="color: rgba(255, 255, 255, 0.9);">Remember Me</label>
                </div>
                <a href="#" style="color:white;text-decoration:none;">Forgot Password?</a>
            </div>

            <!-- Submit Button -->
            <button type="submit" name="login" class="btn-submit">
                <i class="fas fa-sign-in-alt me-1"></i> ចូល
            </button>
        </form>
    </div>

    <!-- Right graphics panel -->
    <div class="graphics-section">
        
    </div>
</div>



<?php
if(isset($_GET['error'])){
    echo "<div class='alert alert-danger mt-3'>Invalid Username or Password</div>";
}
?>

</div>

</body>
</html>