<?php
include 'autoryzacja.php';

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
or die("Błąd połączenia");

mysqli_set_charset($conn, "utf8mb4");

if(isset($_POST['usun_id_ksiazki']))
{
    $id = (int)$_POST['usun_id_ksiazki'];
    mysqli_query($conn, "DELETE FROM ksiazki WHERE id_ksiazki=".$id);
    header("Location: ".basename(__FILE__));
    exit;
}

if(isset($_POST['zapisz_id_ksiazki']))
{
    $id = (int)$_POST['zapisz_id_ksiazki'];

    mysqli_query($conn,"
        UPDATE ksiazki SET
            tytul='".$_POST['tytul']."',
            data_wydania='".$_POST['data_wydania']."',
            gatunek='".$_POST['gatunek']."',
            wydawnictwo='".$_POST['wydawnictwo']."'
        WHERE id_ksiazki=$id
    ");
	header("Location: ".basename(__FILE__));
    exit;
}

if(isset($_POST['dodaj_ksiazke']))
{
    $tytul = mysqli_real_escape_string($conn, $_POST['tytul']);
    $id_autora = (int)$_POST['id_autora'];
    $data = mysqli_real_escape_string($conn, $_POST['data_wydania']);
    $gatunek = mysqli_real_escape_string($conn, $_POST['gatunek']);
    $wydawnictwo = mysqli_real_escape_string($conn, $_POST['wydawnictwo']);

    mysqli_query($conn, "
        INSERT INTO ksiazki (tytul, id_autora, data_wydania, gatunek, wydawnictwo)
        VALUES ('$tytul', ".($id_autora>0?$id_autora:"NULL").", '$data', '$gatunek', '$wydawnictwo')
    ");
    header("Location: ".basename(__FILE__));
    exit;
}

$edit = null;
if(isset($_GET['akcja']) && $_GET['akcja']=='edit')
{
    $id = (int)$_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM ksiazki WHERE id_ksiazki=".$id);
    $edit = mysqli_fetch_array($res);
}

$where = "";
$q = "";
if(isset($_GET['q']) && trim($_GET['q'])!='')
{
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $where = "WHERE tytul LIKE '%$q%' OR gatunek LIKE '%$q%' OR imie_nazwisko LIKE '%$q%'";
}

$result = mysqli_query($conn, "
    SELECT k.*, a.imie_nazwisko, a.id_autora
    FROM ksiazki k
    JOIN autorzy a ON a.id_autora = k.id_autora
    $where
    ORDER BY id_ksiazki ASC
");

$res_autorzy = mysqli_query($conn,"SELECT * FROM autorzy ORDER BY imie_nazwisko ASC");
?>

<!DOCTYPE html>
	<html>
		<head>
			<meta charset="utf-8">
			<title>Książki</title>
			<link rel="stylesheet" href="style.css">
		</head>
		<body>

			<h2>Biblioteka</h2>
			<p>
				<a href="ksiazki.php">Książki</a> |
				<a href="autorzy.php">Autorzy</a> |
				<a href="egzemplarze.php">Egzemplarze</a>
			</p>

			<form method="get">
				<input type="text" name="q" value="<?php echo $q; ?>" placeholder="Szukaj książki">
				<button>Szukaj</button>
				<a href="ksiazki.php">Wyczyść</a>
			</form>

			<hr>

			<?php if($edit){ ?>
			<h3>Edycja książki</h3>
				<form method="post">
					<input type="hidden" name="zapisz_id_ksiazki" value="<?php echo $edit['id_ksiazki']; ?>">
					Tytuł: <input name="tytul" value="<?php echo $edit['tytul']; ?>"><br>
					Data wydania: <input name="data_wydania" value="<?php echo $edit['data_wydania']; ?>"><br>
					Gatunek: <input name="gatunek" value="<?php echo $edit['gatunek']; ?>"><br>
					Wydawnictwo: <input name="wydawnictwo" value="<?php echo $edit['wydawnictwo']; ?>"><br><br>
					<button>Zapisz</button>
					<a href="ksiazki.php">Anuluj</a>
				</form>
			<hr>			
			<?php } ?>
			<h3>Dodaj nową książkę</h3>
			<form method="post">
				Tytuł: <input name="tytul" placeholder="Tytuł książki" required>
				Autor: 
					<select name="id_autora" required>
						<option value="">-- Wybierz autora --</option>
						<?php
						$res_autorzy = mysqli_query($conn, "SELECT * FROM autorzy ORDER BY imie_nazwisko ASC");
						while($a = mysqli_fetch_array($res_autorzy)) {
							echo '<option value="'.$a['id_autora'].'">'.$a['imie_nazwisko'].'</option>';
						}
						?>
					</select><br>
				Data wydania: <input name="data_wydania" type="date" required><br>
				Gatunek: <input name="gatunek" placeholder="Gatunek"><br>
				Wydawnictwo: <input name="wydawnictwo" placeholder="Wydawnictwo"><br>
				<button name="dodaj_ksiazke">Dodaj książkę</button>
				</form>
				<hr>


				<table border="1" cellpadding="6">
				<tr>
				<th>ID książki</th><th>Tytuł</th><th>Autor</th><th>ID autora</th><th>Gatunek</th><th>Wydawnictwo</th><th>Akcje</th>
				</tr>
				<?php while($r=mysqli_fetch_array($result)){ ?>
				<tr>
					<td><?php echo $r['id_ksiazki']; ?></td>
					<td><?php echo $r['tytul']; ?></td>
					<td><?php echo $r['imie_nazwisko']; ?></td>
					<td><?php echo $r['id_autora']; ?></td>
					<td><?php echo $r['gatunek']; ?></td>
					<td><?php echo $r['wydawnictwo']; ?></td>
					<td>
						<a href="?akcja=edit&id=<?php echo $r['id_ksiazki']; ?>">Edytuj</a>
						<form method="post" style="display:inline">
							<input type="hidden" name="usun_id_ksiazki" value="<?php echo $r['id_ksiazki']; ?>">
							<button onclick="return confirm('Usunąć?')">Usuń</button>
						</form>
					</td>
				</tr>
				<?php } ?>
				</table>
		</body>
	</html>
