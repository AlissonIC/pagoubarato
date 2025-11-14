<?php
/** @var string $pageTitle */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <header class="top-bar">
        <div class="logo">Amazon Like</div>
        <nav class="main-nav">
            <a href="/">Início</a>
            <a href="#categorias">Categorias</a>
            <a href="#ofertas">Ofertas</a>
            <a href="#contato">Contato</a>
        </nav>
        <div class="actions">
            <button class="ghost-btn">Entrar</button>
            <button class="primary-btn">Criar conta</button>
        </div>
    </header>
