<?php
// Database connection
include 'connection.php';

// Calculate total scores
$sql_update_totals = "UPDATE students_scores 
                      SET totalx = (englishx + mathx + chemistryx)";
if (!mysqli_query($conn, $sql_update_totals)) {
    die("Error updating totals: " . mysqli_error($conn));
}

// Generate class positions
$sql_fetch_totals = "SELECT id, totalx FROM students_scores ORDER BY totalx DESC";
$result = mysqli_query($conn, $sql_fetch_totals);

if (mysqli_num_rows($result) > 0) {
    $positions = [];
    $rank = 1;
    $prev_total = null;
    $skipped_positions = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        if ($prev_total !== null && $row['totalx'] < $prev_total) {
            $rank += $skipped_positions + 1;
            $skipped_positions = 0;
        } elseif ($prev_total !== null && $row['totalx'] == $prev_total) {
            $skipped_positions++;
        }

        $positions[$row['id']] = $rank;
        $prev_total = $row['totalx'];
    }

    // Update positions in the database
    foreach ($positions as $id => $position) {
        $sql_update_position = "UPDATE students_scores SET positionx = $position WHERE id = $id";
        if (!mysqli_query($conn, $sql_update_position)) {
            die("Error updating position for student ID $id: " . mysqli_error($conn));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Class Positions</title>
<style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
</style>
</head>
<body>
<h1>Student Scores and Positions</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>English</th>
<th>Math</th>
<th>Chemistry</th>
<th>Total</th>
<th>Position</th>
</tr>
<?php
        // Fetch and display results
        $sql_display = "SELECT * FROM students_scores ORDER BY totalx DESC, namex ASC";
        $display_result = mysqli_query($conn, $sql_display);

        if (mysqli_num_rows($display_result) > 0) {
            while ($row = mysqli_fetch_assoc($display_result)) {
                echo "<tr>
<td>{$row['id']}</td>
<td>{$row['namex']}</td>
<td>{$row['englishx']}</td>
<td>{$row['mathx']}</td>
<td>{$row['chemistryx']}</td>
<td>{$row['totalx']}</td>
<td>{$row['positionx']}</td>
</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No records found</td></tr>";
        }

        // Close connection
        mysqli_close($conn);
        ?>
</table>
</body>
</html>
