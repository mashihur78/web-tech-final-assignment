<?php
require_once "db.php";

$error="";

if($_SERVER["REQUEST_METHOD"]==="POST" && ($_POST["action"]??"")==="add"){
    $name=trim($_POST["name"]??"");
    $buy=$_POST["buying_price"]??"";
    $sell=$_POST["selling_price"]??"";
    $disp=isset($_POST["display"])?"Yes":"No";

    if($name===""){
        $error="Name is required.";
    }elseif(!is_numeric($buy) || !is_numeric($sell)){
        $error="Buying/Selling price must be numbers.";
    }else{
        $stmt=$pdo->prepare("INSERT INTO products(name,buying_price,selling_price,display) VALUES(?,?,?,?)");
        $stmt->execute([$name,$buy,$sell,$disp]);
        header("Location: index.php");
        exit;
    }
}

$stmt=$pdo->query("SELECT * FROM products WHERE display='Yes' ORDER BY id DESC");
$products=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Product CRUD</title>
<style>
body{font-family:Arial,sans-serif}
fieldset{width:420px;border:2px solid #777;padding:10px}
legend{font-weight:bold;padding:0 10px}
label{display:block;margin-top:10px}
input[type="text"],input[type="number"]{width:220px;padding:4px}
.line{border-top:1px solid #777;margin:12px 0}
.error{color:#b00020;margin-top:10px}
table{border-collapse:collapse;margin-top:8px;width:320px}
th,td{border:1px solid #777;padding:4px 8px;font-size:14px}
.box{width:420px;margin-top:25px}
.searchBox{width:420px;margin-top:25px;border:2px solid #777;padding:10px}
.searchRow{display:flex;gap:10px;align-items:center}
.searchRow input{width:220px}
</style>
</head>
<body>

<fieldset>
<legend>ADD PRODUCT</legend>

<?php if($error!==""): ?>
<div class="error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post" action="index.php">
<input type="hidden" name="action" value="add">

<label>Name</label>
<input type="text" name="name" required>

<label>Buying Price</label>
<input type="number" step="0.01" name="buying_price" required>

<label>Selling Price</label>
<input type="number" step="0.01" name="selling_price" required>

<div class="line"></div>

<label><input type="checkbox" name="display"> Display</label>

<div class="line"></div>

<button type="submit">SAVE</button>
</form>
</fieldset>

<div class="box">
<fieldset>
<legend>DISPLAY</legend>

<table>
<tr>
<th>NAME</th>
<th>PROFIT</th>
<th></th>
<th></th>
</tr>

<?php foreach($products as $p): ?>
<?php $profit=(float)$p["selling_price"]-(float)$p["buying_price"]; ?>
<tr>
<td><?php echo htmlspecialchars($p["name"]); ?></td>
<td><?php echo htmlspecialchars($profit); ?></td>
<td><a href="edit.php?id=<?php echo (int)$p["id"]; ?>">edit</a></td>
<td><a href="delete.php?id=<?php echo (int)$p["id"]; ?>">delete</a></td>
</tr>
<?php endforeach; ?>
</table>

<p style="font-size:12px;margin-top:10px;">*** Note: Only Products with a display value ("Yes") should be printed</p>
</fieldset>
</div>

<div class="searchBox">
<div style="font-weight:bold;margin-bottom:8px;">SEARCH</div>

<div class="searchRow">
<input type="text" id="q" placeholder="type name...">
<button type="button" onclick="doSearch()">Search By Name</button>
</div>

<div id="searchResult" style="margin-top:10px;"></div>
</div>

<script>
function doSearch(){
    const q=document.getElementById("q").value;
    if(q.trim()===""){document.getElementById("searchResult").innerHTML="";return;}
    fetch("search.php?q="+encodeURIComponent(q))
        .then(r=>r.text())
        .then(html=>{document.getElementById("searchResult").innerHTML=html;})
        .catch(()=>{document.getElementById("searchResult").innerHTML="Search error.";});
}
document.getElementById("q").addEventListener("keyup",doSearch);
</script>

</body>
</html>
