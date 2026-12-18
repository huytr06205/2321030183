<?php
ob_start();
include_once "connect.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
            display: flex;
            gap: 20px;
        }
        nav{
            background-color: pink;
        }
        li{
            list-style: none;
            padding: 10px;
        }
        li a{
            text-decoration: none;
            color: black;
            font-weight: bold;
        }
        li a:hover{
            background-color: grey;
        }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php?trang=buu_gui">bưu gửi</a></li>
            <li><a href="index.php?trang=thembuugui">thêm mới bưu gửi</a></li>
        </ul>
    </nav>
    <?php
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "thembuugui":
                    include("thembuugui.php");
                    break;
                case "buu_gui":
                    include("buu_gui.php");
                    break;
                case "suabuugui":
                    include("suabuugui.php");
                    break;
                case "xoabuugui":
                    include("xoabuugui.php");
                    break;
            }
        }
    ?>
</body>
</html>