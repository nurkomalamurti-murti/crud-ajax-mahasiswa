<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');
body{font-family:'Poppins',sans-serif; background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); display:flex; justify-content:center; align-items:center; min-height:100vh; margin:0}
.card{background:white; padding:40px; border-radius:20px; box-shadow:0 20px 40px rgba(0,0,0,0.1); width:330px}
input{width:100%; padding:12px; margin:8px 0 15px 0; border-radius:10px; border:1px solid #ddd; box-sizing:border-box}
button{width:100%; padding:12px; background:#ff2d20; color:white; border:none; border-radius:10px; font-weight:600; cursor:pointer; margin-top:10px}
a{color:#ff2d20; text-decoration:none; font-weight:600}
    </style>
</head>
<body>
   <div class="card">
<h2 style="text-align:center">Welcome Back</h2>
<p style="text-align:center; font-size:14px; color:#666">Login akun kamu</p>
<label>Username</label><input type="text" placeholder="nurkomala">
<label>Password</label><input type="password" placeholder="••••••••">
<button>Login Sekarang</button>
<p style="text-align:center; font-size:14px; margin-top:20px">Belum punya akun? <a href="/register">Buat Akun</a></p>
<p style="text-align:center; font-size:13px"><a href="/" style="color:#666">← Kembali ke Biodata</a></p>
</div>
    
</body>
</html>