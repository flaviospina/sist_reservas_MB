<?php
/**
 * DIAGNÓSTICO v2 — Sistema de Reservas Estúdio MB
 * !! APAGUE após uso !!
 */
error_reporting(E_ALL); ini_set('display_errors',0);
$checks=[];
function ok($l,$d=''){return['s'=>'ok','l'=>$l,'d'=>$d];}
function fail($l,$d=''){return['s'=>'fail','l'=>$l,'d'=>$d];}
function warn($l,$d=''){return['s'=>'warn','l'=>$l,'d'=>$d];}

$checks[]=version_compare(PHP_VERSION,'8.0','>=')
  ?ok('PHP '.PHP_VERSION,'OK (mínimo 8.0)')
  :fail('PHP '.PHP_VERSION,'Necessário PHP 8.0+');

foreach(['pdo','pdo_mysql','json','session','mbstring'] as $ext)
  $checks[]=extension_loaded($ext)?ok("ext: $ext",'carregada'):fail("ext: $ext",'FALTA');

$root=__DIR__;
foreach([
  'index.php','helpers.php','.htaccess','config/config.php','config/database.php',
  'actions/check_login.php','actions/salvar_reserva.php','actions/acao_reserva.php',
  'actions/processa_senha.php','actions/admin_nivel.php','actions/admin_usuario.php',
  'actions/salvar_perfil.php','actions/verificar_senha.php','actions/logout.php',
  'templates/header.php','templates/footer.php','templates/login.php',
  'templates/indicadores.php','templates/reserva_form.php','templates/reservas.php',
  'templates/estudios.php','templates/admin_niveis.php','templates/usuario.php',
  'templates/alterar_senha.php','assets/css/style.css','assets/js/app.js',
] as $f) {
  $p=$root.'/'.$f;
  $checks[]=file_exists($p)&&filesize($p)>0
    ?ok("Arquivo: $f",round(filesize($p)/1024,1).' KB')
    :(file_exists($p)?warn("Arquivo: $f",'VAZIO'):fail("Arquivo: $f",'NÃO ENCONTRADO'));
}

$dbOk=false; $pdo=null;
try {
  require_once $root.'/config/database.php';
  $pdo=getConnection();
  $checks[]=ok('Conexão DB',DB_HOST.'/'.DB_NAME);
  $dbOk=true;
} catch(Exception $e){$checks[]=fail('Conexão DB',$e->getMessage());}

