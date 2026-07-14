<?php
include("./includes/connection.php");

$month = $_POST['month'];
$year  = $_POST['year'];

$selectedDate = date('Y-m-d', strtotime("01 $month $year"));

$sql = "
SELECT *
FROM trainee
WHERE '$selectedDate' >= trainee_joineddate
AND '$selectedDate' < DATE_ADD(trainee_joineddate, INTERVAL trainee_duration MONTH)
ORDER BY trainee_name
";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result))
{
?>
<tr>
    <td class="text-center">
        <input type="checkbox"
               class="trainee_checkbox"
               value="<?php echo $row['trainee_id']; ?>">
    </td>
    <td><?php echo htmlspecialchars($row['trainee_name']); ?></td>
</tr>
<?php
}
?>