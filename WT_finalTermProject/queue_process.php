<?php
include 'config.php';

// Call one patient
if(isset($_POST['callPatient'])) {

    $id = (int)($_POST['id'] ?? 0);

    $stmt = $conn->prepare("UPDATE walkin_patients SET status = 'In Consultation'
                            WHERE id = ? AND status = 'Waiting'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?page=queue&msg=called");
    exit();
}

// Call the next waiting patient
if(isset($_POST['callNext'])) {

    $result = $conn->query("SELECT id FROM walkin_patients
                            WHERE status = 'Waiting' AND DATE(createdAt) = CURDATE()
                            ORDER BY id ASC LIMIT 1");
    $row = $result->fetch_assoc();

    if($row) {
        $id = (int)$row['id'];

        $stmt = $conn->prepare("UPDATE walkin_patients SET status = 'In Consultation'
                                WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?page=queue&msg=called");
    }
    else {
        header("Location: index.php?page=queue&msg=none");
    }
    exit();
}

// Mark patient as done
if(isset($_POST['finishPatient'])) {

    $id = (int)($_POST['id'] ?? 0);

    $stmt = $conn->prepare("UPDATE walkin_patients SET status = 'Completed'
                            WHERE id = ? AND status = 'In Consultation'");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php?page=queue&msg=done");
    exit();
}

header("Location: index.php?page=queue");
exit();

?>
