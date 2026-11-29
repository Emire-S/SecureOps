
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SecureOps | Secure Access</title>

    <link rel="stylesheet" href="<?php echo base_url('assets/frontend/css/bootstrap.css'); ?>">

    <script>
        var BASE_URL = "<?php echo base_url(); ?>";
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background:
                radial-gradient(circle at 20% 20%, rgba(0,230,160,.09), transparent 35%),
                radial-gradient(circle at 80% 80%, rgba(0,184,230,.09), transparent 35%),
                #070d16;
            color: #eaf4f7;
            overflow-x: hidden;
        }

        /* Background grid */

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(0,230,160,.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,230,160,.035) 1px, transparent 1px);
            background-size: 45px 45px;
            pointer-events: none;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px 15px;
            position: relative;
            z-index: 1;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
        }

        /* Logo */

        .brand-area {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 76px;
            height: 76px;
            margin: 0 auto 15px;
            border: 1px solid rgba(0,230,160,.5);
            border-radius: 20px;
            background: rgba(0,230,160,.07);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 30px rgba(0,230,160,.12);
        }

        .brand-icon svg {
            width: 42px;
            height: 42px;
            fill: none;
            stroke: #00e6a0;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .brand-name {
            font-size: 31px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #ffffff;
            margin: 0;
        }

        .brand-name span {
            color: #00e6a0;
        }

        .brand-description {
            color: #71899c;
            font-size: 11px;
            letter-spacing: 3px;
            margin-top: 7px;
        }

        /* Login panel */

        .login-card {
            background: linear-gradient(145deg, #111e2c, #0b1420);
            border: 1px solid #234052;
            border-radius: 13px;
            padding: 36px;
            box-shadow:
                0 20px 60px rgba(0,0,0,.45),
                0 0 25px rgba(0,230,160,.04);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 3px;
            width: 100%;
            background: linear-gradient(90deg, transparent, #00e6a0, #00b8e6, transparent);
        }

        .login-heading {
            font-size: 21px;
            font-weight: 700;
            color: #f4f9fc;
            margin: 0 0 8px;
        }

        .login-subheading {
            font-size: 12px;
            color: #7891a3;
            margin-bottom: 30px;
        }

        /* Secure access status */

        .access-status {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            background: rgba(0,230,160,.06);
            border: 1px solid rgba(0,230,160,.17);
            border-radius: 6px;
            margin-bottom: 25px;
            color: #00e6a0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: #00e6a0;
            border-radius: 50%;
            box-shadow: 0 0 10px #00e6a0;
        }

        /* Form */

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            color: #a8bdca;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .7px;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #668b9b;
            font-size: 15px;
            pointer-events: none;
        }

        .form-control {
            height: 49px;
            padding: 10px 45px;
            background: #09131e;
            border: 1px solid #294253;
            border-radius: 6px;
            color: #eaf4f7;
            font-size: 13px;
            box-shadow: none;
            transition: .25s;
        }

        .form-control:focus {
            background: #0b1925;
            border-color: #00e6a0;
            color: #ffffff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,230,160,.09);
        }

        .form-control::placeholder {
            color: #526a7b;
        }

        /* Password toggle */

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #668b9b;
            cursor: pointer;
            font-size: 11px;
            padding: 5px;
        }

        .password-toggle:hover {
            color: #00e6a0;
        }

        /* Login button */

        #loginbutton {
            width: 100%;
            height: 49px;
            margin-top: 5px;
            background: linear-gradient(90deg, #00bd83, #00e6a0);
            color: #06140f;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            cursor: pointer;
            transition: .25s;
            box-shadow: 0 5px 20px rgba(0,230,160,.14);
        }

        #loginbutton:hover {
            background: linear-gradient(90deg, #00e6a0, #49ffc3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,230,160,.25);
        }

        #loginbutton:active {
            transform: translateY(0);
        }

        /* Footer */

        .login-footer {
            text-align: center;
            color: #526a7b;
            font-size: 10px;
            letter-spacing: 1px;
            margin-top: 25px;
        }

        .login-footer span {
            color: #00e6a0;
        }

        .security-note {
            text-align: center;
            color: #60798a;
            font-size: 10px;
            margin-top: 17px;
        }

        .security-note span {
            color: #00e6a0;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 27px 22px;
            }

            .brand-name {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="login-container">

        <!-- BRAND -->
        <div class="brand-area">

            <div class="brand-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2L20 5V11C20 16.5 16.5 20 12 22C7.5 20 4 16.5 4 11V5L12 2Z"/>
                    <path d="M9 12L11 14L15.5 9.5"/>
                </svg>
            </div>

            <h1 class="brand-name">
                Secure<span>Ops</span>
            </h1>

            <div class="brand-description">
                CYBER SECURITY MANAGEMENT
            </div>

        </div>


        <!-- LOGIN CARD -->
        <div class="login-card">

            <h2 class="login-heading">
                Secure Access Portal
            </h2>

            <p class="login-subheading">
                Authenticate to access the security control center.
            </p>


            <div class="access-status">
                <span class="status-dot"></span>
                SECURE ADMINISTRATOR ACCESS
            </div>


            <!-- EMAIL -->
            <div class="form-group">

                <label for="email">EMAIL ADDRESS</label>

                <div class="input-wrapper">

                    <span class="input-icon">&#9993;</span>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        required
                        class="form-control"
                        placeholder="Enter your email address"
                        autocomplete="username"
                    >

                </div>

            </div>


            <!-- PASSWORD -->
            <div class="form-group">

                <label for="password">PASSWORD</label>

                <div class="input-wrapper">

                    <span class="input-icon">&#128274;</span>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        class="form-control"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                    >
                        SHOW
                    </button>

                </div>

            </div>


            <!-- LOGIN BUTTON -->
            <button
                type="button"
                id="loginbutton"
            >
                SECURE LOGIN &nbsp; &#10132;
            </button>


            <div class="security-note">
                <span>&#128274;</span>
                Protected administrator authentication
            </div>

        </div>


        <!-- FOOTER -->
        <div class="login-footer">
            SECUREOPS &copy; <?php echo date('Y'); ?>
            <br>
            <span>CYBER SECURITY CONTROL CENTER</span>
        </div>

    </div>

</div>


<script src="<?php echo base_url('assets/frontend/js/jquery.js'); ?>"></script>

<script src="<?php echo base_url('assets/frontend/js/bootstrap.js'); ?>"></script>

<script>
    // Show / Hide Password
    document.getElementById('togglePassword').addEventListener('click', function () {

        var passwordInput = document.getElementById('password');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            this.innerHTML = 'HIDE';
        } else {
            passwordInput.type = 'password';
            this.innerHTML = 'SHOW';
        }

    });
</script>

<!-- Existing login system -->
<script src="<?php echo base_url('assets/frontend/js/admin-login.js'); ?>"></script>

</body>
</html>
