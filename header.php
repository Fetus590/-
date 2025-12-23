<?php require_once "helpers.php"; ?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <title><?= isset($title) ? h($title) : "Real Estate" ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class="nav">
    <a href="index.php">Главная</a>
    <a href="classes.php">Классы</a>
    <a href="objects.php">Объекты</a>
    <a href="owners.php">Собственники</a>
    <a href="assessments.php">Оценки</a>
    <a href="reestr.php">Реестр</a>
    <a href="report_status.php">Отчёт: состояние</a>
    <a href="report_movement.php">Отчёт: движение</a>
  </div>
  <div class="container">
