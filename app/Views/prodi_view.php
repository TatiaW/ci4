<html>
<head>
    <title>Data Prodi</title>
</head>
<body>
    <h3><?= $judul ?></h3>
    <ul>
        <?php foreach($prodi as $prd){ ?>
        <li><?= $prd['kode_prodi'].' '.$prd['kode_jur'].' '.$prd['prodi'] ?></li>
       <?php } ?>
    </ul>
</body>
</html>