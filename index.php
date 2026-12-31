<?php 
require 'connect.php';
try {
  $sql = "INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (:festival_name, :days, :city_id)";
  
  $stmt = $pdo->prepare($sql);
  
  $stmt->bindParam(':festival_name', $festival_name, PDO::PARAM_STR);
  $stmt->bindParam(':days', $days, PDO::PARAM_INT);
  $stmt->bindParam(':city_id', $city_id, PDO::PARAM_INT);


  $festival_name = $_POST["festival_name"];
  $days = (int)$_POST['days'];
  $city_id = (int)$_POST['city_id'];
  $stmt->execute();
  
  header("Location: index.php");
  exit;
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$sql = "SELECT exam_festivals.festival_name, exam_festivals.days,exam_cities.city_name
FROM exam_festivals
INNER JOIN exam_cities 
ON exam_festivals.city_id=exam_cities.city_id";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$whats=$stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
	<title>index.php</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Festivals</h1>

<form action="index.php" method="post">

  <label for="festival_name">Festival_name:</label><br>
  <input type="text" id="festival_name" name="festival_name" required><br>

  <label for="days">Days:</label><br>
  <input type="number" id="days" name="days" required><br><br>

  <label for="city_id">City_id:</label><br>
  <input type="number" id="city_id" name="city_id" required><br><br>

  <button type="submit" >Submit</button>
</form> 


<table>
  <tr>
    <th>festival_name</th>
    <th>days</th>
    <th>city_name</th>
  </tr>
  <?php foreach( $whats as $what) {?>
  <tr>
    <td><?php echo htmlspecialchars($what['festival_name'])?></td>
    <td><?php echo htmlspecialchars($what['days'])?></td>
    <td><?php echo htmlspecialchars($what['city_name'])?></td>
  </tr>
<?php }?>
  
</table>

</body>
</html>
