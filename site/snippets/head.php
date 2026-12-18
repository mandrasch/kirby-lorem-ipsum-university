<?php
$language = kirby()->language();
?>
<!DOCTYPE html>
<html lang="<?= esc($language?->code() ?? 'en') ?>" dir="<?= esc($language?->direction() ?? 'ltr') ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script>document.documentElement.classList.add('js')</script>
  <link rel="icon" href="<?= url('favicon.svg') ?>" type="image/svg+xml">
  <?php snippet('seo/head') ?>
  <?= vite()->css('index.js') ?>
</head>
<body class="min-h-screen">
  <?php snippet('header') ?>
  <main id="main">
