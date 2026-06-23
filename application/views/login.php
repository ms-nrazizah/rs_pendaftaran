<!DOCTYPE html>
<html>
<head>
    <title>🏥Healthy care</title>

    <style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI',sans-serif;
    }

    body{
        height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background:#FFF5F7;
    }

    .container{
        width:1000px;
        height:600px;

        display:flex;

        background:white;

        border-radius:25px;

        overflow:hidden;

        box-shadow:0 10px 30px rgba(0,0,0,0.15);
    }

    .left{
        width:60%;

        background-image:url('<?= base_url("assets/images/hospital.jpeg"); ?>');

        background-size:cover;
        background-position:center;
        background-repeat:no-repeat;

        position:relative;
    }

    .left::before{
        content:'';

        position:absolute;
        top:0;
        left:0;

        width:100%;
        height:100%;

        background:rgba(255,255,255,0.1);
    }

    .right{
        width:40%;

        background:white;

        display:flex;
        justify-content:center;
        align-items:center;

        padding:30px;
    }

    .login-box{
        width:100%;
        max-width:320px;
    }

    .login-box h2{
        color:#FF8FB1;
        margin-bottom:30px;
        text-align:center;
    }

    .subtitle{
        text-align:center;
        color:#888;
        margin-bottom:25px;
    }

    .form-group{
        margin-bottom:20px;
    }

    .form-group label{
        display:block;
        margin-bottom:8px;
        color:#666;
        font-weight:bold;
    }

    .form-group input{
        width:100%;
        padding:14px;

        border:2px solid #F8C8DC;
        border-radius:12px;

        outline:none;
    }

    .form-group input:focus{
        border-color:#8ED2C9;
    }

    .btn{
        width:100%;
        padding:14px;

        border:none;
        border-radius:12px;

        background:#FF9ECF;

        color:white;
        font-size:16px;
        font-weight:bold;

        cursor:pointer;

        transition:0.3s;
    }

    .btn:hover{
        background:#FF7DB5;
    }

    .error{
        background:#FFE4EC;
        color:#D6336C;

        padding:12px;

        border-radius:10px;

        margin-bottom:15px;

        text-align:center;
    }

    </style>

</head>
<body>

<div class="container">

    <div class="left"></div>

    <div class="right">

        <div class="login-box">

            <h2>🏥 Bloom Hospital</h2>

            <p class="subtitle">
                Login Admin Rumah Sakit
            </p>

            <?php if($this->session->flashdata('error')) : ?>

                <div class="error">
                    <?= $this->session->flashdata('error'); ?>
                </div>

            <?php endif; ?>

            <form action="<?= base_url('index.php/login/proses'); ?>" method="post">

                <div class="form-group">
                    <label>Username</label>

                    <input
                        type="text"
                        name="username"
                        required>
                </div>

                <div class="form-group">
                    <label>Password</label>

                    <input
                        type="password"
                        name="password"
                        required>
                </div>

                <button class="btn" type="submit">
                    Login 💖
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>