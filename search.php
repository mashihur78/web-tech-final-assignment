<?php
require_once "db.php";

$q=trim($_GET["q"]??"");
if($q===""){echo "";exit;}

$stmt=$pdo->prepare("SELECT * FROM products WHERE display='Yes' AND name LIKE ? ORDER BY id DESC");
$stmt->execute(["%{$q}%"]);
$rows=$stmt->fetchAll();

if(!$rows){echo "<div style='font-size:13px;'>No results.</div>";exit;}
?>
<table style="border-collapse:collapse;width:320px;">
<tr>
<th style="border:1px solid #777;padding:4px 8px;">NAME</th>
<th style="border:1px solid #777;padding:4px 8px;">PROFIT</th>
<th style="border:1px solid #777;padding:4px 8px;"></th>
<th style="border:1px solid #777;padding:4px 8px;"></th>
</tr>
<?php foreach($rows as $p): ?>
<?php $profit=(float)$p["selling_price"]-(float)$p["buying_price"]; ?>
<tr>
<td style="border:1px solid #777;padding:4px 8px;"><?php echo htmlspecialchars($p["name"]); ?></td>
<td style="border:1px solid #777;padding:4px 8px;"><?php echo htmlspecialchars($profit); ?></td>
<td style="border:1px solid #777;padding:4px 8px;"><a href="edit.php?id=<?php echo (int)$p["id"]; ?>">edit</a></td>
<td style="border:1px solid #777;padding:4px 8px;"><a href="delete.php?id=<?php echo (int)$p["id"]; ?>">delete</a></td>
</tr>
<?php endforeach; ?>
</table>
