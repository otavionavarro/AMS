<?php
require 'conexao.php'; require 'funcoes.php';
$q=trim($_GET['q']??'');
$sql="SELECT a.id,a.nome,a.email,a.situacao_ano,t.nome turma FROM alunos a JOIN turmas t ON t.id=a.turma_id";
$params=[]; if($q!==''){$sql.=" WHERE a.nome LIKE ? OR a.email LIKE ? OR t.nome LIKE ?";$params=["%$q%","%$q%","%$q%"];}
$sql.=" ORDER BY a.nome";$st=$pdo->prepare($sql);$st->execute($params);$alunos=$st->fetchAll();
topo('Alunos','alunos'); ?><div class="page-head"><div><h1>Alunos</h1><p>Cadastre, consulte e acompanhe a vida escolar dos estudantes.</p></div><a class="botao" href="cadastrar.php">＋ Cadastrar aluno</a></div>
<?php if(isset($_GET['mensagem'])) mensagem($_GET['mensagem']); ?>
<section class="card"><form class="busca" method="get"><input name="q" value="<?=h($q)?>" placeholder="Buscar por nome, e-mail ou turma..."><button>Buscar</button><?php if($q!==''): ?><a class="botao botao-secundario" href="listar.php">Limpar</a><?php endif; ?></form>
<div class="tabela-wrap"><table><thead><tr><th>Aluno</th><th>E-mail</th><th>Turma</th><th>Situação do ano</th><th>Ações</th></tr></thead><tbody>
<?php foreach($alunos as $a): ?><tr><td><a class="nome-aluno" href="aluno.php?id=<?=$a['id']?>"><?=h($a['nome'])?></a></td><td><?=h($a['email'])?></td><td><?=h($a['turma'])?></td><td><span class="status status-<?=h($a['situacao_ano'])?>"><?=h(['cursando'=>'Cursando','recuperacao'=>'Em recuperação','aprovado'=>'Aprovado','reprovado'=>'Reprovado'][$a['situacao_ano']])?></span></td><td><div class="acoes-linha"><a href="aluno.php?id=<?=$a['id']?>">Ver perfil</a><a href="editar.php?id=<?=$a['id']?>">Editar</a></div></td></tr><?php endforeach; ?>
</tbody></table></div><?php if(!$alunos): ?><p class="vazio">Nenhum aluno encontrado.</p><?php endif; ?></section><?php rodape(); ?>
