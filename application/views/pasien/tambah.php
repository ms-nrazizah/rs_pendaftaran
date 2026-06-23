<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="content">

<div class="card">

<h2 class="title">
👩 Tambah Pasien
</h2>

<form method="post">

<p>Nama</p>
<input type="text" name="nama" required
style="width:100%;padding:10px;margin-bottom:15px;">

<p>Tanggal Lahir</p>
<input type="date" name="tanggal_lahir" required
style="width:100%;padding:10px;margin-bottom:15px;">

<p>Alamat</p>
<textarea name="alamat" required
style="width:100%;padding:10px;margin-bottom:15px;"></textarea>

<p>No Telepon</p>
<input type="text" name="no_telepon" required
style="width:100%;padding:10px;margin-bottom:15px;">

<p>Username</p>
<input type="text" name="username" required
style="width:100%;padding:10px;margin-bottom:15px;">

<p>Password</p>
<input type="password" name="password" required
style="width:100%;padding:10px;margin-bottom:15px;">

<button type="submit" class="btn btn-tambah">
💾 Simpan
</button>

<a href="<?= base_url('index.php/pasien'); ?>"
class="btn btn-hapus">
↩ Kembali
</a>

</form>

</div>

</div>

<?php $this->load->view('template/footer'); ?>