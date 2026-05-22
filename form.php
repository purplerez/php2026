<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!--
    DATA YANG DI INPUTKAN DALAM FORM
    1. NAMA
    2. TEMPAT LAHIR,
      2.B TANGGAL LAHIR
    3. ALAMAT
    4. GENDER
    5. AGAMA
    6. HOBY
    7. MOBILE PHONE
    8. EMAIL
 -->
    <form action="data.php" method="post">
        <!-- // action mengatur kemana data akan dikirim -->
        <!-- // method mengatur bagaimana data akan dikirim POST/GET-->

        Nama : <input type="text" name="nama" id="" /><br/>
        Tempat Lahir : <input type="text" name="tempatLahir" id="" /><br/>
        Tanggal Lahir : <input type="date" name="tglLahir" id="" /><br/>
        Alamat: <textarea name="alamat" id="" cols="30" rows="10"></textarea><br/>
        Gender: <input type="radio" name="gender" id="" value="Laki-laki" /> Laki-laki
                <input type="radio" name="gender" id="" value="Perempuan" /> Perempuan <br/>
        Agama: <select name="agama" id="">
                    <option value="" selected>Pilih Agama</option>
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha" >Budha</option>
                    <option value="Katolik" >Katolik</option>
                    <option value="Konghuchu" >Konghuchu</option>
                </select><br/>
        Hoby: <input type="checkbox" name="hoby[]" id="" value="Olahraga" /> Olahraga <br/>
              <input type="checkbox" name="hoby[]" id="" value="Membaca" /> Membaca <br/>
              <input type="checkbox" name="hoby[]" id="" value="Menulis" /> Menulis <br/>
              <input type="checkbox" name="hoby[]" id="" value="Traveling" /> Traveling <br/>
              <input type="checkbox" name="hoby[]" id="" value="Memasak" /> Memasak <br/>
              <input type="checkbox" name="hoby[]" id="" value="Bersepeda" /> Bersepeda <br/>
        <br/>
       Mobile Phone <input type="number" name="mobile" id="" /><br/>
       Email <input type="email" name="email" id="" /><br/>
       Foto <input type=file name="foto" id="" /><br/>
         <input type="submit" value="Submit" name="btnSubmit"/>

    </form>
     Mobile Phone 2 <input type="number" name="" id="" /><br/>
</body>
</html>
