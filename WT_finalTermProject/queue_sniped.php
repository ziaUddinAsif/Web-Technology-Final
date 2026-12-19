<?php
/* STEP 1: Put this at the very TOP of index.php (before <!DOCTYPE html>) */
include "db.php";

$queue = $conn->query("SELECT * FROM walkin_patients ORDER BY id ASC");
$total = $queue->num_rows;
?>


<!-- STEP 2: Change the counts line in the Live Queue section to this -->
<p class="info">Waiting: <span id="waitingCount"><?php echo $total; ?></span> |
   In Consultation: <span id="consultCount">0</span> |
   Completed: <span id="doneCount">0</span></p>


<!-- STEP 3: Replace the whole <tbody id="queueList"> ... </tbody> with this -->
<tbody id="queueList">
<?php while ($row = $queue->fetch_assoc()) { ?>
    <tr>
        <td><?php echo "A-" . (100 + $row["id"]); ?></td>
        <td><?php echo htmlspecialchars($row["name"]); ?></td>
        <td><?php echo htmlspecialchars($row["doctor"]); ?></td>
        <td>Waiting</td>
        <td><button type="button" onclick="callPatient(this)">Call</button></td>
    </tr>
<?php } ?>
</tbody>

