<?php
echo "Nama : ".$_POST['nama']."<br/>";
echo "Tempat Lahir : ".$_POST['tempatLahir']."<br/>";
echo "Tanggal Lahir : ".$_POST['tglLahir']."<br/>";
echo "Alamat : ".$_POST['alamat']."<br/>";
echo "Gender : ".$_POST['gender']."<br/>";
echo "Agama : ".$_POST['agama']."<br/>";
echo "Hoby : ".implode(",", $_POST['hoby'])."<br/>";
echo "Mobile Phone : ".$_POST['mobile']."<br/>";
echo "Email : ".$_POST['email']."<br/>";
echo "Foto : ".$_POST['foto']."<br/>";

