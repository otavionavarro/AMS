<?php
require "conexao.php";
require "funcoes.php";

$stmt = $pdo->prepare("SELECT titulo, url, finalidade FROM fontes ORDER BY titulo");
$stmt->execute();
$fontes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fontes do projeto | Portal Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topo"><div class="topo-conteudo">
    <div class="marca"><div class="icone-marca">🎓</div><div><h1>Portal Escolar</h1><p>Organização de alunos e turmas</p></div></div>
    <nav><a href="listar.php">Alunos</a><a href="turmas.php">Turmas</a><a class="ativo" href="fontes.php">Fontes do projeto</a></nav>
</div></header>
<main class="container">
    <h1 class="titulo-pagina">Fontes utilizadas</h1>
    <p class="subtitulo">Documentações consultadas durante o desenvolvimento do projeto.</p>
    <section class="card">
        <h2>Referências do projeto</h2>
        <p>As referências também estão registradas na tabela <strong>fontes</strong> do banco de dados.</p>
        <ul class="lista-fontes">
        <?php foreach ($fontes as $fonte): ?>
            <li>
                <strong><?= h($fonte["titulo"]) ?></strong><br>
                <a href="<?= h($fonte["url"]) ?>" target="_blank" rel="noopener noreferrer"><?= h($fonte["url"]) ?></a><br>
                <?= h($fonte["finalidade"]) ?>
            </li>
        <?php endforeach; ?>
        </ul>
        <a class="botao botao-secundario" href="listar.php">Voltar</a>
    </section>
</main>
<footer class="rodape">Portal Escolar • Sistema de gerenciamento</footer>
</body>
</html>
