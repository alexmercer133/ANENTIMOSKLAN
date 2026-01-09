<?php include 'config.php';
if($_POST){
 $u=$_POST['username']; $p=$_POST['password'];
 $res=$conn->query("SELECT * FROM users WHERE username='$u'");
 $row=$res->fetch_assoc();
 if($row && password_verify($p,$row['password'])){
   $_SESSION['user']=$row;
   header('Location: dashboard.php'); exit;
 }
}
?>
<form method='POST'>
<input name='username'>
<input type='password' name='password'>
<button>Giriş</button>
</form>
