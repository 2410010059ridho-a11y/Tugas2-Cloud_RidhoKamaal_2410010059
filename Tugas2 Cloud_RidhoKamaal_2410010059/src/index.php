<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloud Computing - Tugas 2</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background: linear-gradient(135deg,#667eea,#764ba2);
            padding:20px;
        }

        .container{
            width:100%;
            max-width:750px;
            background:rgba(255,255,255,0.15);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:20px;
            padding:35px;
            color:white;
            box-shadow:0 8px 32px rgba(0,0,0,0.2);
        }

        .header{
            text-align:center;
            margin-bottom:30px;
        }

        .header h1{
            font-size:2.2rem;
            margin-bottom:10px;
        }

        .header p{
            opacity:0.9;
        }

        .profile{
            background:rgba(255,255,255,0.15);
            padding:20px;
            border-radius:15px;
            margin-bottom:25px;
        }

        .profile p{
            margin:8px 0;
            font-size:1rem;
        }

        .info-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:15px;
        }

        .card{
            background:rgba(255,255,255,0.15);
            padding:20px;
            border-radius:15px;
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-5px);
            background:rgba(255,255,255,0.25);
        }

        .card h3{
            font-size:1rem;
            margin-bottom:10px;
        }

        .card p{
            font-size:1.1rem;
            font-weight:bold;
        }

        .status{
            margin-top:25px;
            text-align:center;
            background:#28a745;
            padding:15px;
            border-radius:12px;
            font-weight:bold;
            font-size:1.1rem;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            font-size:0.9rem;
            opacity:0.8;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>☁️ Cloud Computing</h1>
        <p>Tugas 2 - Docker & Containerization</p>
    </div>

    <div class="profile">
        <p><strong>👤 Nama :</strong> Ridho Kamaal</p>
        <p><strong>🎓 NPM :</strong> 2410010059</p>
        <p><strong>📚 Mata Kuliah :</strong> Cloud Computing</p>
    </div>

    <div class="info-grid">

        <div class="card">
            <h3>🐘 PHP Version</h3>
            <p><?php echo phpversion(); ?></p>
        </div>

        <div class="card">
            <h3>🖥️ Web Server</h3>
            <p><?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
        </div>

        <div class="card">
            <h3>🕒 Waktu Server</h3>
            <p><?php echo date('d-m-Y H:i:s'); ?></p>
        </div>

        <div class="card">
            <h3>🌐 Host</h3>
            <p><?php echo gethostname(); ?></p>
        </div>

    </div>

    <div class="status">
        ✅ Docker Container Berjalan Dengan Sukses!
    </div>

    <div class="footer">
        © <?php echo date('Y'); ?> - Tugas Cloud Computing
    </div>

</div>

</body>
</html>