<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <style>
     @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
body{font-family:'Poppins',sans-serif; background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0}
.card{background:white; padding:35px; border-radius:20px; box-shadow:0 20px 40px rgba(0,0,0,0.1); width:350px}
input{width:100%; padding:11px; margin:6px 0 12px 0; border-radius:10px; border:1px solid #ddd; box-sizing:border-box}
button{width:100%; padding:12px; background:#333; color:white; border:none; border-radius:10px; font-weight:600; cursor:pointer}
a{color:#ff2d20; text-decoration:none; font-weight:600}
    </style>
</head>
<body>
    <div class="card">
        <h2 style="text-align: center;">Buat Akun</h2>
        
        <label>Nama Lengkap</label>
        <input type="text" value="Nur Komala Murti">

        <label>NIM</label><input type="text" value="251011701132">

        <label>Username</label>
        <input type="text" placeholder="username">

        <label>Password</label>
        <input type="password" placeholder="Buat password">

        <label>Konfirmasi Password</label>
        <input type="password" placeholder="Ulangi password">
        <button>Daftar</button>
        
        <p style="text-align: center; margin: top 15px; font: size 14px;">
            Sudah punya akun?
            <a href="/login">Login di sini</a>
        </p>
    </div>
    
</body>
</html>