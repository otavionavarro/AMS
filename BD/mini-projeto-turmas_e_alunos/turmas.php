<?php
require "conexao.php";
require "funcoes.php";

$erro = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    validarToken();
    $nomeTurma = trim($_POST["nome"] ?? "");
    if ($nomeTurma === "" || mb_strlen($nomeTurma) > 80) {
        $erro = "Informe um nome de turma com até 80 caracteres.";
    } else {
        try {
            $novo = $pdo->prepare("INSERT INTO turmas (nome) VALUES (:nome)");
            $novo->execute([":nome" => $nomeTurma]);
            header("Location: turmas.php?mensagem=" . urlencode("Turma cadastrada."));
            exit;
        } catch (PDOException $e) {
            $erro = "Não foi possível cadastrar. Talvez essa turma já exista.";
        }
    }
}
$consulta = $pdo->prepare(
    "SELECT t.id, t.nome, COUNT(a.id) AS total_alunos
     FROM turmas t LEFT JOIN alunos a ON a.turma_id = t.id
     GROUP BY t.id, t.nome ORDER BY t.nome"
);
$consulta->execute();
$turmas = $consulta->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Turmas | Portal Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topo"><div class="topo-conteudo">
    <div class="marca"><div class="icone-marca">🎓</div><div><h1>Portal Escolar</h1><p>Organização de alunos e turmas</p></div></div>
    <nav><a href="listar.php">Alunos</a><a class="ativo" href="turmas.php">Turmas</a><a href="fontes.php">Fontes do projeto</a></nav>
</div></header>
<main class="container">
    <h1 class="titulo-pagina">Gerenciar turmas</h1>
    <p class="subtitulo">Cadastre novas turmas e consulte a quantidade de alunos em cada uma.</p>
    <?php if (isset($_GET["mensagem"])): ?><p class="mensagem"><?= h($_GET["mensagem"]) ?></p><?php endif; ?>
    <?php if ($erro): ?><p class="erro"><?= h($erro) ?></p><?php endif; ?>

    <section class="card formulario">
        <h2>Adicionar turma</h2>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"]) ?>">
            <p><label>Nome da turma
                <input name="nome" maxlength="80" required placeholder="Ex.: 3º Ano A">
            </label></p>
            <button type="submit">Cadastrar turma</button>
        </form>
    </section>

    <section class="card">
        <h2>Turmas cadastradas</h2>
        <?php if ($turmas): ?>
            <div class="tabela-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Nome da turma</th><th>Total de alunos</th></tr></thead>
                    <tbody>
                    <?php foreach ($turmas as $turma): ?>
                        <tr><td><?= h($turma["id"]) ?></td><td><strong><?= h($turma["nome"]) ?></strong></td><td><?= h($turma["total_alunos"]) ?> aluno(s)</td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="vazio">Ainda não existem turmas cadastradas.</p>
        <?php endif; ?>
        <p style="margin:20px 0 0"><a class="botao botao-secundario" href="listar.php">Voltar aos alunos</a></p>
    </section>
</main>
<footer class="rodape">Portal Escolar • Sistema de gerenciamento</footer>
</body>
</html>
