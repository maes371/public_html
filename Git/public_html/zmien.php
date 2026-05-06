// Stanislaw Warchol

<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
?>

<html>
	<head>
		<title> Edycja danych gracza </title>
	</head>
	<body>
		<?php
		$result=mysqli_query($conn,"SELECT * FROM gracze WHERE gracz_id=".$_GET['gracz_id'].";");
		
		$row=mysqli_fetch_array($result);
		
		echo '<form action="prezentacja.php" method="post">';
		echo 'Imie: <input name="imie" value="'.$row['imie'].'"><br>';
		echo 'Nazwisko: <input name="nazwisko" value="'.$row['nazwisko'].'"><br>';
		echo 'Druzyna: <input name="druzyna_id" value="'.$row['druzyna_id'].'"><br>';
		echo 'Numer: <input name="numer" value="'.$row['numer'].'"><br>';
		echo '<input type="hidden" name="id_gracza" value="'.$row['gracz_id'].'">';
		echo '<input type="hidden" name="poprzednia_druzyna_id" value="'.$row['druzyna_id'].'">';
		echo '<input type="submit" value="Usun gracza">';
		echo '</form>';
		?>
	</body>
</html>