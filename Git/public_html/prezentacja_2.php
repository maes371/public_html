// Stanislaw Warchol

<?php 	
	include 'autoryzacja.php';
	
	$conn=mysqli_connect($dbhost, $dbuser, $dbpass, $dbname)
	or die ("Blad polaczenia z baza ".mysqli_connect_error());
	
	// echo mysqli_query($conn,"UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id=".$_POST['druzyna_id'].", druzyna_id=".$_POST['druzyna_id']." WHERE gracz_id=".$_POST['gracz_id'].";");
	
	if(isset($_POST['gracz_id']))
	{
		mysqli_query($conn,"UPDATE gracze SET imie='".$_POST['imie']."', nazwisko='".$_POST['nazwisko']."', druzyna_id=".$_POST['druzyna_id'].", gracz_id=".$_POST['gracz_id']." WHERE gracz_id=".$_POST['gracz_id'].";");
	}
	if(isset($_GET['usun']))
	{	
		mysqli_query($conn,"DELETE FROM gracze WHERE gracz_id=".$_GET['usun']);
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
				echo '<tr';
				if(isset($_GET['usun']))
				if($_GET['usun']==$row['gracz_id']) echo' style="background-color:red"';
				echo '>';
				echo '<td>'.$row"Imie"['imie'].'</td>';
				echo '<td>'.$row['nazwisko'].'</td>';
				echo '<td>'.$row['gracz_id'].'</td>';
				echo '<td>'.$row['druzyna_id'].'</td>';
				echo '<td><a href="prezentacja_2.php?usun='.$row['gracz_id'].'">usun</a></td>';
				echo '<td><a href="zmien.php?gracz_id='.$row['gracz_id'].'">zmien</a></td>';
				echo '</tr>';
			}
			echo '</table>';
		?>
	</body>
</html>