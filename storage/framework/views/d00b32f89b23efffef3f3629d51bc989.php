

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Website Profil PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7ff, #e4efff);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            overflow: hidden;
            position: relative;
        }

        /* ORNAMEN BACKGROUND */

        .circle {
            position: absolute;
            border-radius: 50%;
            background: #d6e5ff;
            z-index: 0;
        }

        .circle-one {
            width: 90px;
            height: 90px;
            top: 8%;
            left: 8%;
        }

        .circle-two {
            width: 35px;
            height: 35px;
            top: 15%;
            right: 15%;
        }

        .circle-three {
            width: 65px;
            height: 65px;
            bottom: 8%;
            left: 15%;
        }

        .decoration {
            position: absolute;
            bottom: -180px;
            right: -150px;
            width: 430px;
            height: 430px;
            border-radius: 50%;
            border: 5px solid #315d91;
            background: #d9e8ff;
            z-index: 0;
        }

        .tech-icon {
            position: absolute;
            top: 8%;
            right: 12%;
            font-size: 75px;
            color: #b5cbea;
            opacity: .8;
        }

        /* LOGIN CARD */

        .login-card {
            width: 100%;
            max-width: 530px;
            background: rgba(255,255,255,.96);
            padding: 55px 55px 45px;
            border-radius: 35px;
            box-shadow: 0 15px 45px rgba(44,76,125,.12);
            position: relative;
            z-index: 2;
        }

        .welcome {
            text-align: center;
            margin-bottom: 40px;
        }

        .welcome h1 {
            color: #172f60;
            font-size: 36px;
            font-weight: 750;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #64738d;
            font-size: 17px;
        }

        /* INPUT */

        .form-group {
            margin-bottom: 30px;
        }

        .form-group label {
            display: block;
            color: #172f60;
            font-weight: 650;
            font-size: 16px;
            margin-bottom: 12px;
        }

        .input-box {
            position: relative;
        }

        .input-box input {
            width: 100%;
            height: 65px;
            border: 1.5px solid #d5deeb;
            border-radius: 17px;
            padding: 0 20px;
            font-size: 16px;
            outline: none;
            color: #263d62;
            background: #fff;
            transition: .3s;
        }

        .input-box input:focus {
            border-color: #416da8;
            box-shadow: 0 0 0 4px #eaf2ff;
        }

        .input-box input::placeholder {
            color: #98a4b6;
        }

        .password-input {
            padding-right: 100px !important;
        }

        .show-password {
            position: absolute;
            right: 17px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #526783;
            font-size: 12px;
            cursor: pointer;
        }

        /* BUTTON */

        .login-button {
            width: 100%;
            height: 65px;
            border: none;
            border-radius: 17px;
            background: #294f85;
            color: white;
            font-size: 18px;
            font-weight: 650;
            cursor: pointer;
            transition: .3s;
            margin-top: 5px;
        }

        .login-button:hover {
            background: #193b70;
            transform: translateY(-2px);
        }

        /* PEMISAH */

        .separator {
            display: flex;
            align-items: center;
            gap: 18px;
            margin: 35px 0 25px;
            color: #64738d;
        }

        .separator::before,
        .separator::after {
            content: "";
            flex: 1;
            height: 1.5px;
            background: #d9deea;
        }

        /* FOOTER */

        .footer {
            text-align: center;
            color: #66758d;
            font-size: 14px;
            line-height: 1.8;
        }

        .footer span {
            color: #315d91;
            font-weight: 600;
        }

        /* ERROR */

        .error-message {
            background: #fff0f0;
            color: #bd4141;
            padding: 13px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {

            body {
                padding: 18px;
            }

            .login-card {
                padding: 40px 25px 35px;
                border-radius: 28px;
            }

            .welcome h1 {
                font-size: 30px;
            }

            .welcome p {
                font-size: 15px;
            }

            .form-group label {
                font-size: 14px;
            }

            .input-box input {
                height: 58px;
                font-size: 14px;
            }

            .login-button {
                height: 58px;
                font-size: 16px;
            }

            .tech-icon {
                font-size: 55px;
            }

            .decoration {
                width: 280px;
                height: 280px;
            }
        }
    </style>
</head>

<body>

    <!-- ORNAMEN -->
    <div class="circle circle-one"></div>
    <div class="circle circle-two"></div>
    <div class="circle circle-three"></div>

    <div class="decoration"></div>

    <div class="tech-icon">⌨</div>


    <!-- LOGIN CARD -->
    <div class="login-card">

        <div class="welcome">

            <h1>Selamat Datang!</h1>

            <p>
                Silakan masuk ke akun kamu
            </p>

        </div>


        <!-- PESAN ERROR -->
        <?php if($errors->any()): ?>
            <div class="error-message">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>


        <!-- FORM LOGIN -->
        <form method="POST"
              action="<?php echo e(route('proses_login')); ?>">

            <?php echo csrf_field(); ?>

            <div class="form-group">

                <label>✉ &nbsp; Email Address</label>

                <div class="input-box">

                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email kamu"
                        value="<?php echo e(old('email')); ?>"
                        required>

                </div>

            </div>


            <div class="form-group">

                <label>🔒 &nbsp; Password</label>

                <div class="input-box">

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="password-input"
                        placeholder="Masukkan password kamu"
                        required>

                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword()">

                        Lihat

                    </button>

                </div>

            </div>


            <button type="submit" class="login-button">
                ↪ &nbsp; Masuk
            </button>

        </form>


        <!-- FOOTER -->
        <div class="separator">
            atau
        </div>

        <div class="footer">

            Website Profil Jurusan PPLG © 2026

            <br>

            SMKN 4 Tasikmalaya ♡

        </div>

    </div>


    <script>

        function togglePassword() {

            const password =
                document.getElementById("password");

            const button =
                document.querySelector(".show-password");

            if (password.type === "password") {

                password.type = "text";
                button.textContent = "Sembunyikan";

            } else {

                password.type = "password";
                button.textContent = "Lihat";

            }

        }

    </script>

</body>
</html>
<?php /**PATH C:\laragon\www\ujianfris\resources\views/auth/login.blade.php ENDPATH**/ ?>