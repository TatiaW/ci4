<html>
    <head>
        <title>Form Registrasi</title>
    </head>
    <body>
        <?= validation_list_errors()?>
        <?= form_open('/cekdata') ?>
        <label for="username">Username:</label><br>
        <input type="text" name="username" size="50" placeholder="Masukkan username"><br>
        <label for="password">Password:</label><br>
        <input type="password" name="password" size="50" placeholder="Masukkan password"><br>
        <label for="passwordlagi">Ulangi Password:</label><br>
        <input type="password" name="passlagi" size="50" placeholder="Masukkan password Lagi"><br>
        <div><input type="submit" value="Submit"></div>
        <?= form_close() ?>
    </body>
</html>