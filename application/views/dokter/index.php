<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="content">

<div class="card">

<h2 class="title">
🩺 Data Dokter
</h2>

<a href="<?= base_url('index.php/dokter/tambah'); ?>"
class="btn btn-tambah">
+ Tambah Dokter
</a>

<br><br>

<table>

<tr>
<th>No</th>
<th>Nama Dokter</th>
<th>Spesialis</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($dokter as $d): ?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d->nama_dokter; ?></td>

<td><?= $d->spesialis; ?></td>

<td>

<a href="<?= base_url('index.php/dokter/edit/'.$d->id_dokter); ?>"
class="btn btn-edit">
✏ Edit
</a>

<a href="<?= base_url('index.php/dokter/hapus/'.$d->id_dokter); ?>"
class="btn btn-hapus">
🗑 Hapus
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>

<?php $this->load->view('template/footer'); ?>