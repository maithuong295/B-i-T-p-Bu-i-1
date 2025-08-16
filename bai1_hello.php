<?php
// Bài 1: In chuỗi "Hello, World!" với chữ Hello in đậm.
?><!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <title></title>
  <style>
    body{font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; line-height:1.6; padding:24px;}
    .card{max-width:640px; margin:auto; padding:24px; border:1px solid #ddd; border-radius:16px;}
  </style>
</head>
<body>
  <div class="card">
    <h1></h1>
    <p><strong>Hello</strong>, World!</p>
  </div>

  <br>
<div class="home-btn">
    <a href="index.php">Quay lại trang chủ</a>
</div>

<style>
    .home-btn {
        display: flex;
        justify-content: center; /* canh giữa ngang */
        margin-top: 20px;
    }

    .home-btn a {
        display: inline-block;
        padding: 10px 20px;
        border: 2px solid #333;
        border-radius: 8px;
        text-decoration: none;
        color: #333;
        background-color: #f9f9f9;
        font-weight: bold;
        transition: 0.3s;
    }

    .home-btn a:hover {
        background-color: #333;
        color: #fff;
    }
</style>

</body>
</html>
