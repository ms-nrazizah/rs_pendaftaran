<!DOCTYPE html>
<html>
<head>
    <title>🏥 Princess Care Hospital</title>

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        background:#FFF5F7;
        display:flex;
    }

    /* SIDEBAR */

    .sidebar{
        width:250px;
        height:100vh;
        background:#8ED2C9;
        position:fixed;
        left:0;
        top:0;
        padding:25px;
        box-shadow:3px 0 10px rgba(0,0,0,0.1);
    }

    .logo{
        text-align:center;
        color:white;
        font-size:24px;
        font-weight:bold;
        margin-bottom:40px;
    }

    .menu a{
        display:block;
        text-decoration:none;
        color:#555;
        background:white;
        padding:14px;
        margin-bottom:12px;
        border-radius:15px;
        font-weight:bold;
        transition:0.3s;
    }

    .menu a:hover{
        background:#F8C8DC;
        transform:translateX(5px);
    }

    /* CONTENT */

    .content{
        margin-left:270px;
        width:100%;
        padding:30px;
    }

    .welcome{
        background:white;
        padding:25px;
        border-radius:20px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
        margin-bottom:30px;
    }

    .welcome h1{
        color:#FF8FB1;
        margin-bottom:10px;
    }

    .welcome p{
        color:#777;
    }

    /* CARD */

    .cards{
        display:flex;
        gap:20px;
        flex-wrap:wrap;
    }

    .card{
        background:white;
        width:240px;
        padding:25px;
        border-radius:25px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
        text-align:center;
        transition:0.3s;
    }

    .card:hover{
        transform:translateY(-5px);
    }

    .card .icon{
        font-size:40px;
        margin-bottom:10px;
    }

    .card h3{
        color:#666;
        margin-bottom:10px;
    }

    .card h2{
        color:#8ED2C9;
        font-size:35px;
    }

    /* FOOTER */

    .footer{
        margin-top:40px;
        color:#999;
        text-align:center;
    }

    </style>

</head>
<body>

    <!-- SIDEBAR -->

    <div class="sidebar">

        <div class="logo">
            🏥 Princess Care
        </div>

        <div class="menu">

            <a href="#">📊 Dashboard</a>

            <a href="#">👩 Data Pasien</a>

            <a href="<?= base_url('index.php/dokter'); ?>">
            🩺 Data Dokter
            </a>
            <a href="#">📋 Pendaftaran</a>

            <a href="#">📈 Laporan</a>

            <a href="<?= base_url('login/logout'); ?>">
                🚪 Logout
            </a>

        </div>

    </div>

    <!-- CONTENT -->

    <div class="content">

        <div class="welcome">

            <h1>
                Selamat Datang,
                <?= $this->session->userdata('username'); ?> 🌷
            </h1>

            <p>
                Sistem Informasi Pendaftaran Rumah Sakit Princess Care
            </p>

        </div>

        <div class="cards">

            <div class="card">

                <div class="icon">👩</div>

                <h3>Total Pasien</h3>

                <h2><?= $total_pasien ?></h2>

            </div>

            <div class="card">

                <div class="icon">🩺</div>

                <h3>Total Dokter</h3>

                <h2><?= $total_dokter ?></h2>

            </div>

            <div class="card">

                <div class="icon">📋</div>

                <h3>Total Pendaftaran</h3>

                <h2><?= $total_pendaftaran ?></h2>

            </div>

        </div>

        <div class="footer">
            💖 Princess Care Hospital | Sistem Pendaftaran Online
        </div>

    </div>

</body>
</html>