<?php
require "connect.php";
$sql = "SELECT * FROM exam_pets";

$result = $conn->query($sql);

$exam_pets = $result->fetchAll()
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Pet Exam</title>
</head>
<body>
	<h2>Pet Exam</h2>
<form>
	<label for="pet">Choose a pet:</label>
<select id="pet" name="pet">
  <option value="dog">Dog</option>
  <option value="cat">Cat</option>
  <option value="fish">Fish</option>
  <option value="horse">Horse</option>
</select>
<input type="submit">
</form>
<h2>Book List</h2>

    

    <table border="2">
        <tr>
            <th>petName</th>
            <th>species</th>
        </tr>
<?php
        foreach ($exam_pets as $row) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['petName']) . "</td>";
            echo "<td>" . htmlspecialchars($row['species']) . "</td>";
            echo "</tr>";
        }
        ?>
</body>
</html>