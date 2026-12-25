<?php
error_reporting(0);
$d=__DIR__."/sessions"; $rows=[];
foreach(glob("$d/*.json") as $f){
  $m=json_decode(@file_get_contents($f),true);
  if($m) $rows[]=$m+['v'=>basename($f,'.json'),'mt'=>filemtime($f)];
}
usort($rows,fn($a,$b)=>$b['mt']<=>$a['mt']);
?><!DOCTYPE html><html><head><meta charset="utf-8"><title>sessions</title>
<style>body{font:13px/1.5 monospace;background:#111;color:#ddd;padding:16px}
table{border-collapse:collapse;width:100%}td,th{border-bottom:1px solid #333;padding:6px;text-align:left}
.ok{color:#6f6}.otp{color:#fc6}.fail{color:#f66}a{color:#6cf}</style></head><body>
<h2>captured sessions</h2><table><tr><th>when</th><th>bank</th><th>user</th><th>state</th><th></th></tr>
<?php foreach($rows as $r):?>
<tr><td><?=date('m-d H:i',$r['mt'])?></td><td><?=htmlspecialchars($r['bank'])?></td>
<td><?=htmlspecialchars($r['u'])?></td><td class="<?=$r['state']?>"><?=$r['state']?></td>
<td><a href="dump.php?v=<?=$r['v']?>" target="_blank">dump</a></td></tr>
<?php endforeach;?></table></body></html>