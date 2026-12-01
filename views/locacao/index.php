<?php
require_once '../../autoload.php'; require_once '../layout.php';
$dao=new LocacaoDAO();$erro='';
try { if($_SERVER['REQUEST_METHOD']==='POST') {
    if(($_POST['acao']??'')==='devolver') $dao->devolver((int)$_POST['id']);
    elseif(($_POST['acao']??'')==='criar') $dao->create((int)($_POST['cliente']??0),(string)($_POST['prevista']??''),$_POST['exemplares']??[]);
    header('Location: index.php?ok=1');exit;
}} catch(Throwable $e){$erro=$e->getMessage();}
$clientes=(new ClienteDAO())->read();
$exemplares=BD::getConexao()->query('SELECT e.id_exemplar,e.codigo,j.titulo FROM exemplar e JOIN jogo j ON j.id_jogo=e.id_jogo WHERE e.disponivel=1 ORDER BY j.titulo,e.codigo')->fetch_all(MYSQLI_ASSOC);
$locacoes=$dao->read();layout_inicio('Locações');
?>
<h1>Locações</h1>
<?php if($erro):?><div class="alert alert-danger"><?=h($erro)?></div><?php endif;?>
<?php if(isset($_GET['ok'])):?><div class="alert alert-success">Operação realizada.</div><?php endif;?>
<div class="card mb-4"><div class="card-body"><h2 class="h5">Nova locação</h2><form method="post"><input type="hidden" name="acao" value="criar">
<div class="mb-3"><label class="form-label">Cliente</label><select name="cliente" class="form-select" required><option value="">Selecione</option><?php foreach($clientes as $c):?><option value="<?=(int)$c['id_cliente']?>"><?=h($c['nome'])?></option><?php endforeach;?></select></div>
<div class="mb-3"><label class="form-label">Previsão de devolução</label><input class="form-control" type="date" name="prevista" min="<?=date('Y-m-d')?>" required></div>
<div class="mb-3"><label class="form-label">Exemplares disponíveis (Ctrl ou Cmd para selecionar vários)</label><select class="form-select" name="exemplares[]" multiple size="7" required><?php foreach($exemplares as $e):?><option value="<?=(int)$e['id_exemplar']?>"><?=h($e['titulo'].' — '.$e['codigo'])?></option><?php endforeach;?></select></div>
<button class="btn btn-primary">Registrar locação</button></form></div></div>
<div class="table-responsive"><table class="table table-striped"><thead><tr><th>ID</th><th>Cliente</th><th>Locação</th><th>Previsão</th><th>Devolução</th><th>Status</th><th>Ação</th></tr></thead><tbody>
<?php foreach($locacoes as $l): $aberta=$l['data_devolucao']===null; $atrasada=$aberta&&$l['data_prevista']<date('Y-m-d');?><tr><td><?=(int)$l['id_locacao']?></td><td><?=h($l['cliente'])?></td><td><?=h($l['data_locacao'])?></td><td><?=h($l['data_prevista'])?></td><td><?=h($l['data_devolucao']??'—')?></td><td><?= $aberta?($atrasada?'Atrasada':'Em andamento'):'Devolvida' ?></td><td><?php if($aberta):?><form method="post"><input type="hidden" name="acao" value="devolver"><input type="hidden" name="id" value="<?=(int)$l['id_locacao']?>"><button class="btn btn-sm btn-success">Devolver</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table></div>
<?php layout_fim(); ?>
