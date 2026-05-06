<?php
require "autoryzacja.php";

// Stanislaw Warchol

	$conn = mysqli_connect("localhost", "root", "", "24_warchol");
	$nowy_id = null;

	if (!empty($_POST)) {
	$imie = $_POST["imie"];
	$nazwisko = $_POST["nazwisko"];
	$druzyna_id = $_POST["druzyna_id"];
	$numer = $_POST["numer"];

	if ($druzyna_id === "") $druzyna_id = "NULL";

	$sql = "INSERT INTO gracze (imie, nazwisko, druzyna_id, numer)
	VALUES ('$imie', '$nazwisko', $druzyna_id, $numer)";
	mysqli_query($conn, $sql);

	$result = mysqli_query($conn, "SELECT LAST_INSERT_ID() AS id");
	$row = mysqli_fetch_assoc($result);
	$nowy_id = $row["id"];
	}
?>

<!DOCTYPE html>
<html>
	<body>

		<form method="post">
			Imię: <input name="imie" required><br><br>
			Nazwisko: <input name="nazwisko" required><br><br>
			ID drużyny: <input type="number" name="druzyna_id"><br><br>
			Numer: <input type="number" name="numer" required><br><br>
			<input type="submit" value="Dodaj">
		</form>

	<hr>

		<table border="1">
		<tr>
		<th>ID</th><th>Imię</th><th>Nazwisko</th><th>Drużyna</th><th>Numer</th>
		</tr>

			<?php
				$res = mysqli_query($conn, "SELECT * FROM gracze");

				while ($row = mysqli_fetch_assoc($res)) {
				$style = ($row["gracz_id"] == $nowy_id) ? "style='background:yellow'" : "";
				echo "<tr $style>";
				echo "<td>".$row["gracz_id"]."</td>";
				echo "<td>".$row["imie"]."</td>";
				echo "<td>".$row["nazwisko"]."</td>";
				echo "<td>".$row["druzyna_id"]."</td>";
				echo "<td>".$row["numer"]."</td>";
				echo "</tr>";
				}
			?>

	</table>

	</body>
</html>