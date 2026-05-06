<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
	if (!empty($_POST)) {
	$imie = $_POST["imie"];
	$nazwisko = $_POST["nazwisko"];
	$czytelnik_id["id_czytelnika"];
	$email = $_POST["email"];

	if ($czytelnik_id === "") $czytelnik_id = "NULL";

	$sql = "INSERT INTO kolokwium_2_czytelnicy (imie, nazwisko, id_czytelnika, email)
	VALUES ('$imie', '$nazwisko', $id_czytelnika, $email)";
	mysqli_query($conn, $sql);

	$result = mysqli_query($conn, "SELECT LAST_INSERT_ID() AS id");
	$row = mysqli_fetch_assoc($result);
	}
	
?>

<!DOCTYPE html>

<html>
	<head>
		<title> Stanislaw Warchol, zadanie 2, grupa 2 </title>
	</head>
	<body>	
	
		<form method="post">
			Imie: <input name="imie"><br><br>
			Nazwisko: <input name="nazwisko"><br><br>
			ID czytelnika: <input name="id_czytelnika"><br><br>
			Email: <input type="email" name="email" ><br><br>
			<input type="submit" value="Dodaj">
		</form>
	
		<?php
				
			$result=mysqli_query($conn, "SELECT * FROM kolokwium_2_czytelnicy;");
				echo '<table border="1" cellpadding="6" cellspacing="0">';
				while($row=mysqli_fetch_array($result))
				{
				echo '<tr>';
				echo '<td>'.$row['id_czytelnika'].'</td>';
				echo '<td>'.$row['imie'].'</td>';
				echo '<td>'.$row['nazwisko'].'</td>';
				echo '<td>'.$row['email'].'</td>';
				echo '<tr>';
				}
				echo '</table>';
		?>
	</body>
</html>