<?php
require_once "db.php";

$id=(int)($_GET["id"]??0);
if($id<=0){die("Invalid ID.");}

$stmt=$pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product=$stmt->fetch();
if(!$product){die("Product not found.");}

$error="";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=trim($_POST["name"]??"");
    $buy=$_POST["buying_price"]??"";
    $sell=$_POST["selling_price"]??"";
    $disp=isset($_POST["display"])?"Yes":"No";

    if($name===""){
        $error="Name is required.";
    }elseif(!is_numeric($buy) || !is_numeric($sell)){
        $error="Buying/Selling price must be numbers.";
    }else{
        $u=$pdo->prepare("UPDATE products SET name=?, buying_price=?, selling_price=?, display=? WHERE id=?");
        $u->execute([$name,$buy,$sell,$disp,$id]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Edit Product</title>
<style>
body{font-family:Arial,sans-serif}
fieldset{width:420px;border:2px solid #777;padding:10px}
legend{font-weight:bold;padding:0 10px}
label{display:block;margin-top:10px}
input[type="text"],input[type="number"]{width:220px;padding:4px}
.line{border-top:1px solid #777;margin:12px 0}
.error{color:#b00020;margin-top:10px}
</style>
</head>
<body>

<fieldset>
<legend>EDIT PRODUCT</legend>

<?php if($error!==""): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post">
<label>Name</label>
<input type="text" name="name" value="<?php echo htmlspecialchars($product["name"]); ?>" required>

<label>Buying Price</label>
<input type="number" step="0.01" name="buying_price" value="<?php echo htmlspecialchars($product["buying_price"]); ?>" required>

<label>Selling Price</label>
<input type="number" step="0.01" name="selling_price" value="<?php echo htmlspecialchars($product["selling_price"]); ?>" required>

<div class="line"></div>

<label><input type="checkbox" name="display" <?php echo $product["display"]==="Yes"?"checked":""; ?>> Display</label>

<div class="line"></div>

<button type="submit">SAVE</button>
<a href="index.php" style="margin-left:10px;">Back</a>
</form>
</fieldset>

</body>
</html>
