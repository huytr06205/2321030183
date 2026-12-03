<?php 
 //1.session
         session_start(); //Bất đầu session
         $_SESSION['username'] = 'Nguyen Van A'; //Lưu trữ dữ

         echo "Session Name: " . $_SESSION['username'] . "<br>";


         //2.cookie
         $cookieName = "user";
         $cookieValue = "Nguyen Van A";

         setcookie($cookieName, $cookieValue, time() + (86400 ), "/"); // 86400 = 1 day
         if(isset($_COOKIE[$cookieName])) {
             echo "Cookie da ton tai";
         } else {
             echo "Cookie chua duoc tao";
         }
    ?>