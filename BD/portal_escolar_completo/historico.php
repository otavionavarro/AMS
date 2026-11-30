<?php
require 'conexao.php';require 'funcoes.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit('Método não permitido.');}validarToken();
$id=(int)($_POST['aluno_id']??0);$tipo=$_POST['tipo']??'';$data=$_POST['data_evento']??'';$desc=trim($_POST['descricao']??'');
if(!in_array($tipo,['ocorrencia','falta','suspensao','elogio','observacao'],true)||!$id||!$desc||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data)){exit('Confira os dados do registro.');}
$s=$pdo->prepare("INSERT INTO historico_aluno(aluno_id,tipo,data_evento,descricao) VALUES(?,?,?,?)");$s->execute([$id,$tipo,$data,$desc]);header("Location: aluno.php?id=$id");exit;
