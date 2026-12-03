<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
       //code php viet o day
       //in man hinh dung echo
       echo "Hello World";
       
       $hoTen = "Nguyen Van A";
       $tuoi = 20;

       //noi chuoi

       //$echo $hoTen . " " . $tuoi . " tuoi";


       $sothunhat = 10;
       $sothuhai = 5;

       // =-/%
       $ketQua = $sothunhat + $sothuhai;
       echo $ketQua;

       $diem = 5;
       if ($diem < 4) {
           echo "F";
       } 
       elseif ($diem >= 4) {
           echo "D";
       }
       elseif ($diem >= 6 && $diem < 7) {
           echo "C";
       }
       elseif ($diem >= 7 && $diem < 8) {
           echo "B";
       }
       else {
           echo "A";
       }

       for ($i = 0; $i < 100; $i++) {
           echo $i . "<br>";
         }
         //1.session
         session_start(); //Bất đầu session
         $_SESSION['username'] = 'Nguyen Van A'; //Lưu trữ dữ

         echo "Session Name: " . $_SESSION['username'] . "<br>";


         //2.cookie
         cookieName = "user";
         cookieValue = "Nguyen Van A";

         setcookie(cookieName, cookieValue, time() + (86400 ), "/"); // 86400 = 1 day
         if(isset($_COOKIE[cookieName])) {
             echo "Cookie da ton tai";
         } else {
             echo "Cookie chua duoc tao";
         }
    ?>
    
</body>
</html>