<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: ../index.php");
    exit;
}

$paginas_permitidas = ["home", "clientes", "usuarios"];
$pag = $_GET["pag"] ?? "home";

if (!in_array($pag, $paginas_permitidas)) {
    $pag = "home";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?pag=home">Painel</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?php echo $pag == 'home' ? 'active' : ''; ?>" href="index.php?pag=home">Home</a></li>
        <li class="nav-item"><a class="nav-link <?php echo $pag == 'clientes' ? 'active' : ''; ?>" href="index.php?pag=clientes">Clientes</a></li>
        <li class="nav-item"><a class="nav-link <?php echo $pag == 'usuarios' ? 'active' : ''; ?>" href="index.php?pag=usuarios">Usuários</a></li>
      </ul>
      <span class="me-3">Olá, <?php echo htmlspecialchars($_SESSION["nome"]); ?></span>
      <a class="btn btn-outline-danger btn-sm" href="logout.php">Sair</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <?php require($pag . ".php"); ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
