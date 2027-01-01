<?php require "views/header.php"; ?>
<h1><?= teks($judul) ?></h1>
<?php foreach ($error as $e) { ?><p class="error"><?= teks($e) ?></p><?php } ?>
<form id="form-servis" action="simpan.php" method="post"><input type="hidden" name="id" value="<?= $id ?>">
<input type="hidden" name="csrf" value="<?= tokenCsrf() ?>">
<fieldset><legend>Data servis</legend>
<?php $maks = ["nama_pelanggan"=>100, "nomor_polisi"=>20, "jenis_motor"=>80];
foreach (["nama_pelanggan"=>"Nama pelanggan", "nomor_polisi"=>"Nomor polisi (contoh BH 1234 XY)", "jenis_motor"=>"Jenis motor"] as $nama=>$label) { ?>
<label for="<?= $nama ?>"><?= $label ?></label><input id="<?= $nama ?>" name="<?= $nama ?>" value="<?= teks($isi[$nama]) ?>" maxlength="<?= $maks[$nama] ?>" required>
<?php } ?>
<label for="keluhan">Keluhan</label><textarea id="keluhan" name="keluhan" required><?= teks($isi["keluhan"]) ?></textarea>
<label for="biaya">Biaya (rupiah)</label><input id="biaya" name="biaya" type="number" min="0" value="<?= teks($isi["biaya"]) ?>" required>
<label for="status">Status</label><select id="status" name="status">
<?php $pilihan = ["menunggu"=>"Menunggu", "dikerjakan"=>"Dikerjakan", "selesai"=>"Selesai"];
foreach ($pilihan as $status=>$label) { ?><option value="<?= $status ?>" <?= $isi["status"] == $status ? "selected" : "" ?>><?= $label ?></option><?php } ?></select>
<p id="error-form" class="error"></p><button class="tombol">Simpan</button> <a href="admin.php">Batal</a></fieldset></form>
<?php require "views/footer.php"; ?>
