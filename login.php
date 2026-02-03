<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Network Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* ===== RESET ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== BACKGROUND ===== */
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ===== LOGIN CARD ===== */
.login-card {
    width: 100%;
    max-width: 380px;
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease;
}

/* ===== TITLE ===== */
.login-card h2 {
    text-align: center;
    margin-bottom: 10px;
    color: #1e3c72;
}

.login-card p {
    text-align: center;
    font-size: 14px;
    color: #777;
    margin-bottom: 25px;
}

/* ===== FORM ===== */
.form-group {
    margin-bottom: 18px;
}

.form-group label {
    font-size: 13px;
    color: #333;
    margin-bottom: 6px;
    display: block;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    transition: 0.3s;
}

.form-group input:focus {
    border-color: #1e3c72;
    box-shadow: 0 0 0 2px rgba(30,60,114,0.1);
}

/* ===== BUTTON ===== */
.btn-login {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: none;
    background: #1e3c72;
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-login:hover {
    background: #16305a;
}

/* ===== EXTRA ===== */
.extra {
    margin-top: 15px;
    text-align: center;
    font-size: 13px;
}

.extra a {
    color: #1e3c72;
    text-decoration: none;
}

.extra a:hover {
    text-decoration: underline;
}

/* ===== ANIMATION ===== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>

<body>

<div class="login-card">
    <h2>Network Login</h2>
    <p>Silakan masuk untuk mengakses dashboard</p>

    <form onsubmit="return login()">
        <div class="form-group">
            <label>Username</label>
            <input type="text" id="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" id="password" placeholder="Masukkan password" required>
        </div>

        <button class="btn-login" type="submit">Login</button>
    </form>

    <div class="extra">
        <a href="#">Lupa password?</a>
    </div>
</div>

<script>
function login() {
    const user = document.getElementById("username").value;
    const pass = document.getElementById("password").value;

    // contoh validasi sederhana
    if (user === "admin" && pass === "admin123") {
        alert("Login berhasil!");
        // window.location.href = "dashboard.html";
    } else {
        alert("Username atau password salah!");
    }
    return false;
}
</script>

</body>
</html>