if($dbOk){
  foreach(['niveis_acesso','usuarios','salas','cursos','reservas','tipos_ensino','configuracoes'] as $t){
    try{
      $n=(int)$pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
      $checks[]=ok("Tabela: $t","$n registros");
    }catch(Exception $e){$checks[]=fail("Tabela: $t",'NÃO EXISTE — rode o SQL');}
  }
  // Verificar se senhas legadas MD5 ainda existem
  try{
    $n=(int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE LENGTH(password)=32")->fetchColumn();
    $checks[]=$n>0
      ?warn('Senhas MD5 legadas',"$n usuário(s) ainda com MD5 — farão migração automática no próximo login")
      :ok('Senhas','Todos usando bcrypt ✔');
  }catch(Exception $e){}
}

$okN=count(array_filter($checks,fn($c)=>$c['s']==='ok'));
$wN =count(array_filter($checks,fn($c)=>$c['s']==='warn'));
$fN =count(array_filter($checks,fn($c)=>$c['s']==='fail'));
$total=count($checks);
$score=$total>0?round($okN/$total*100):0;
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Diagnóstico — Estúdio MB v2</title>
<style>
:root{--bg:#0b1220;--card:#111c2e;--border:rgba(255,255,255,.08);--text:#e8edf5;--muted:#7a90b0;
  --ok:#10b981;--ok-bg:rgba(16,185,129,.12);--warn:#f59e0b;--warn-bg:rgba(245,158,11,.12);
  --fail:#ef4444;--fail-bg:rgba(239,68,68,.12);--blue:#3b82f6;--radius:10px;}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);color:var(--text);padding:24px}
.wrap{max-width:880px;margin:0 auto}
header{background:linear-gradient(135deg,#1d4ed8,#06b6d4);border-radius:var(--radius);padding:22px 26px;margin-bottom:22px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
header h1{font-size:20px;font-weight:800}
header p{font-size:12px;opacity:.8;margin-top:3px}
.score{text-align:center}.score .n{font-size:38px;font-weight:800;line-height:1}.score .l{font-size:11px;opacity:.8}
.summary{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
.sum{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:16px;text-align:center}
.sum .n{font-size:32px;font-weight:800}.sum .l{font-size:12px;color:var(--muted);margin-top:3px}
.ok-n{color:var(--ok)}.warn-n{color:var(--warn)}.fail-n{color:var(--fail)}
section{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:18px;overflow:hidden}
section h2{padding:12px 18px;font-size:13px;font-weight:700;border-bottom:1px solid var(--border);color:var(--muted);background:#0f1f36;letter-spacing:.04em;text-transform:uppercase}
.row{display:flex;align-items:flex-start;padding:9px 18px;border-bottom:1px solid var(--border);gap:10px}
.row:last-child{border-bottom:none}
.badge{flex-shrink:0;width:56px;text-align:center;padding:2px 6px;border-radius:20px;font-size:10px;font-weight:700;text-transform:uppercase}
.s-ok  {background:var(--ok-bg);  color:var(--ok)}
.s-warn{background:var(--warn-bg);color:var(--warn)}
.s-fail{background:var(--fail-bg);color:var(--fail)}
.lbl{font-size:12px;font-weight:600;flex:1}
.det{font-size:11px;color:var(--muted);word-break:break-all}
.alert{border-radius:var(--radius);padding:14px 18px;font-size:13px;margin-bottom:18px}
.a-ok  {background:var(--ok-bg);  border:1px solid rgba(16,185,129,.3); color:#6ee7b7}
.a-warn{background:var(--warn-bg);border:1px solid rgba(245,158,11,.3); color:#fcd34d}
.a-fail{background:var(--fail-bg);border:1px solid rgba(239,68,68,.3);  color:#fca5a5}
.danger-note{background:#1a0a00;border:1px solid #92400e;border-radius:var(--radius);padding:14px 18px;text-align:center;font-size:13px;font-weight:700;color:#fbbf24;margin-top:20px}
</style></head><body>
<div class="wrap">
<header>
  <div><h1>🔍 Diagnóstico — Sistema v2</h1><p><?= date('d/m/Y H:i:s') ?></p></div>
  <div class="score"><div class="n"><?= $score ?>%</div><div class="l">Saúde</div></div>
</header>
<?php if($fN>0): ?><div class="alert a-fail">❌ <strong><?= $fN ?> problema(s) crítico(s)</strong> encontrado(s).</div>
<?php elseif($wN>0): ?><div class="alert a-warn">⚠️ <strong><?= $wN ?> aviso(s)</strong>. O sistema pode funcionar, verifique os itens amarelos.</div>
<?php else: ?><div class="alert a-ok">✅ <strong>Tudo OK!</strong> Todos os <?= $total ?> testes passaram.</div><?php endif; ?>
<div class="summary">
  <div class="sum"><div class="n ok-n"><?= $okN ?></div><div class="l">✅ OK</div></div>
  <div class="sum"><div class="n warn-n"><?= $wN ?></div><div class="l">⚠️ Avisos</div></div>
  <div class="sum"><div class="n fail-n"><?= $fN ?></div><div class="l">❌ Falhas</div></div>
</div>
<section><h2>Verificações</h2>
<?php foreach($checks as $c): ?>
<div class="row">
  <span class="badge s-<?= $c['s'] ?>"><?= $c['s']==='ok'?'OK':($c['s']==='warn'?'AVISO':'FALHA') ?></span>
  <div><div class="lbl"><?= htmlspecialchars($c['l']) ?></div><?php if($c['d']): ?><div class="det"><?= htmlspecialchars($c['d']) ?></div><?php endif; ?></div>
</div>
<?php endforeach; ?>
</section>
<section><h2>Servidor</h2>
<?php foreach(['PHP'=>PHP_VERSION,'SAPI'=>php_sapi_name(),'OS'=>PHP_OS,'Script'=>$_SERVER['SCRIPT_FILENAME']??'','DocRoot'=>$_SERVER['DOCUMENT_ROOT']??''] as $k=>$v): ?>
<div class="row"><span class="badge s-ok">INFO</span><div><div class="lbl"><?= $k ?></div><div class="det"><?= htmlspecialchars($v) ?></div></div></div>
<?php endforeach; ?>
</section>
<div class="danger-note">⚠️ APAGUE o <strong>diagnostico.php</strong> do servidor após confirmar que tudo está OK!</div>
</div></body></html>
