<?php
include_once 'config.php';

if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(isset($_SESSION['lastPatient'])) {
    echo "<p style='color:green;'>Last booked patient: " .
    htmlspecialchars($_SESSION['lastPatient']) . "</p>";
}
?>

<section class="page">

    <h2>Book on Behalf of Patient</h2>

    <p class="error">* All fields are required</p>

    <form action="behalf_process.php" method="POST">

        <div class="form-group">
            <label>Patient Name</label>
            <input type="text" name="behalfName"
                   placeholder="Enter patient name" required>
        </div>

        <div class="form-group">
            <label>Department</label>
            <select name="behalfDepartment" required>
                <option value="">Select Department</option>
                <?php foreach($departments as $dept) { ?>
                    <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select Doctor</label>
            <select name="behalfDoctor" required>
                <option value="">Select Doctor</option>
                <?php foreach($doctors as $doc) { ?>
                    <option value="<?php echo $doc; ?>"><?php echo $doc; ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Appointment Date</label>
            <input type="date" name="behalfDate"
                   min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="form-group">
            <label>Appointment Time</label>
            <select name="behalfTime" required>
                <option value="">Select Time</option>
                <?php foreach($times as $t) { ?>
                    <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                <?php } ?>
            </select>
        </div>

        <button type="submit" name="bookAppointment">
            Book Appointment
        </button>

    </form>

</section>
