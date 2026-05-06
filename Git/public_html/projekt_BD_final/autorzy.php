<?php
include 'autoryzacja.php';
$conn = mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
mysqli_set_charset($conn,"utf8mb4");

if(isset($_POST['usun_id']))
{
    $id = (int)$_POST['usun_id'];
    mysqli_query($conn,"UPDATE ksiazki SET id_autora=NULL WHERE id_autora=$id");
    mysqli_query($conn,"DELETE FROM autorzy WHERE id_autora=$id");
    header("Location: autorzy.php"); exit;
}

if(isset($_POST['zapisz_id']))
{
    $id=(int)$_POST['zapisz_id'];
    mysqli_query($conn,"
        UPDATE autorzy SET
        imie_nazwisko='".mysqli_real_escape_string($conn,$_POST['imie_nazwisko'])."',
        data_urodzenia='".$_POST['data_urodzenia']."',
        kraj_pochodzenia='".$_POST['kraj_pochodzenia']."',
        plec='".$_POST['plec']."'
        WHERE id_autora=$id");
    header("Location: autorzy.php"); exit;
}

if(isset($_POST['dodaj_autora']))
{
    mysqli_query($conn,"
        INSERT INTO autorzy (imie_nazwisko, data_urodzenia, kraj_pochodzenia, plec)
        VALUES (
            '".mysqli_real_escape_string($conn,$_POST['imie_nazwisko'])."',
            '".$_POST['data_urodzenia']."',
            '".$_POST['kraj_pochodzenia']."',
            '".$_POST['plec']."'
        )
    ");
    header("Location: autorzy.php"); exit;
}

$edit=null;
if(isset($_GET['edit']))
{
    $res=mysqli_query($conn,"SELECT * FROM autorzy WHERE id_autora=".(int)$_GET['edit']);
    $edit=mysqli_fetch_array($res);
}

$q=''; $where='';
if(isset($_GET['q']) && $_GET['q']!='')
{
    $q=mysqli_real_escape_string($conn,$_GET['q']);
    $where="WHERE imie_nazwisko LIKE '%$q%'";
}

$res=mysqli_query($conn,"SELECT * FROM autorzy $where");

$res_autorzy = mysqli_query($conn,"SELECT * FROM autorzy ORDER BY imie_nazwisko ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Autorzy i Książki</title>
</head>
<body>
<a href="ksiazki.php">⬅ Powrót</a>
<h2>Autorzy</h2>


<form>
    <input name="q" value="<?php echo $q; ?>" placeholder="Szukaj autora">
    <button>Szukaj</button>
</form>

<?php if($edit){ ?>
    <form method="post" style="display:inline">
        <input type="hidden" name="zapisz_id" value="<?php echo $edit['id_autora']; ?>">
        <input name="imie_nazwisko" value="<?php echo $edit['imie_nazwisko']; ?>">
        <input name="data_urodzenia" value="<?php echo $edit['data_urodzenia']; ?>">
        <input name="kraj_pochodzenia" value="<?php echo $edit['kraj_pochodzenia']; ?>">
        <input name="plec" value="<?php echo $edit['plec']; ?>">
        <button>Zapisz</button>
    </form>
<?php } ?>

<h3>Dodaj nowego autora</h3>
<form method="post">
    <input name="imie_nazwisko" placeholder="Imię i nazwisko">
    <input name="data_urodzenia" type="date">
    <input name="kraj_pochodzenia" placeholder="Kraj">
    <input name="plec" placeholder="M/K">
    <button name="dodaj_autora">Dodaj autora</button>
</form>


<table border=1>
	<tr>
		<th>Autor</th><th>ID autora</th><th>Opcje</th>
	</tr>
		<?php while($r=mysqli_fetch_array($res)){ ?>
    <tr>
        <td><?php echo $r['imie_nazwisko']; ?></td>
		<td><?php echo $r['id_autora']; ?></td>
        <td>
            <a href="?edit=<?php echo $r['id_autora']; ?>">Edytuj</a>
				<form method="post" style="display:inline">
					<input type="hidden" name="usun_id" value="<?php echo $r['id_autora']; ?>">
					<button>Usuń</button>
				</form>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
