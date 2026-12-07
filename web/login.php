
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem KP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-logo">KP</div>

        <h1>Selamat Datang</h1>
        <p class="login-subtitle">
            Sistem Informasi Kerja Profesi
        </p>

        <form action="dashboard.php" method="POST">

            <div class="form-group">
                <label for="username">Username atau Email</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Masukkan username atau email"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Masuk
            </button>

        </form>

        <p class="login-footer">
            Sistem Kerja Profesi © 2026
        </p>

    </div>

</div>

</body>
</html>
