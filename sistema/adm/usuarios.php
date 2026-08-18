<?php
$pag = "usuarios";
require_once("../conexao.php");

// Salvar (novo usuário ou edição)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id    = $_POST["id"];
    $nome  = $_POST["nome"];
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $nivel = $_POST["nivel"];

    if ($id == "") {
        $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, nivel) VALUES (?, ?, ?, ?)");
        $sql->execute([$nome, $email, $senha, $nivel]);
    } else {
        if ($senha == "") {
            $sql = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, nivel = ? WHERE id = ?");
            $sql->execute([$nome, $email, $nivel, $id]);
        } else {
            $sql = $pdo->prepare("UPDATE usuarios SET nome = ?, email = ?, senha = ?, nivel = ? WHERE id = ?");
            $sql->execute([$nome, $email, $senha, $nivel, $id]);
        }
    }

    header("Location: index.php?pag=usuarios");
    exit;
}

// Excluir
if (@$_GET["funcao"] == "excluir" && @$_GET["id"] != null) {
    $sql = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
    $sql->execute([$_GET["id"]]);
    header("Location: index.php?pag=usuarios");
    exit;
}

// Se veio pra editar, busca os dados desse usuário pra preencher o formulário
$usuario_edicao = null;
if (@$_GET["funcao"] == "editar" && @$_GET["id"] != null) {
    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $sql->execute([$_GET["id"]]);
    $usuario_edicao = $sql->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="mt-3 mb-3">
    <a href="index.php?pag=<?php echo $pag; ?>&funcao=novo">
        <button type="button" class="btn btn-success">Novo Usuário</button>
    </a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Nome</th>
            <th scope="col">Email</th>
            <th scope="col">Nível</th>
            <th scope="col">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        //Seleciona os dados no banco
        $query = $pdo->query("SELECT * FROM usuarios order by id desc");
        //Executa a consulta
        $res = $query->fetchAll(PDO::FETCH_ASSOC);

        for ($i = 0; $i < count($res); $i++) {
            $id = $res[$i]['id'];
            $nome = $res[$i]['nome'];
            $email = $res[$i]['email'];
            $nivel = $res[$i]['nivel'];
            ?>

            <tr>
                <th scope="row"><?php echo $id; ?></th>
                <td><?php echo htmlspecialchars($nome); ?></td>
                <td><?php echo htmlspecialchars($email); ?></td>
                <td><?php echo htmlspecialchars($nivel); ?></td>
                <td>
                    <a href="index.php?pag=usuarios&funcao=editar&id=<?php echo $id; ?>" title="Editar Dados"><i class="fa-solid fa-pen-to-square"></i></a>
                    <a href="index.php?pag=usuarios&funcao=excluir&id=<?php echo $id; ?>" onclick="return confirm('Excluir este usuário?')" title="Excluir Dados"><i class="fa-solid fa-trash" style="color: #FF0000"></i></a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<!-- Modal -->
<div class="modal fade" id="modalDados" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="index.php?pag=usuarios">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">
                        <?php echo $usuario_edicao ? "Editar Usuário" : "Novo Usuário"; ?>
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $usuario_edicao['id'] ?? ''; ?>">

                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" name="nome" value="<?php echo htmlspecialchars($usuario_edicao['nome'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($usuario_edicao['email'] ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" class="form-control" name="senha">
                        <small class="text-muted">Deixe em branco para manter a senha atual (ao editar).</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nível</label>
                        <select class="form-select" name="nivel" required>
                            <option value="admin" <?php echo (@$usuario_edicao['nivel'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="usuario" <?php echo (@$usuario_edicao['nivel'] == 'usuario') ? 'selected' : ''; ?>>Usuário</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if ((@$_GET["funcao"] == "novo") || (@$_GET["funcao"] == "editar")) {
    echo "
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const modal = new bootstrap.Modal(
                    document.getElementById('modalDados')
                );
                modal.show();
            });
        </script>
    ";
}
?>
