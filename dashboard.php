<?php include 'config.php';
if(!isset($_SESSION['user'])) header('Location:index.php');
$user=$_SESSION['user'];
?>
<h1>ANENTIMOS Panel</h1>
<p>Rol: <?=$user['role']?></p>

<?php if($user['role']!='member'){ ?>
<form method='POST' action='player_add.php'>
<input name='name'><input name='class'><input name='role'>
<button>Oyuncu Ekle</button>
</form>
<?php } ?>

<a href='logout.php'>Çıkış</a>
