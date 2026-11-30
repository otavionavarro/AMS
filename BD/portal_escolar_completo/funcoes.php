<?php
function h($v): string { return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); }
function validarToken(): void {
 if(!hash_equals($_SESSION['csrf_token']??'',$_POST['csrf_token']??'')){http_response_code(403);exit('Solicitação inválida. Atualize a página.');}
}
function listarTurmas(PDO $pdo): array { return $pdo->query("SELECT id,nome FROM turmas ORDER BY nome")->fetchAll(); }
function turmaCadastrada(PDO $pdo,int $id): bool { $s=$pdo->prepare("SELECT id FROM turmas WHERE id=?");$s->execute([$id]);return (bool)$s->fetch(); }
function topo(string $titulo='Portal Escolar',string $ativo=''): void { ?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($titulo)?> | Portal Escolar</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topo"><div class="topo-conteudo"><a class="marca" href="index.php"><span class="icone-marca">🎓</span><span><strong>Portal Escolar</strong><small>Gestão e acompanhamento escolar</small></span></a>
<nav>
<a class="<?=$ativo==='inicio'?'ativo':''?>" href="index.php">Visão geral</a><a class="<?=$ativo==='alunos'?'ativo':''?>" href="listar.php">Alunos</a><a class="<?=$ativo==='turmas'?'ativo':''?>" href="turmas.php">Turmas</a><a class="<?=$ativo==='cursos'?'ativo':''?>" href="cursos.php">Cursos</a>
</nav><button class="tema" type="button" id="themeToggle" aria-label="Alternar tema">🌙 <span>Modo escuro</span></button></div></header><main class="container">
<?php }
function rodape(): void { ?></main><footer class="rodape">Portal Escolar • Gestão escolar</footer><script>
(()=>{const b=document.getElementById('themeToggle'),body=document.body;let t=localStorage.getItem('portal-tema')||'claro';function apply(){body.dataset.theme=t;if(b){b.innerHTML=t==='escuro'?'☀️ <span>Modo claro</span>':'🌙 <span>Modo escuro</span>';}}apply();b?.addEventListener('click',()=>{t=t==='escuro'?'claro':'escuro';localStorage.setItem('portal-tema',t);apply();});})();
</script></body></html><?php }
function mensagem(string $s): void { echo '<p class="mensagem">'.h($s).'</p>'; }
