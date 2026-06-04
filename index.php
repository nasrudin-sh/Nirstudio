<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <title>NIR STUDIO</title>
</head>

<body>

    <div class="container" id="container">
        <div class="form-container sign-up">
            <form action="register.php" method="POST">
                <h1>BUAT AKUN</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span>isi seperti biasa bro</span>
                <input type="text" name="nama" placeholder="Nama lu bro" required>
                <input type="email" name="email" placeholder="Email lu bro" required>
                <input type="password" name="password" placeholder="Password nya bro" required>

                <button type="submit">BUAT AKUN BRO</button>
            </form>

        </div>
        <div class="form-container sign-in">
            <form action="login.php" method="POST">
                <h1>LOGIN</h1>
                <div class="social-icons">
                    <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                    <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
                <span>isi seperti biasa bro</span>
                <input type="email" name="email" placeholder="Email lu bro" required>
                <input type="password" name="password" placeholder="Password lu bro" required>
                <a href="#">Lupa Password? klik ini bro</a>
                <button type="submit">LOGIN BRO</button>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>NIR STUDIO</h1>
                    <p>Masukkan detail pribadi lu bro untuk menggunakan semua fitur situs</p>
                    <button class="hidden" id="login">Login bro</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hallo bro!</h1>
                    <p>Buat Akun dengan detail pribadi lu bro untuk menggunakan semua fitur situs</p>
                    <button class="hidden" id="register">BUAT AKUN BRO</button>
                </div>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>

</html>