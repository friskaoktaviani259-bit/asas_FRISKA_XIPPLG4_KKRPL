
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ASAS PPLG</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* RESET */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --blue: #d0eaf1;
            --blue-dark: #70afc0;
            --navy: #203d49;
            --text: #26343a;
            --gray: #718087;
            --white: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f2f7f8;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        /* CONTAINER */
        .login-container {
            width: 850px;
            max-width: 100%;
            min-height: 490px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(32, 61, 73, 0.09);
        }

        /* BAGIAN KIRI */
        .login-left {
            background: linear-gradient(145deg, #d9eff4, #b9dce6);
            padding: 45px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .school-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 13px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
            margin-bottom: 30px;
        }

        .welcome-tag {
            color: #568b9b;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .login-left h1 {
            font-size: 43px;
            font-weight: 800;
            color: var(--navy);
            margin-top: 5px;
        }

        .login-left h1 span {
            color: #65a5b7;
        }

        .login-left p {
            font-size: 11px;
            line-height: 2;
            color: #58747d;
            max-width: 280px;
            margin-top: 12px;
        }

        .illustration {
            font-size: 105px;
            text-align: right;
            margin-top: 15px;
            opacity: .9;
        }

        .login-left small {
            font-size: 9px;
            letter-spacing: 1.5px;
            color: #63838c;
            font-weight: 600;
            margin-top: 15px;
        }

        /* BAGIAN KANAN */
        .login-right {
            padding: 50px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .tag {
            display: inline-block;
            background: #e7f3f6;
            color: #559aad;
            font-size: 9px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            letter-spacing: .5px;
        }

        .login-header h2 {
            font-size: 25px;
            color: var(--navy);
            margin-top: 15px;
        }

        .login-header p {
            font-size: 10px;
            color: var(--gray);
            margin-top: 5px;
            margin-bottom: 28px;
        }

        /* ALERT ERROR */
        .alert {
            background: #fff0f0;
            color: #c44d4d;
            border: 1px solid #f4d2d2;
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 10px;
            margin-bottom: 15px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 10px;
            color: var(--navy);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e0e8eb;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 10px;
            color: var(--text);
            background: #fbfdfe;
            transition: .3s;
        }

        .form-group input:focus {
            border-color: #70afc0;
            box-shadow: 0 0 0 3px rgba(112, 175, 192, .13);
        }

        .form-group input::placeholder {
            color: #aab7bb;
        }

        /* BUTTON */
        .login-button {
            width: 100%;
            border: none;
            background: var(--navy);
            color: white;
            padding: 13px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            transition: .3s;
        }

        .login-button:hover {
            background: #609daf;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(80, 140, 160, .2);
        }

        /* FOOTER */
        .login-footer {
            text-align: center;
            color: #a0adb1;
            font-size: 8px;
            margin-top: 35px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            body {
                padding: 15px;
            }

            .login-container {
                grid-template-columns: 1fr;
                max-width: 400px;
            }

            .login-left {
                padding: 25px;
                min-height: 220px;
            }

            .school-icon {
                margin-bottom: 15px;
            }

            .login-left h1 {
                font-size: 32px;
            }

            .login-left p {
                max-width: 250px;
                font-size: 9px;
            }

            .illustration {
                position: absolute;
                right: 20px;
                bottom: 25px;
                font-size: 65px;
            }

            .login-left small {
                margin-top: 10px;
            }

            .login-right {
                padding: 30px 25px;
            }

            .login-header h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- BAGIAN KIRI -->
        <div class="login-left">

            <div class="school-icon">🏫</div>

            <span class="welcome-tag">WELCOME TO</span>

            <h1>TENTANG PPLG </h1>

            <p>
                Sistem informasi profil guru dan jurusan
                Pengembangan Perangkat Lunak dan Gim
                SMKN 4 Tasikmalaya.
            </p>

            <div class="illustration">💻</div>

            <small>SMKN 4 TASIKMALAYA</small>

        </div>

        <!-- BAGIAN KANAN -->
        <div class="login-right">

            <div class="login-header">

                <span class="tag">MEMBER LOGIN</span>

                <h2>Selamat Datang!</h2>

                <p>Silakan masuk menggunakan akun kamu.</p>

            </div>

            <!-- PESAN ERROR -->
            <?php if($errors->any()): ?>
                <div class="alert">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <!-- FORM LOGIN -->
            <form method="POST" action="<?php echo e(route('proses_login')); ?>">

                <?php echo csrf_field(); ?>

                <div class="form-group">

                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Masukkan email kamu"
                        value="<?php echo e(old('email')); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukkan password kamu"
                        required
                    >

                </div>

                <button type="submit" class="login-button">
                    Masuk Sekarang →
                </button>

            </form>

            <div class="login-footer">
                © 2026 ASAS PPLG · SMKN 4 Tasikmalaya
            </div>

        </div>

    </div>

</body>
</html><?php /**PATH C:\laragon\www\ujianfriska\resources\views/auth/login.blade.php ENDPATH**/ ?>