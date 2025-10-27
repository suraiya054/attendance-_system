<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Management System</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        html, body { height:100%; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display:flex; flex-direction:column; }

        /* Header */
        header {
            background: #2F4F4F; /* dark slate gray */
            color:white;
            text-align:center;
            padding:25px 20px;
            font-size:28px;
            font-weight:bold;
            letter-spacing:1px;
            box-shadow:0 2px 10px rgba(0,0,0,0.2);
        }

        /* Main with background image + overlay */
        main {
            flex:1;
            position: relative;
            display:flex;
            justify-content:center;
            align-items:center;
            background: url('background.jpg') no-repeat center center/cover;
        }

        /* Dark overlay for professional contrast */
        main::before {
            content:'';
            position:absolute;
            top:0; left:0; right:0; bottom:0;
            background: rgba(0,0,0,0.4);
            z-index:1;
        }

        /* Glass box */
        .box {
            position: relative;
            z-index:2;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            padding: 40px 60px;
            border-radius: 20px;
            text-align:center;
            box-shadow: 0 12px 40px rgba(0,0,0,0.5);
            display:flex;
            gap:25px;
            flex-wrap: wrap;
            justify-content:center;
            animation: fadeIn 1s ease-in-out;
        }

        /* Buttons */
        .box button {
            padding: 14px 35px;
            font-size:16px;
            font-weight:600;
            border:none;
            border-radius:12px;
            background:#4CAF50;
            color:white;
            cursor:pointer;
            transition:0.4s;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        .box button:hover {
            background:#388E3C;
            transform:translateY(-2px);
            box-shadow:0 6px 25px rgba(0,0,0,0.4);
        }

        /* Footer */
        footer {
            background:#2E8B57;
            color:white;
            text-align:center;
            padding:12px 20px;
            font-size:14px;
            letter-spacing:0.5px;
            box-shadow:0 -2px 10px rgba(0,0,0,0.2);
        }

        /* Responsive */
        @media (max-width:700px) {
            .box { flex-direction:column; padding:30px 20px; }
            .box button { width:100%; }
        }

        /* Fade-in animation */
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(-20px);}
            to { opacity:1; transform:translateY(0);}
        }
    </style>
</head>
<body>
    <header>Attendance Management System</header>
    <main>
        <div class="box">
        <button onclick="window.location.href='admin_login.php'">Admin</button>
            <button onclick="window.location.href='student_login.php'">Student</button>
            <button onclick="window.location.href='teacher_login.php'">Teacher</button>
        </div>
    </main>
    <footer>Designed by Suraiya Jahan Id:22103080 Sec:A</footer>
</body>
</html>
