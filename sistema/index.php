<?php
session_start();
require "conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"];
    $senha   = $_POST["senha"];

    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
    $sql->execute([$usuario, $senha]);
    $dados = $sql->fetch(PDO::FETCH_ASSOC);

    if ($dados) {
        $_SESSION["id"]    = $dados["id"];
        $_SESSION["nome"]  = $dados["nome"];
        $_SESSION["nivel"] = $dados["nivel"];

        header("Location: adm/index.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema</title>
    <link rel="stylesheet" href="css/style_login.css">
</head>
<body>
    <div id="container">
        <div class="conteudo">
            <h3>Login</h3>
            <p class="subtitulo">Acesse o sistema</p>
            <form method="POST" action="">
                <p>
                    <label for="usuario">Usuário</label>
                    <input type="text" name="usuario" id="usuario">
                </p>
                <p>
                    <label for="senha">Senha</label>
                    <input type="password" name="senha" id="senha">
                </p>
                <?php if ($erro): ?>
                    <p style="color:red;"><?php echo $erro; ?></p>
                <?php endif; ?>
                <p class="button">
                    <button type="submit">Entrar</button>
                </p>
            </form>
        </div>
    </div>
</body>
</html>