<?php
require 'conexao.php'; require 'funcoes.php';
$total=(int)$pdo->query("SELECT COUNT(*) FROM alunos")->fetchColumn();
$turmas=(int)$pdo->query("SELECT COUNT(*) FROM turmas")->fetchColumn();
$cursos=(int)$pdo->query("SELECT COUNT(*) FROM cursos WHERE ativo=1")->fetchColumn();
$rec=(int)$pdo->query("SELECT COUNT(*) FROM alunos WHERE situacao_ano='recuperacao'")->fetchColumn();
$ultimos=$pdo->query("SELECT a.id,a.nome,t.nome turma,a.situacao_ano FROM alunos a JOIN turmas t ON t.id=a.turma_id ORDER BY a.nome LIMIT 6")->fetchAll();
topo('Visão geral','inicio'); ?>
<section class="boas-vindas"><div><span class="eyebrow">PAINEL DE CONTROLE</span><h1>Bem-vindo ao Portal Escolar</h1><p>Acompanhe alunos, turmas, cursos e a rotina da escola em um só lugar.</p></div><a class="botao botao-claro" href="cadastrar.php">＋ Novo aluno</a></section>
<div class="stats">
<div class="stat"><span>👩‍🎓</span><small>Alunos cadastrados</small><strong><?=$total?></strong></div>
<div class="stat"><span>🏫</span><small>Turmas</small><strong><?=$turmas?></strong></div>
<div class="stat"><span>📚</span><small>Cursos ativos</small><strong><?=$cursos?></strong></div>
<div class="stat destaque"><span>📝</span><small>Em recuperação</small><strong><?=$rec?></strong></div>
</div>
<div class="grid-home"><section class="card"><div class="section-head"><div><h2>Alunos recentes</h2><p>Consulte a situação acadêmica de cada estudante.</p></div><a href="listar.php">Ver todos →</a></div>
<?php if($ultimos): ?><div class="alunos-mini"><?php foreach($ultimos as $a): ?><a class="aluno-mini" href="aluno.php?id=<?=$a['id']?>"><span class="avatar"><?=h(mb_strtoupper(mb_substr($a['nome'],0,1)))?></span><span><b><?=h($a['nome'])?></b><small><?=h($a['turma'])?></small></span><?= '<span class="status status-'.h($a['situacao_ano']).'">'.h(ucfirst($a['situacao_ano'])).'</span>' ?></a><?php endforeach; ?></div><?php else: ?><p class="vazio">Nenhum aluno cadastrado ainda.</p><?php endif; ?></section>
<section class="card"><h2>Acesso rápido</h2><div class="atalhos"><a href="cursos.php"><span>💻</span><b>Gerenciar cursos</b><small>Horários e inscrições</small></a><a href="turmas.php"><span>🏫</span><b>Gerenciar turmas</b><small>Alunos por turma</small></a><a href="listar.php"><span>📋</span><b>Histórico dos alunos</b><small>Faltas e ocorrências</small></a></div></section></div>
<?php rodape(); ?>
