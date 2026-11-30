<?php
require 'conexao.php';require 'funcoes.php';if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Método não permitido.');}validarToken();$id=(int)($_POST['id']??0);if($id){$s=$pdo->prepare("DELETE FROM alunos WHERE id=?");$s->execute([$id]);}header('Location: listar.php?mensagem='.urlencode('Operação concluída.'));exit;
