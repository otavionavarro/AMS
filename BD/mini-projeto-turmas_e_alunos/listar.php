<?php
require "conexao.php";
require "funcoes.php";

/* JOIN associa cada aluno ao nome da turma correspondente. */
$sql = "SELECT a.id, a.nome, a.email, t.nome AS turma
        FROM alunos AS a
        INNER JOIN turmas AS t ON t.id = a.turma_id
        ORDER BY a.nome";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$alunos = $stmt->fetchAll();

$turmas = listarTurmas($pdo);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alunos e turmas | Portal Escolar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topo"><div class="topo-conteudo">
    <div class="marca"><div class="icone-marca">🎓</div><div><h1>Portal Escolar</h1><p>Organização de alunos e turmas</p></div></div>
    <nav><a class="ativo" href="listar.php">Alunos</a><a href="turmas.php">Turmas</a><a href="fontes.php">Fontes do projeto</a></nav>
</div></header>
<main class="container">
    <h1 class="titulo-pagina">Alunos e turmas</h1>
    <p class="subtitulo">Consulte os alunos cadastrados e acompanhe suas respectivas turmas.</p>

    <?php if (isset($_GET["mensagem"])): ?>
        <p class="mensagem"><?= h($_GET["mensagem"]) ?></p>
    <?php endif; ?>

    <div class="acoes-topo">
        <a class="botao" href="cadastrar.php">＋ Cadastrar aluno</a>
        <a class="botao botao-secundario" href="turmas.php">Gerenciar turmas</a>
    </div>

    <section class="card">
        <h2>Alunos cadastrados</h2>
        <?php if ($alunos): ?>
            <div class="tabela-wrap">
                <table>
                    <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Turma</th><th>Ações</th></tr></thead>
                    <tbody>
                    <?php foreach ($alunos as $aluno): ?>
                        <tr>
                            <td><?= h($aluno["id"]) ?></td>
                            <td><strong><?= h($aluno["nome"]) ?></strong></td>
                            <td><?= h($aluno["email"]) ?></td>
                            <td><?= h($aluno["turma"]) ?></td>
                            <td>
                                <div class="acoes-linha">
                                    <a href="editar.php?id=<?= h($aluno["id"]) ?>">Editar</a>
                                    <form action="excluir.php" method="post" onsubmit="return confirm('Deseja realmente excluir este aluno?');">
                                        <input type="hidden" name="csrf_token" value="<?= h($_SESSION["csrf_token"]) ?>">
                                        <input type="hidden" name="id" value="<?= h($aluno["id"]) ?>">
                                        <button class="perigo" type="submit">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="vazio">Ainda não existem alunos cadastrados.</p>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2>Turmas existentes</h2>
        <?php if ($turmas): ?>
            <ul class="lista-turmas">
            <?php foreach ($turmas as $turma): ?>
                <li><?= h($turma["nome"]) ?></li>
            <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="vazio">Nenhuma turma cadastrada.</p>
        <?php endif; ?>
    </section>
</main>
<footer class="rodape">Portal Escolar • Sistema de gerenciamento</footer>
</body>
</html>
