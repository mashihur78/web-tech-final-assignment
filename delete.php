<?php
require_once "db.php";

$id=(int)($_GET["id"]??0);
if($id<=0){die("Invalid ID.");}

$stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product=$stmt->fetch();
if(!$product){die("Product not found.");}

if($_SERVER["REQUEST_METHOD"]==="POST" && ($_POST["confirm"]??"")==="yes"){
    $d=$pdo->prepare("DELETE FROM products WHERE id=?");
    $d->execute([$id]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Delete Product</title>
<style>
body{font-family:Arial,sans-serif}
fieldset{width:420px;border:2px solid #777;padding:10px}
legend{font-weight:bold;padding:0 10px}
.line{border-top:1px solid #777;margin:12px 0}
</style>
</head>
<body>

<fieldset>
<legend>DELETE PRODUCT</legend>

<div>Name: <?php echo htmlspecialchars($product["name"]); ?></div>
<div>Buying Price: <?php echo htmlspecialchars($product["buying_price"]); ?></div>
<div>Selling Price: <?php echo htmlspecialchars($product["selling_price"]); ?></div>
<div>Displayable: <?php echo htmlspecialchars($product["display"]); ?></div>

<div class="line"></div>

<form method="post">
<input type="hidden" name="confirm" value="yes">
<button type="submit">Delete</button>
<a href="index.php" style="margin-left:10px;">Cancel</a>
</form>
</fieldset>

</body>
</html>
