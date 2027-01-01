<?php require "views/header.php"; ?>
<section class="hero"><p>LAYANAN BENGKEL</p><h1>Papan Antrean Servis</h1><p>Pantau perkembangan servis motor Anda.</p></section>
<section><h2>Daftar Servis</h2><label for="filter">Saring status</label>
<select id="filter"><option value="semua">Semua</option><option value="menunggu">Menunggu</option><option value="dikerjakan">Dikerjakan</option><option value="selesai">Selesai</option></select>
<div class="grid" id="kartu">
<?php $pilihan = ["menunggu"=>"Menunggu", "dikerjakan"=>"Dikerjakan", "selesai"=>"Selesai"];
foreach ($daftar as $baris) { $servis = new Servis($baris); ?>
<article class="kartu" data-status="<?= teks($baris["status"]) ?>"><span class="status"><?= teks($pilihan[$baris["status"]]) ?></span>
<h3><?= teks($baris["jenis_motor"]) ?></h3><p>Nomor polisi: <?= teks($servis->nomorPublik()) ?></p></article>
<?php } ?>
</div><?php if (!$daftar) { ?><p>Belum ada antrean servis.</p><?php } ?><p id="kosong" hidden>Tidak ada servis dengan status tersebut.</p></section>
<?php require "views/footer.php"; ?>
