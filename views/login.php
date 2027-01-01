<?php require "views/header.php"; ?>
<h1>Login Admin</h1>
<?php if ($pesan != "") { ?><p class="error"><?= teks($pesan) ?></p><?php } ?>
<form action="login.php" method="post">
<fieldset><legend>Masuk ke Kelola Servis</legend>
<label for="username">Username</label><input id="username" name="username" required>
<label for="password">Password</label><input id="password" name="password" type="password" required>
<p><button class="tombol">Masuk</button></p></fieldset></form>
<?php require "views/footer.php"; ?>
