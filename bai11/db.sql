--cấu hình lệnh database
--create database + tên db

create database if not exists netfilx;



--nguoi_dung

  CREATE TABLE if not exists nguoi_dung (
  id int; --key
  ten_dang_nhap varchar(50) unique;
  mat_khau varchar(50);
  email varchar(50);
  so_dien_thoai varchar(15);
  );

  CREATE TABLE if not exists nguoi_dung (
     id int primary key auto_increment,
     ten_dang_nhap varchar(50) unique not null,
     mat_khau varchar(50) not null,
     email varchar(50) not null,
     so_dien_thoai varchar(15) not null,
 
);


--phim
 CREATE TABLE if not exists phim(
  id int primary key auto_increment;
  ten_phim varchar(100) not null;
  mo_ta text not null;
  ngay_phat_hanh date not null;
  thoi_luong int    not null;
  dao_dien_id int not null;
  the_loai_id int not null;
  quoc_gia_id int not null;
 );

 CREATE TABLE if not exists phim(
  id int primary key auto_increment;
  ten_phim varchar(100) not null;
  mo_ta text not null;
  ngay_phat_hanh date not null;
  thoi_luong int    not null;
  dao_dien_id int not null;
  the_loai_id int not null;
  quoc_gia_id int not null;
 );



--dao dien
create table if not exists dao_dien(
  id int primary key auto_increment;
  ten_dao_dien varchar(100) not null;
  nam_sinh date not null;
);

  --phim_the_loai
  create table if not exists phim_the_loai(
  phim_id int primary key auto_increment;
  the_loai_id int not null; --key    
  dien-vien_id int not null; --key
  );

--the loai
create table if not exists the_loai(
  id int primary key auto_increment;
  ten_the_loai varchar(100) not null;
);

--dien vien 
create table if not exists dien_vien(
  id int primary key auto_increment;
  ten_dien_vien varchar(100) not null;
);

--quoc gia
create table if not exists quoc_gia(
    id int primary key auto_increment;
    ten_quoc_gia varchar(100) not null;
);
    
