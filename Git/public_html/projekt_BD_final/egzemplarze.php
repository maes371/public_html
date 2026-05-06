<?php
include 'autoryzacja.php';

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
or die("Błąd połączenia z bazą");

mysqli_set_charset($conn, "utf8mb4");


if(isset($_POST['usun_id']))
{
    $id = (int)$_POST['usun_id'];
    mysqli_query($conn, "DELETE FROM egzemplarze WHERE id_egzemplarza=".$id);
    header("Location: egzemplarze.php"); exit;
}

if(isset($_POST['zapisz_id']))
{
    $id = (int)$_POST['zapisz_id'];
    $id_ksiazki = (int)$_POST['id_ksiazki'];
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $lokalizacja = mysqli_real_escape_string($conn,$_POST['lokalizacja']);
    $rok = (int)$_POST['rok_zakupu'];

    mysqli_query($conn, "
        UPDATE egzemplarze SET
            id_ksiazki=$id_ksiazki,
            status='$status',
            lokalizacja='$lokalizacja',
            rok_zakupu=$rok
        WHERE id_egzemplarza=$id
    ");
	header("Location: egzemplarze.php"); exit;
}

$edit = null;
if(isset($_GET['edit']))
{
    $id = (int)$_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM egzemplarze WHERE id_egzemplarza=".$id);
    $edit = mysqli_fetch_array($res);
}

$where = "";
$q = "";
if(isset($_GET['q']) && trim($_GET['q']) != '') {
    $q = mysqli_real_escape_string($conn, $_GET['q']);
    $where = "WHERE k.tytul LIKE '%$q%' OR a.imie_nazwisko LIKE '%$q%'";
}


$result = mysqli_query($conn, "
    SELECT a.imie_nazwisko, e.*, k.tytul, k.wydawnictwo, a.imie_nazwisko
    FROM egzemplarze e
    JOIN ksiazki k ON k.id_ksiazki = e.id_ksiazki
    JOIN autorzy a ON a.id_autora = k.id_autora
    $where
    ORDER BY id_egzemplarza ASC
");

if(isset($_POST['dodaj']))
{
    $id_ksiazki = (int)$_POST['id_ksiazki'];
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $lokalizacja = mysqli_real_escape_string($conn,$_POST['lokalizacja']);
    $rok = (int)$_POST['rok_zakupu'];

    mysqli_query($conn, "
        INSERT INTO egzemplarze (id_ksiazki,status,lokalizacja,rok_zakupu)
        VALUES ($id_ksiazki,'$status','$lokalizacja',$rok)
    ");

    header("Location: egzemplarze.php"); exit;
}
?>

<!DOCTYPE html>
	<html>
		<head>
		<meta charset="utf-8">
		<title>Egzemplarze</title>
		<link rel="stylesheet" href="style.css">
		</head>
		<body>

			<h2>Egzemplarze</h2>
				<p>
				<a href="ksiazki.php">Książki</a> |
				<a href="autorzy.php">Autorzy</a> |
				<a href="egzemplarze.php">Egzemplarze</a>
				</p>

				<form method="get">
				<input name="q" value="<?php echo $q; ?>" placeholder="Szukaj tytul lub autora">
				<button>Szukaj</button>
				<a href="egzemplarze.php">Wyczyść</a>
				</form>

		<hr>

			<h3>Dodaj egzemplarz</h3>
			<form method="post">
				<select name="id_ksiazki" required>
					<option value="">-- Wybierz książkę --</option>
					<?php
					$res_ksiazki = mysqli_query($conn, "SELECT id_ksiazki, tytul, data_wydania, wydawnictwo FROM ksiazki ORDER BY tytul ASC");
					while($k = mysqli_fetch_array($res_ksiazki)){
						echo '<option value="'.$k['id_ksiazki'].'">'
							 .$k['tytul'].' ('.$k['wydawnictwo'].', '.$k['data_wydania'].')</option>';
					}
					?>
				</select><br><br>
				Status: 
				<select name="status">
					<option>dostępny</option>
					<option>wypożyczony</option>
					<option>zniszczony</option>
				</select><br>
				Lokalizacja: <input name="lokalizacja" required><br>
				Rok zakupu: <input type="number" name="rok_zakupu" required><br>
				<button name="dodaj">Dodaj</button>
			</form>

		<hr>

			<?php if($edit){ ?>
			<h3>Edytuj egzemplarz</h3>
				<form method="post">
					<input type="hidden" name="zapisz_id" value="<?php echo $edit['id_egzemplarza']; ?>">

					ID książki: 
					<select name="id_ksiazki" required>
						<option value="">-- Wybierz książkę --</option>
						<?php
						$res_ksiazki = mysqli_query($conn, "SELECT id_ksiazki, tytul, data_wydania, wydawnictwo FROM ksiazki ORDER BY tytul ASC");
						while($k = mysqli_fetch_array($res_ksiazki)){
							$selected = ($edit['id_ksiazki'] == $k['id_ksiazki']) ? 'selected' : '';
							echo '<option value="'.$k['id_ksiazki'].'" '.$selected.'>'
								 .$k['tytul'].' ('.$k['wydawnictwo'].', '.$k['data_wydania'].')</option>';
						}
						?>
					</select><br>

					Status: 
					<select name="status">
						<option <?php if($edit['status']=='dostępny') echo 'selected'; ?>>dostępny</option>
						<option <?php if($edit['status']=='wypożyczony') echo 'selected'; ?>>wypożyczony</option>
						<option <?php if($edit['status']=='zniszczony') echo 'selected'; ?>>zniszczony</option>
					</select><br>

					Lokalizacja: <input name="lokalizacja" value="<?php echo $edit['lokalizacja']; ?>"><br>
					Rok zakupu: <input type="number" name="rok_zakupu" value="<?php echo $edit['rok_zakupu']; ?>"><br>

					<button>Zapisz</button>
					<a href="egzemplarze.php">Anuluj</a>
				</form>
			<hr>
<?php } ?>


		<table border=1 cellpadding=6>
		<tr>
			<th>ID egzemplarza</th>
			<th>Książka</th>
			<th>Autor</th>
			<th>Wydawnictwo</th>
			<th>Status</th>
			<th>Lokalizacja</th>
			<th>Rok zakupu</th>
			<th>Akcje</th>
		</tr>

		<?php while($r=mysqli_fetch_array($result)){ ?>
			<tr>
				<td><?php echo $r['id_egzemplarza']; ?></td>
				<td><?php echo $r['tytul']; ?></td>
				<td><?php echo $r['imie_nazwisko']; ?></td>
				<td><?php echo $r['wydawnictwo']; ?></td>
				<td><?php echo $r['status']; ?></td>
				<td><?php echo $r['lokalizacja']; ?></td>
				<td><?php echo $r['rok_zakupu']; ?></td>
				<td>
					<a href="?edit=<?php echo $r['id_egzemplarza']; ?>">Edytuj</a>
					<form method="post" style="display:inline">
						<input type="hidden" name="usun_id" value="<?php echo $r['id_egzemplarza']; ?>">
						<button onclick="return confirm('Usunąć egzemplarz?')">Usuń</button>
					</form>
				</td>
			</tr>
		<?php } ?>
		</table>


		</body>
	</html>
