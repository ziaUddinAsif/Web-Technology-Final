<?php
include_once 'config.php';

// Counts for today
$waiting = 0;
$consult = 0;
$done = 0;

$countResult = $conn->query("SELECT status, COUNT(*) AS total FROM walkin_patients
                             WHERE DATE(createdAt) = CURDATE() GROUP BY status");

while($c = $countResult->fetch_assoc()) {
    if($c['status'] == 'Waiting') { $waiting = $c['total']; }
    elseif($c['status'] == 'In Consultation') { $consult = $c['total']; }
    elseif($c['status'] == 'Completed') { $done = $c['total']; }
}

// Today's patients
$queue = $conn->query("SELECT * FROM walkin_patients
                       WHERE DATE(createdAt) = CURDATE() ORDER BY id ASC");

// Message after an action
$messages = [
    'called' => 'Patient called for consultation.',
    'done'   => 'Patient marked as completed.',
    'none'   => 'No waiting patients.'
];
$msg = $_GET['msg'] ?? '';
?>

<section class="page">

    <h2>Live Queue</h2>

    <p class="info">Waiting: <?php echo $waiting; ?> |
       In Consultation: <?php echo $consult; ?> |
       Completed: <?php echo $done; ?></p>

    <form action="queue_process.php" method="POST">
        <button type="submit" name="callNext">Call Next Patient</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Token</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        <?php if($queue->num_rows == 0) { ?>
            <tr>
                <td colspan="5">No patients registered today.</td>
            </tr>
        <?php } ?>

        <?php while($row = $queue->fetch_assoc()) { ?>
            <tr>
                <td><?php echo "A-" . (100 + $row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['patientName']); ?></td>
                <td><?php echo htmlspecialchars($row['doctor']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
                <td>
                <?php if($row['status'] == 'Waiting') { ?>
                    <form action="queue_process.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="callPatient" class="btn-green">Call</button>
                    </form>
                <?php } elseif($row['status'] == 'In Consultation') { ?>
                    <form action="queue_process.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="finishPatient" class="btn-red">Mark Done</button>
                    </form>
                <?php } else { echo "-"; } ?>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <p class="result"><?php echo $messages[$msg] ?? ''; ?></p>

</section>
