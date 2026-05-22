<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1 <?php echo "tag php" ?>  >Testing</h1>

    <?php //pembuka tag php
        define("PHI", 3.14);
        define("KONSTANTA", "STRING KONSTANTA");
        echo "Hello World";
    ?> <!--penutup tag php -->

    <?php
    // adalah sintax php
        echo "ini adalah <br/> sintax php <br/> pertama saya<br/>";
    ?>

    <?php
        // luas persegi panjang
        $panjang = 6;
        $Panjang = 10;
        $lebar = 7;

        $luas = $panjang * $lebar;
        $luasLingkaran = PHI * (12*12);

        echo KONSTANTA . "<br/>";

        echo "Luas Lingkaran = ".number_format($luasLingkaran,4,",",".")." <br/>";

        // echo "Luas Persegi Panjang adalah $luas <br/>"; // double quote
        // echo 'Luas Persegi Panjang adalah ' . $luas . ' <br/>'; // single quote
    ?>
</body>
</html>
