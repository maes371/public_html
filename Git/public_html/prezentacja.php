// Stanislaw Warchol

<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
	// echo mysqli_query($conn,"UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id=".$_POST['druzyna_id'].", druzyna_id=".$_POST['druzyna_id']." WHERE gracz_id=".$_POST['gracz_id'].";");
	
		if (isset($_POST['gracz_id'])) 
	{
		mysqli_query($conn, "UPDATE gracze SET imie='" . $_POST['imie'] . "', nazwisko='" . $_POST['nazwisko'] . "', druzyna_id=" . $_POST['druzyna_id'] . " WHERE gracz_id=" . $_POST['gracz_id'])";");
		
		mysqli_query($conn, "UPDATE	druzyny SET liczba_graczy=liczba_graczy+1 WHERE druzyna_id=".$POST['druzyna_id'].";");
		
		mysqli_query($conn, "UPDATE	druzyny SET liczba_graczy=liczba_graczy+1 WHERE druzyna_id=".$POST['druzyna_id'].";");
	}


	if (isset($_GET['potwierdz'])) 
	{
		mysqli_query($conn, "DELETE FROM gracze WHERE gracz_id=" . intval($_GET['potwierdz']));
	}

	
?>

<!DOCTYPE html>


<html>
	<head>
		<title> Prezentacja graczy </title>
	</head>
	<body>
		<?php
			$result=mysqli_query($conn, "SELECT * FROM gracze JOIN druzyny ON gracze.druzyna_id=druzyny.druzyna_id;");
			echo '<table border=1>';
			while($row=mysqli_fetch_array($result))
			{
				if (isset($_GET['usun']) && ($_GET['usun'] == $row['gracz_id'])) {
					echo '<tr style="background-color:red">';
				} else {
					echo '<tr>';
				}
				echo '<td>'.$row['imie'].'</td>';
				echo '<td>'.$row['nazwisko'].'</td>';
				echo '<td>'.$row['gracz_id'].'</td>';
				echo '<td>'.$row['druzyna_id'].'</td>';
				echo '<td>'.$row['numer'].'</td>';
								
				if(isset($_GET['usun'])&&($_GET['usun']==$row['gracz_id']))  
					echo '<td><a href="prezentacja.php?potwierdz='.$row['gracz_id'].'">potwierdz</a></td>';
				else 
					echo '<td><a href="prezentacja.php?usun='.$row['gracz_id'].'">usun</a></td>';
				echo '</tr>';
				echo '<td><a href="zmien.php?gracz_id='.$row['gracz_id'].'">zmien</a></td>';
				echo '</tr>';
</body>

			}
			echo '</table>';
		?>
	</body>
</html>