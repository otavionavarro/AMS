<?php
require "conexao.php";
require "funcoes.php";

$erro = "";
$nome = "";
$email = "";
$turmaId = "";
$turmas = listarTurmas($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    validarToken();
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $turmaId = filter_input(INPUT_POST, "turma_id", FILTER_VALIDATE_INT);

    if ($nome === "" || mb_strlen($nome) > 100) {
        $erro = "Digite um nome com até 100 caracteres.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $erro = "Digite um endereço de e-mail válido.";
    } elseif (!$turmaId || !turmaCadastrada($pdo, (int)$turmaId)) {
        $erro = "Escolha uma turma cadastrada.";
    } else {
        try {
            $insert = $pdo->prepare(
                "INSERT INTO alunos (nome, email, turma_id)
                 VALUES (:nome, :email, :turma)"
            );
            $insert->execute([
                ":nome" => $nome,
                ":email" => $email,
                ":turma" => $turmaId
            ]);
            header("Location: listar.php?mensagem=" . urlencode("Aluno cadastrado."));
            exit;
        } catch (PDOException $e) {
            $erro = "Não foi possível cadastrar. Verifique se o e-mail já está em uso.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastrar aluno | Escola</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topo"><div class="topo-conteudo">
    <div class="marca"><div class="icone-marca">🎓</div><div><h1>Portal Escolar</h1><p>Organização de alunos e turmas</p></div></div>
    <nav><a href="listar.php">Alunos</a><a href="turmas.php">Turmas</a><a href="fontes.php">Fontes do projeto</a></nav>
</div></header>
<main class="container">
    <h1 class="titulo-pagina">Cadastrar aluno</h1>
    <p class="subtitulo">Preencha os dados abaixo para adicionar um aluno ao sistema.</p>
    <section class="card formulario">
        <h2>Dados do aluno</h2>
        <?php if ($erro): ?><p class="erro"><?= h($erro) ?></p><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"]) ?>">
            <p><label>Nome completo
                <input name="nome" maxlength="100" required value="<?= h($nome) ?>" placeholder="Digite o nome do aluno">
            </label></p>
            <p><label>E-mail
                <input type="email" name="email" maxlength="150" required value="<?= h($email) ?>" placeholder="aluno@exemplo.com">
            </label></p>
            <p><label>Turma
                <select name="turma_id" required>
                    <option value="">Selecione uma turma</option>
                    <?php foreach ($turmas as $turma): ?>
                        <option value="<?= h($turma["id"]) ?>" <?= (string)$turmaId === (string)$turma["id"] ? "selected" : "" ?>>
                            <?= h($turma["nome"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label></p>
            <button type="submit">Salvar aluno</button>
            <a class="botao botao-secundario" href="listar.php">Voltar</a>
        </form>
    </section>
</main>
<footer class="rodape">Portal Escolar • Sistema de gerenciamento</footer>
</body>
</html>
