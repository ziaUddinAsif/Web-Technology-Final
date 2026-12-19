<?php
include_once 'config.php';
?>

<section class="page">

<h2>Walk-in Registration</h2>

<p class="error">* required fields</p>

<form id="walkinForm">

    <div class="form-group">
        <label>Full Name</label>

        <input type="text" name="walkName" placeholder="Enter patient name">

        <span class="error" id="walkNameError"></span>
    </div>

    <div class="form-group">
        <label>Age</label>

        <input type="text" name="walkAge" placeholder="Enter age">

        <span class="error" id="walkAgeError"></span>
    </div>

    <div class="form-group">
        <label>Mobile Number</label>

        <input type="text" name="walkMobile" placeholder="01XXXXXXXXX">

        <span class="error" id="walkMobileError"></span>
    </div>

    <div class="form-group">
        <label>Department</label>

        <select name="walkDepartment">
            <option value="">Select Department</option>
            <?php foreach($departments as $dept) { ?>
                <option value="<?php echo $dept; ?>"><?php echo $dept; ?></option>
            <?php } ?>
        </select>

        <span class="error" id="walkDepartmentError"></span>
    </div>

    <div class="form-group">
        <label>Select Doctor</label>

        <select name="walkDoctor">
            <option value="">Select Doctor</option>
            <?php foreach($doctors as $doc) { ?>
                <option value="<?php echo $doc; ?>"><?php echo $doc; ?></option>
            <?php } ?>
        </select>

        <span class="error" id="walkDoctorError"></span>
    </div>

    <div class="form-group">
        <label>Complaint</label>

        <textarea name="walkComplaint" rows="3"
        placeholder="Write a short complaint"></textarea>

        <span class="error" id="walkComplaintError"></span>
    </div>

    <button type="submit" name="registerPatient">
        Register Patient
    </button>

</form>

<p id="result" class="result"></p>

<script>
document.getElementById("walkinForm").addEventListener("submit", function(e) {

    e.preventDefault();

    // Clear old messages
    let errorSpans = document.querySelectorAll("#walkinForm span.error");
    for (let i = 0; i < errorSpans.length; i++) {
        errorSpans[i].textContent = "";
    }
    document.getElementById("result").textContent = "";

    let formData = new FormData(this);

    let xhr = new XMLHttpRequest();

    xhr.open("POST", "process.php", true);

    xhr.onload = function() {
        let data = JSON.parse(xhr.responseText);

        if (data.success) {

            // Go to the success page
            let params = new URLSearchParams(data.data);
            window.location.href = "success.php?type=walkin&" + params.toString();

        } else {

            // Show each field error
            if (data.errors) {
                for (let field in data.errors) {
                    document.getElementById(field + "Error").textContent = data.errors[field];
                }
            }

            document.getElementById("result").textContent = data.message;
        }
    };

    xhr.send(formData);
});
</script>

</section>
