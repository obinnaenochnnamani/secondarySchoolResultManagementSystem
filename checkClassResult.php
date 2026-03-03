<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}

$currentTerm= $_SESSION['currentTerm'];
$currentYear= $_SESSION['currentYear'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $idMainClass = $_GET['id'];

    include 'connection.php';

    // Calculate class positions
    $sql_fetch_totals = "SELECT s_id, over_all_total, average_score FROM positioning WHERE class_id=$idMainClass AND current_term='$currentTerm' AND current_year='$currentYear' ORDER BY average_score DESC";
    $result = mysqli_query($conn, $sql_fetch_totals);

    if (mysqli_num_rows($result) > 0) {
        $positions = [];
        $rank = 1;
        $prev_total = null;
        $skipped_positions = 0;

        while ($row = mysqli_fetch_assoc($result)) {
            if ($prev_total !== null && $row['average_score'] < $prev_total) {
                $rank += $skipped_positions + 1;
                $skipped_positions = 0;
            } elseif ($prev_total !== null && $row['average_score'] == $prev_total) {
                $skipped_positions++;
            }

            $positions[$row['s_id']] = $rank;
            $prev_total = $row['average_score'];
        }

        // Update positions in the database
        foreach ($positions as $id => $position) {
            $sql_update_position = "UPDATE positioning SET class_position = $position WHERE s_id= $id AND class_id= $idMainClass AND current_term='$currentTerm' AND current_year='$currentYear'";
            if (!mysqli_query($conn, $sql_update_position)) {
                die("Error updating position for class ID $id: " . mysqli_error($conn));
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Class Result</title>
<style>
body {
    font-family: Arial, Helvetica, sans-serif;
    background-color: #f5f7ff;
    margin: 0;
    padding: 0;
}
h1 {
    color: #0057ff;
    text-align: center;
    margin: 20px 0;
}
.table-container {
    width: 95%;
    margin: 0 auto 50px auto;
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow-x: auto;
}
table {
    border-collapse: collapse;
    width: 100%;
}
th, td {
    border: 1px solid #dddddd;
    padding: 10px;
    text-align: center;
    font-size: 12pt;
}
th {
    background-color: #0057ff;
    color: white;
}
tr:nth-child(even) {
    background-color: #f3f3f3;
}
tr:hover {
    background-color: #555;
    color: white;
}
.printStyle {
    padding: 5px 15px;
    border-radius: 5px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}
.printStyle:hover {
    background-color: #218838;
    color: white;
}
</style>
</head>
<body>



<h1>Student Scores and Class Positions</h1>

<div class="table-container">
<?php
include 'connection.php';

$sql_display = "SELECT student_table.s_id, student_table.s_fname, student_table.s_sname, student_table.s_oname, student_table.s_gender, positioning.current_term, positioning.current_year, positioning.over_all_total, positioning.average_score, positioning.class_position
FROM student_table 
INNER JOIN positioning ON student_table.s_id = positioning.s_id
WHERE positioning.class_id=$idMainClass AND student_table.s_exam_session='$currentYear' AND positioning.current_term='$currentTerm'
ORDER BY positioning.over_all_total DESC, positioning.s_id ASC";

$display_result = mysqli_query($conn, $sql_display);
?>

<table>
<tr>
<th>STUDENT ID</th>
<th>FIRST NAME</th>
<th>SURNAME</th>
<th>OTHER NAME</th>
<th>GENDER</th>
<th>TERM</th>
<th>SESSION</th>
<th>TOTAL SCORE</th>
<th>CLASS AVERAGE</th>
<th>POSITION</th>
<th>PRINT RESULT</th>
</tr>

<?php
if (mysqli_num_rows($display_result) > 0) {
    while ($row = mysqli_fetch_assoc($display_result)) {
        echo "<tr>
        <td>{$row['s_id']}</td>
        <td>{$row['s_fname']}</td>
        <td>{$row['s_sname']}</td>
        <td>{$row['s_oname']}</td>
        <td>{$row['s_gender']}</td>
        <td>{$row['current_term']}</td>
        <td>{$row['current_year']}</td>
        <td>{$row['over_all_total']}</td>
        <td>{$row['average_score']}</td>
        <td>{$row['class_position']}</td>
        <td><a href='printResult.php?id={$row['s_id']}' class='printStyle'>Print</a></td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='11'>No records found</td></tr>";
}
mysqli_close($conn);
?>
</table>
</div>
</body>
</html>
