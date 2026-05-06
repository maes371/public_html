

<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
	if(isset($_POST['id_ksiazki']))
		mysqli_query($conn,"UPDATE kolokwium_2_ksiazki SET tytul='".$_POST['tytul']."', autor='".$_POST['autor']."', wydawnictwo=".$_POST['wydawnictwo']." WHERE id_ksiazki=".$_POST['id_ksiazki'].";");
?>

<html>
	<head>
		<title> Stanislaw Warchol, zadanie 3, grupa 2 </title>
	</head>
	<body>
		<?php
			$result=mysqli_query($conn, "SELECT * FROM kolokwium_2_ksiazki;");
			echo '<table border="1" cellpadding="6" cellspacing="0">';
			while($row=mysqli_fetch_array($result))
			{
				echo '<tr>';
				echo '<td>'.$row['id_ksiazki'].'</td>';
				echo '<td>'.$row['tytul'].'</td>';
				echo '<td>'.$row['autor'].'</td>';
				echo '<td>'.$row['wydawnictwo'].'</td>';
				echo '<td><a href="zmien.php?id_ksiazki'=.$row['id_ksiazki'].'">zmien</a></td>';
				echo '</tr>';
			}
			echo '</table>';
		?>
	</body>
</html>