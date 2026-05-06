<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
?>

<!DOCTYPE html>

<html>
	<head>
		<title> Stanislaw Warchol, zadanie 1, grupa 2 </title>
	</head>
	<body>	
	
	<table border="1" cellpadding="6" cellspacing="0">
	<th>ID czytelnika</th>
	<th>Imie</th>
	<th>Nazwisko</th>
	<th>Email</th>
		
		<?php
		
		
			
			$result=mysqli_query($conn, "SELECT * FROM kolokwium_2_czytelnicy ORDER BY nazwisko DESC;");
				echo '<table border="1" cellpadding="6" cellspacing="0">';
				while($row=mysqli_fetch_array($result))
				{
				echo '<tr>';
				echo '<td>'.$row['id_czytelnika'].'</td>';
				echo '<td>'.$row['imie'].'</td>';
				echo '<td>'.$row['nazwisko'].'</td>';
				echo '<td>'.$row['email'].'</td>';
				echo '</tr>';
				}
				echo '</table>';
				
		?>
				
	<table border="1" cellpadding="6" cellspacing="0">
		<th>ID ksiazki</th>
		<th>Tytul</th>
		<th>Autor</th>
		<th>Wydawnictwo</th>

		<?php		
				$result=mysqli_query($conn, "SELECT * FROM kolokwium_2_ksiazki ORDER BY tytul DESC;");
				echo '<table border="1" cellpadding="6" cellspacing="0">';
				while($row=mysqli_fetch_array($result))
				{
				echo '<tr>';
				echo '<td>'.$row['id_ksiazki'].'</td>';
				echo '<td>'.$row['tytul'].'</td>';
				echo '<td>'.$row['autor'].'</td>';
				echo '<td>'.$row['wydawnictwo'].'</td>';
				echo '</tr>';
				}
				echo '</table>';
				
		?>

	</body>
</html>