<?php 
session_start();
if(isset($_SESSION['user_id'])) { header("Location: dashboard.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ABC System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body { 
            margin: 0; 
            display: flex; 
            height: 100vh; 
            background: #0f172a;
            overflow: hidden;
        }

        /* Side Branding with Deep Crimson Gradient */
        .side-branding {
            flex: 1.2;
            background: linear-gradient(135deg, #dc143c 0%, #7f0000 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 60px;
            position: relative;
            box-shadow: 10px 0 50px rgba(0,0,0,0.3);
            z-index: 2;
        }

        /* Subtle Background Pattern */
        .side-branding::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
            opacity: 0.1;
            pointer-events: none;
        }

        .logo-wrapper {
            background: white;
            padding: 20px;
            border-radius: 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            margin-bottom: 30px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .side-branding h1 { font-size: 52px; font-weight: 800; margin: 0; letter-spacing: -2px; text-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .side-branding p { font-size: 18px; opacity: 0.9; max-width: 400px; line-height: 1.6; margin-top: 15px; font-weight: 300; }

        /* Right Side: Modern Minimalist Form */
        .side-login {
            flex: 1;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
            z-index: 1;
        }

        .login-box { width: 100%; max-width: 400px; }

        .welcome-text h2 { font-size: 36px; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -1.5px; }
        .welcome-text p { color: #64748b; margin: 10px 0 40px 0; font-weight: 500; font-size: 15px; }

        .input-group { margin-bottom: 25px; }
        .input-group label { 
            display: block; 
            font-size: 13px; 
            font-weight: 800; 
            color: #dc143c; /* Crimson Label */
            margin-bottom: 10px; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: 0.3s;
            font-size: 18px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 18px 20px 18px 55px;
            border-radius: 20px;
            border: 2px solid #f1f5f9;
            background: #f8fafc;
            font-size: 16px;
            font-weight: 500;
            outline: none;
            transition: all 0.3s ease;
            color: #1e293b;
        }

        /* Crimson Glow Focus */
        .input-wrapper input:focus {
            border-color: #dc143c;
            background: #fff;
            box-shadow: 0 10px 25px rgba(220, 20, 60, 0.1);
        }

        .input-wrapper input:focus + i { color: #dc143c; }

        .toggle-pass {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            font-size: 18px;
        }

        .toggle-pass:hover { color: #dc143c; }

        /* Crimson Gradient Button */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #dc143c 0%, #9b111e 100%);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.4s;
            box-shadow: 0 10px 30px rgba(220, 20, 60, 0.3);
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(220, 20, 60, 0.4);
            filter: brightness(1.1);
        }

        .error-msg {
            background: #fff1f2;
            color: #dc143c;
            padding: 18px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #fecaca;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        @media (max-width: 1000px) {
            .side-branding { display: none; }
        }
    </style>
</head>
<body>

    <div class="side-branding">
        <div class="logo-wrapper">
            <img src="logo.png" style="width: 80px; height: 80px; object-fit: contain;">
        </div>
        <h1>Animal Bite Center</h1>
        <p>Your trusted partner in Animal Bite Vaccination and Healthcare management. Efficient, Secure, Reliable.</p>
        
        <div style="position: absolute; bottom: 40px; opacity: 0.7; font-size: 11px; font-weight: 800; letter-spacing: 2px;">
            STO. TOMAS, BATANGAS BRANCH
        </div>
    </div>

    <div class="side-login">
        <div class="login-box">
            <div class="welcome-text">
                <h2>Login</h2>
                <p>Welcome back! Please sign in to your account.</p>
            </div>

            <?php if(isset($_GET['error'])): ?>
                <div class="error-msg">
                    <i class="fa-solid fa-circle-xmark fa-lg"></i> Access Denied. Check your credentials.
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user-shield"></i>
                        <input type="text" name="username" placeholder="Username" required autocomplete="off">
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-key"></i>
                        <input type="password" id="passInput" name="password" placeholder="••••••••" required>
                        <i class="fa-solid fa-eye toggle-pass" onclick="togglePassword()"></i>
                    </div>
                </div>

                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div style="text-align: center; margin-top: 40px; color: #cbd5e1; font-size: 12px; font-weight: 600;">
                SYSTEM VERSION 2.0.1
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passInput = document.getElementById('passInput');
            const icon = document.querySelector('.toggle-pass');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passInput.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>