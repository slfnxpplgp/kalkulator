<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kalculator</title>
    <link rel="stylesheet" href="style.css">
    </head>
<body>
    <h1>salafin raja mtk xixixi</h1>
    <form action="" method="post">
       angka 1<input type ="text" name="angka1"><br>
       angka 2<input type ="text" name="angka2"><br>
       operator <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        
        <button type="submit" name="eksekusi">Hitungin dong bos salafin</button>

    </form>

<?php
    if (isset($_POST['eksekusi'])) {
    
    
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];
        
        //penjumlahan
        if ($operator == "+")
        {
            $hasil = $angka1 + $angka2;
            echo "ini hasilnya bos salafin : " . $hasil;
        
        }
        //pengurangan
        if ($operator == "-")
        {
            $hasil = $angka1 - $angka2;
            echo "ini hasilnya bos salafin : " . $hasil;
        
        }
        //perkalian
        if ($operator == "*")
        {
            $hasil = $angka1 * $angka2;
            echo "ini hasilnya bos salafin : " . $hasil;
        
        }
        //pembagian
        if ($operator == "/")
        {
            if ($angka2 != 0)
            {
                $hasil = $angka1 / $angka2;
                echo "ini hasilnya bos salafin: " . $hasil;
            }
            else
            {
                echo "Error: Pembagian dengan nol tidak diperbolehkan.";
            }
        
        }
    }
       
?>
</body>
</html>