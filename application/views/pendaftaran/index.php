<!DOCTYPE html>
<html>
<head>
<title>Princess Care Hospital</title>

<style>

body{
font-family:Segoe UI;
background:#FFF5F7;
padding:40px;
}

.card{
max-width:800px;
margin:auto;
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 0 15px rgba(0,0,0,.1);
}

h2{
color:#FF8FB1;
text-align:center;
margin-bottom:20px;
}

input,textarea,select{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:10px;
}

button{
background:#FF9ECF;
color:white;
border:none;
padding:12px 20px;
border-radius:10px;
cursor:pointer;
}

button:hover{
background:#ff82bd;
}

</style>
</head>
<body>

<div class="card">

<h2>🏥 Form Pendaftaran Pasien</h2>

<form method="post">

<input type="text" name="nama" placeholder="Nama Lengkap" required>

<input type="date" name="tanggal_lahir" required>

<textarea name="alamat" placeholder="Alamat" required></textarea>

<input type="text" name="no_telepon" placeholder="No Telepon" required>

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<select name="id_dokter" required>

<option value="">
Pilih Dokter
</option>

<?php foreach($dokter as $d): ?>

<option value="<?= $d->id_dokter; ?>">
<?= $d->nama_dokter; ?> -
<?= $d->spesialis; ?>
</option>

<?php endforeach; ?>

</select>

<textarea
name="keluhan"
placeholder="Keluhan Penyakit"
required></textarea>

<input
type="date"
name="tanggal_kunjungan"
required>

<input
type="time"
name="jam_kunjungan"
required>

<button type="submit">
Daftar Sekarang 🌷
</button>

</form>

</div>

</body>
</html>