<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Registration</title>
<style>
* {margin:0; padding:0; box-sizing:border-box;}
html, body {height:100%; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
body {display:flex; justify-content:center; align-items:center; background: url('background.jpg') no-repeat center center/cover; position: relative;}
body::before {content:''; position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.4); z-index:1;}

.form-box { position: relative; z-index:2; background: rgba(255,255,255,0.18); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); padding: 40px 50px; border-radius: 20px; box-shadow:0 12px 40px rgba(0,0,0,0.5); width:400px; animation:fadeIn 1s ease-in-out; }

h2 { text-align:center; color:#fff; margin-bottom:30px; }

.input-group { display:flex; align-items:center; margin-bottom:20px; background:rgba(255,255,255,0.1); border-radius:10px; padding:5px 10px; border: 1px solid rgba(255,255,255,0.5);}
.input-group img { width:20px; margin-right:10px; }
.input-group input { width:100%; border:none; outline:none; padding:10px; background:none; color:white; font-size:15px; }
.input-group input::placeholder { color: rgba(255,255,255,0.8); }

button { width:100%; padding:12px; background:#4CAF50; color:white; border:none; border-radius:12px; font-size:16px; font-weight:600; cursor:pointer; transition:0.4s; margin-top:10px; }
button:hover { background:#388E3C; transform:translateY(-2px); }

.link { text-align:center; margin-top:15px; color:white; font-size:14px; }
.link a { color:#FFD700; text-decoration:none; }
.link a:hover { text-decoration:underline; }

@keyframes fadeIn { from{opacity:0; transform:translateY(-20px);} to{opacity:1; transform:translateY(0);} }
</style>
</head>
<body>
<div class="form-box">
    <h2>Teacher Registration</h2>
    <form action="teacher_register_process.php" method="POST">
        <div class="input-group">
            <img src="teacher_icon.png" alt="Teacher Icon">
            <input type="text" name="name" placeholder="Full Name" required>
        </div>
        <div class="input-group">
            <img src="id_icon.png" alt="ID Icon">
            <input type="text" name="teacher_id" placeholder="Teacher ID" required>
        </div>
        <div class="input-group">
            <img src="email_icon.png" alt="Email Icon">
            <input type="email" name="email" placeholder="Email" required>
        </div>
        <div class="input-group">
            <img src="phone_icon.png" alt="Phone Icon">
            <input type="text" name="phone" placeholder="Phone Number" required>
        </div>
        <div class="input-group">
            <img src="password_icon.png" alt="Password Icon">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit">Register</button>
    </form>
    <div class="link">
        Already registered? <a href="teacher_login.php">Login here</a>
    </div>
</div>
</body>
</html>
