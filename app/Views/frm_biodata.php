<!-- <!DOCTYPE html>
<html>
<body>
    <h2>Form Data Mahasiswa</h2>
    <form action="/simpanbiodata" method="POST">
        <label for="fname">Nim:</label><br>
        <input type="text" name="fnim" placeholder="Masukkan Nim"><br>
        <label for="lname">Nama:</label><br>
        <input type="text" name="fnama" placeholder="Masukkan Nama"><br><br>
        <label for="lname">Nomor Wa:</label><br>
        <input type="text" name="fnowa" placeholder="Masukkan Nomor Wa"><br><br>
        <label for="lname">Alamat:</label><br>
        <input type="text" name="falamat" placeholder="Masukkan Alamat"><br><br>
        <input type="submit" value="Kirim">
</form>
</body>
</html> -->

<html>
<head>
    <title>Form Data Mahasiswa</title>
</head>
<body>
    <h2>Biodata Data Mahasiswa</h2>
    
    <?= validation_list_errors() ?>
    
    <?= form_open('/simpanbiodata') ?>
        <label for="fname">Nim:</label><br>
        <input type="text" name="fnim" placeholder="Masukan Nim"><br>
        
        <label for="lname">Nama:</label><br>
        <input type="text" name="fnama" placeholder="Masukan Nama"><br>
        
        <label for="lname">Nomor Wa:</label><br>
        <input type="text" name="fnowa" placeholder="Masukan Nomor Wa"><br>
        
        <label for="lname">Alamat:</label><br>
        <input type="text" name="falamat" placeholder="Masukan Alamat"><br><br>
        
        <input type="submit" value="Kirim">
    <?= form_close() ?>
</body>
</html>