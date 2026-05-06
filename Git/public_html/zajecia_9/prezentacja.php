<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
	// echo mysqli_query($conn,"UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id=".$_POST['druzyna_id'].", numer=".$_POST['numer']." WHERE gracz_id=".$_POST['gracz_id'].";");
	
	if(isset($_POST['gracz_id']))
	
	{	
		$blad=0;
		mysqli_query($conn,"BEGIN;");
		
		mysqli_query($conn,  "UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id='".$_POST['druzyna_id']."', numer='".$_POST['numer']."' WHERE gracz_id=".$_POST['gracz_id'].";");
		
		mysqli_query($conn,"UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id=".$_POST['druzyna_id'].", numer=".$_POST['numer']." WHERE gracz_id=".$_POST['gracz_id'].";");
		
		mysqli_query($conn, "UPDATE	druzyny SET liczba_graczy=liczba_graczy+1 WHERE druzyna_id=".$_POST['druzyna_id'].";");
		
		mysqli_query($conn, "UPDATE	druzyny SET liczba_graczy=liczba_graczy-1 WHERE druzyna_id=".$_POST['poprzednia_druzyna_id'].";");
		
	}	
?>


<!DOCTYPE html>

<html>
	<head>
		<title> Prezentacja graczy </title>
	</head>
	<body>
		<?php
			$result=mysqli_query($conn, "SELECT * FROM gracze;");
			echo '<table border=1>';
			while($row=mysqli_fetch_array($result))
			{
				echo '<tr>';
				echo '<td>'.$row['imie'].'</td>';
				echo '<td>'.$row['nazwisko'].'</td>';
				echo '<td>'.$row['gracz_id'].'</td>';
				echo '<td>'.$row['numer'].'</td>';
				echo '<td><a href="zmien.php?gracz_id='.$row['gracz_id'].'">zmien</a></td>';
				echo '</tr>';
			}
			echo '</table>';
			
			$result=mysqli_query($conn,"SELECT * FROM druzyny;");
			echo '<table border=1>';
			while($row=mysqli_fetch_array($result))
			{
				echo '<tr>';
				echo '<td>'.$row['druzyna_id'].'</td>';
				echo '<td>'.$row['nazwa'].'</td>';
				echo '<td>'.$row['liczba_graczy'].'</td>';
				echo '</tr>';
			}
			echo '</table>';
		?>
	</body>
</html>