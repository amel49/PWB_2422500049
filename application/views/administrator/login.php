<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= isset($title) ? html_escape($title) : 'Delphi Pet Shop | Login' ?></title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= base_url('assets/plugins/fontawesome-free/css/all.min.css') ?>">

    <style>
        :root {
            --pastel-blue: #C1DBE8;
            --old-burgundy: #43302E;
            --buttermilk: #FFF1B5;
            --cream: #FFFDF8;
            --text: #43302E;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 18px;
            background:
                linear-gradient(
                    135deg,
                    rgba(193, 219, 232, 0.30),
                    rgba(67, 48, 46, 0.28)
                ),
                url('<?= base_url("assets/images/pastel-login.jpg") ?>');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
        }

        /* Lapisan lembut agar form mudah dibaca */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(255, 253, 248, 0.20);
            backdrop-filter: blur(2px);
            z-index: -1;
        }

        .login-container {
    width: 100%;
    max-width: 440px;
    min-height: auto;
    display: block;
    background: rgba(255, 253, 248, 0.96);
    border: 1px solid rgba(255, 255, 255, 0.8);
    border-radius: 28px;
    overflow: hidden;
    box-shadow: 0 25px 70px rgba(43, 34, 32, 0.24);
    animation: fadeIn 0.8s ease;
}

        /* Bagian kiri */
        .welcome-section {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px 36px;
            color: var(--old-burgundy);
            background:
                linear-gradient(
                    160deg,
                    rgba(193, 219, 232, 0.96),
                    rgba(255, 241, 181, 0.90)
                );
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: var(--old-burgundy);
            color: var(--buttermilk);
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 21px;
            box-shadow: 0 8px 20px rgba(67, 48, 46, 0.15);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            font-weight: 700;
        }

        .brand-subtitle {
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
            opacity: 0.75;
        }

        .welcome-content {
            margin: 40px 0;
        }

        .small-label {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 30px;
            background: rgba(255, 253, 248, 0.65);
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .welcome-content h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.2;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .welcome-content h1 span {
            color: #765451;
            font-style: italic;
        }

        .welcome-content p {
            font-size: 14px;
            line-height: 1.9;
            max-width: 330px;
            color: #5B4845;
        }

        .palette {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .palette-item {
            display: flex;
            flex-direction: column;
            gap: 7px;
            font-size: 10px;
            color: #5B4845;
        }

        .color-circle {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 4px 10px rgba(67, 48, 46, 0.08);
        }

        .circle-blue {
            background: #C1DBE8;
        }

        .circle-burgundy {
            background: #43302E;
        }

        .circle-butter {
            background: #FFF1B5;
        }

        .welcome-footer {
            font-size: 11px;
            letter-spacing: 1px;
            opacity: 0.75;
        }

        /* Bagian kanan */
        .form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 38px;
            background: rgba(255, 253, 248, 0.94);
        }

        .form-wrapper {
            width: 100%;
            max-width: 350px;
        }

        .form-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            background: var(--pastel-blue);
            color: var(--old-burgundy);
            font-size: 23px;
            margin-bottom: 22px;
        }

        .form-wrapper h2 {
            font-family: 'Playfair Display', serif;
            color: var(--old-burgundy);
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .form-description {
            color: #8B7B76;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .alert {
            padding: 12px 14px;
            margin-bottom: 18px;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.6;
        }

        .alert-danger {
            color: #842029;
            background: #F8D7DA;
            border: 1px solid #F5C2C7;
        }

        .alert-success {
            color: #0F5132;
            background: #D1E7DD;
            border: 1px solid #BADBCC;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--old-burgundy);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper > i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #91B9CC;
            font-size: 15px;
        }

        .form-control {
            width: 100%;
            height: 51px;
            padding: 0 45px;
            border: 1px solid #E8E1DA;
            border-radius: 13px;
            background: #FFFFFF;
            color: var(--old-burgundy);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: all 0.25s ease;
        }

        .form-control::placeholder {
            color: #B7AAA5;
        }

        .form-control:focus {
            border-color: #91B9CC;
            box-shadow: 0 0 0 4px rgba(193, 219, 232, 0.35);
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #A89A95;
            cursor: pointer;
            font-size: 14px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 2px 0 25px;
            font-size: 11px;
            color: #857570;
        }

        .remember-option {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .remember-option input {
            accent-color: #91B9CC;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 13px;
            background: var(--old-burgundy);
            color: #FFFFFF;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 18px rgba(67, 48, 46, 0.15);
        }

        .login-button:hover {
            background: #624541;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(67, 48, 46, 0.20);
        }

        .login-button i {
            margin-left: 8px;
        }

        .form-bottom {
            text-align: center;
            color: #A2948E;
            font-size: 11px;
            line-height: 1.8;
            margin-top: 26px;
        }

        .form-bottom span {
            color: #80615B;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tampilan HP */
        @media (max-width: 700px) {
            body {
                padding: 18px 12px;
                background-attachment: scroll;
            }

            .login-container {
                max-width: 420px;
                grid-template-columns: 1fr;
                border-radius: 23px;
            }

            .welcome-section {
                padding: 27px 25px;
            }

            .welcome-content {
                margin: 28px 0 18px;
            }

            .welcome-content h1 {
                font-size: 32px;
            }

            .welcome-content p {
                font-size: 12px;
            }

            .palette {
                margin-top: 18px;
            }

            .color-circle {
                width: 34px;
                height: 34px;
            }

            .welcome-footer {
                margin-top: 20px;
            }

            .form-section {
                padding: 32px 25px;
            }

            .form-wrapper h2 {
                font-size: 29px;
            }
        }

/* Pemisah login sosial */
.social-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 24px 0 18px;
    color: #A2948E;
    font-size: 11px;
}

.social-divider::before,
.social-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #E8E1DA;
}

/* Susunan tombol */
.social-login {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.social-button {
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    border: 1px solid #E8E1DA;
    border-radius: 12px;
    background: #FFFFFF;
    color: #43302E;
    text-decoration: none;
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.25s ease;
}

.social-button:hover {
    background: #F2F8FB;
    border-color: #C1DBE8;
    transform: translateY(-2px);
}

.google-icon {
    color: #4285F4;
    font-size: 17px;
}

.instagram-icon {
    color: #f875bf;
    font-size: 18px;
}

    </style>
</head>

<body>

    <div class="login-container">

        
        <!-- PANEL KANAN: FORM LOGIN -->
        <section class="form-section">

            <div class="form-wrapper">

                <div class="form-icon">
                    <i class="fas fa-user-circle"></i>
                </div>

                <h2>Hello Again!</h2>

                <p class="form-description">
                    Silakan masuk menggunakan akun administrator
                    untuk melanjutkan.
                </p>

                <!-- Pesan dari controller -->
                <?php if ($this->session->flashdata('message')): ?>
                    <?= $this->session->flashdata('message') ?>
                <?php endif; ?>

                <!-- Pesan validasi -->
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>

                <?= form_open('admin/login') ?>

                    <div class="form-group">
                        <label for="inputUsername">USERNAME</label>

                        <div class="input-wrapper">
                            <i class="fas fa-user"></i>

                            <input
                                type="text"
                                id="inputUsername"
                                name="inputUsername"
                                class="form-control"
                                placeholder="Masukkan username"
                                value="<?= set_value('inputUsername') ?>"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="inputPassword">PASSWORD</label>

                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>

                            <input
                                type="password"
                                id="inputPassword"
                                name="inputPassword"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                            <i
                                class="fas fa-eye toggle-password"
                                id="togglePassword"
                                onclick="togglePasswordVisibility()"
                                title="Tampilkan password"
                            ></i>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-option">
                            <input type="checkbox" id="remember">
                            Ingat saya
                        </label>
                    </div>

 <button type="submit" class="login-button">
    Sign In
    <i class="fas fa-arrow-right"></i>
</button>

<!-- PEMISAH LOGIN -->
<div class="social-divider">
    <span>ATAU LOGIN DENGAN</span>
</div>

<!-- TOMBOL GOOGLE DAN INSTAGRAM -->
<div class="social-login">

    <button
        type="button"
        class="social-button"
        onclick="alert('2422500049@mahasiswa.atmaluhur.ac.id')">

        <span class="google-icon">G</span>
        Google

    </button>

    <button
        type="button"
        class="social-button"
        onclick="alert('@_amelia.p.siregar')">

        <span class="instagram-icon">@</span>
        Instagram

    </button>

</div>

<?= form_close() ?>

                <div class="form-bottom">
                    Your little world of happiness.<br>
                    <span>© <?= date('Y') ?> Ameliaa Shop</span>
                </div>

            </div>

        </section>

    </div>

    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById('inputPassword');
            var toggleIcon = document.getElementById('togglePassword');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>

</body>
</html>