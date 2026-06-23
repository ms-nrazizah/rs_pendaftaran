<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="content">

<div class="card">

<h2 class="title">
✏ Edit Dokter
</h2>

<form method="post">

<div style="margin-bottom:15px;">
<label>Nama Dokter</label><br><br>

<input
type="text"
name="nama_dokter"
value="<?= $dokter->nama_dokter; ?>"
required

style="
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:10px;
">
</div>

<div style="margin-bottom:20px;">
<label>Spesialis</label><br><br>

<input
type="text"
name="spesialis"
value="<?= $dokter->spesialis; ?>"
required

style="
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:10px;
">
</div>

<button
type="submit"
class="btn btn-edit">
💾 Update
</button>

<a href="<?= base_url('index.php/dokter'); ?>"
class="btn btn-hapus">
↩ Kembali
</a>

</form>

</div>

</div>

<?php $this->load->view('template/footer'); ?>