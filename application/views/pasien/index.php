<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="content">

<div class="card">

<h2 class="title">
👩 Data Pasien
</h2>

<a href="<?= base_url('index.php/pasien/tambah'); ?>"
class="btn btn-tambah">
+ Tambah Pasien
</a>

<br><br>

<table>

<tr>
<th>No</th>
<th>Nama</th>
<th>Tanggal Lahir</th>
<th>No Telepon</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($pasien as $p): ?>

<tr>

<td><?= $no++; ?></td>
<td><?= $p->nama; ?></td>
<td><?= $p->tanggal_lahir; ?></td>
<td><?= $p->no_telepon; ?></td>

<td>

<a href="<?= base_url('index.php/pasien/edit/'.$p->id_pasien); ?>"
class="btn btn-edit">
✏ Edit
</a>

<a href="<?= base_url('index.php/pasien/hapus/'.$p->id_pasien); ?>"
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