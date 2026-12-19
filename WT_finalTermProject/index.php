<?php
session_start();
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }

// Flash data from process.php (shown once)
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];
$active = $_SESSION['active_page'] ?? 'queue';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['active_page']);

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function old($k) { global $old; return e($old[$k] ?? ''); }
function err($k) { global $errors; return e($errors[$k] ?? ''); }
function sel($k, $v) { global $old; return (($old[$k] ?? '') === $v) ? 'selected' : ''; }
function show($page) { global $active; return $active === $page ? '' : 'style="display:none;"'; }
function act($page) { global $active; return $active === $page ? 'active' : ''; }

$departments = ['Cardiology', 'Neurology', 'Medicine', 'Orthopedics'];
$doctors     = ['Dr. Sarah Ahmed', 'Dr. Hasan Karim', 'Dr. Nadia Islam'];
$times       = ['10:00 AM', '11:00 AM', '12:00 PM', '03:00 PM'];

function options($list, $field) {
    $html = '';
    foreach ($list as $item) {
        $html .= '<option value="' . e($item) . '" ' . sel($field, $item) . '>' . e($item) . '</option>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Receptionist Portal - HealthCare</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <header class="header">
       <h2>HealthCare - Receptionist  Portal</h2>
       <p>Welcome to the front desk</p>
   </header>
   <div class="container">
       <nav class="menu">
           <button type="button" class="<?= act('queue') ?>" onclick="showPage('queue', this)">Live Queue</button>
           <button type="button" class="<?= act('walkin') ?>" onclick="showPage('walkin', this)">Walk-in Register</button>
           <button type="button" class="<?= act('behalf') ?>" onclick="showPage('behalf', this)">Book on Behalf</button>
       </nav>

       <!-- Live Queue -->
       <section id="queue" class="page" <?= show('queue') ?>>
           <h2>Live Queue</h2>
           <p class="info">Waiting: <span id="waitingCount">2</span> |
              In Consultation: <span id="consultCount">1</span> |
              Completed: <span id="doneCount">0</span></p>
           <button type="button" onclick="callNext()">Call Next Patient</button>
           <table>
               <thead>
                   <tr><th>Token</th><th>Patient</th><th>Doctor</th><th>Status</th><th>Action</th></tr>
               </thead>
               <tbody id="queueList">
                   <tr>
                       <td>A-101</td><td>Robert Fox</td><td>Dr. Sarah Ahmed</td><td>In Consultation</td>
                       <td><button type="button" class="cancel-btn" onclick="finishPatient(this)">Mark Done</button></td>
                   </tr>
                   <tr>
                       <td>A-102</td><td>Linda Martinez</td><td>Dr. Hasan Karim</td><td>Waiting</td>
                       <td><button type="button" onclick="callPatient(this)">Call</button></td>
                   </tr>
                   <tr>
                       <td>A-103</td><td>Nina Ahmed</td><td>Dr. Nadia Islam</td><td>Waiting</td>
                       <td><button type="button" onclick="callPatient(this)">Call</button></td>
                   </tr>
               </tbody>
           </table>
           <p id="queueMessage" class="result"></p>
       </section>

       <!-- Walk-in Register -->
       <section id="walkin" class="page" <?= show('walkin') ?>>
           <h2>Walk-in Registration</h2>
           <form id="walkinForm" action="process.php" method="post" novalidate>
               <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
               <input type="hidden" name="form_type" value="walkin">
               <div class="form-group">
                   <label for="walkName">Full Name</label>
                   <input type="text" id="walkName" name="walkName" placeholder="Enter patient name" maxlength="60" value="<?= old('walkName') ?>">
                   <span class="error" id="walkNameError"><?= err('walkName') ?></span>
               </div>
               <div class="form-group">
                   <label for="walkAge">Age</label>
                   <input type="text" id="walkAge" name="walkAge" placeholder="Enter age" maxlength="3" inputmode="numeric" value="<?= old('walkAge') ?>">
                   <span class="error" id="walkAgeError"><?= err('walkAge') ?></span>
               </div>
               <div class="form-group">
                   <label for="walkMobile">Mobile Number</label>
                   <input type="text" id="walkMobile" name="walkMobile" placeholder="01XXXXXXXXX" maxlength="11" inputmode="numeric" value="<?= old('walkMobile') ?>">
                   <span class="error" id="walkMobileError"><?= err('walkMobile') ?></span>
               </div>
               <div class="form-group">
                   <label for="walkDepartment">Department</label>
                   <select id="walkDepartment" name="walkDepartment">
                       <option value="">Select Department</option>
                       <?= options($departments, 'walkDepartment') ?>
                   </select>
                   <span class="error" id="walkDepartmentError"><?= err('walkDepartment') ?></span>
               </div>
               <div class="form-group">
                   <label for="walkDoctor">Select Doctor</label>
                   <select id="walkDoctor" name="walkDoctor">
                       <option value="">Select Doctor</option>
                       <?= options($doctors, 'walkDoctor') ?>
                   </select>
                   <span class="error" id="walkDoctorError"><?= err('walkDoctor') ?></span>
               </div>
               <div class="form-group">
                   <label for="walkComplaint">Complaint</label>
                   <textarea id="walkComplaint" name="walkComplaint" rows="3" maxlength="300" placeholder="Write a short complaint"><?= old('walkComplaint') ?></textarea>
                   <span class="error" id="walkComplaintError"><?= err('walkComplaint') ?></span>
               </div>
               <button type="submit">Register Patient</button>
           </form>
           <p id="walkinResult" class="result"></p>
       </section>

       <!-- Book on Behalf -->
       <section id="behalf" class="page" <?= show('behalf') ?>>
           <h2>Book on Behalf of Patient</h2>
           <form id="behalfForm" action="process.php" method="post" novalidate>
               <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
               <input type="hidden" name="form_type" value="behalf">
               <div class="form-group">
                   <label for="behalfName">Patient Name</label>
                   <input type="text" id="behalfName" name="behalfName" placeholder="Enter patient name" maxlength="60" value="<?= old('behalfName') ?>">
                   <span class="error" id="behalfNameError"><?= err('behalfName') ?></span>
               </div>
               <div class="form-group">
                   <label for="behalfDepartment">Department</label>
                   <select id="behalfDepartment" name="behalfDepartment">
                       <option value="">Select Department</option>
                       <?= options($departments, 'behalfDepartment') ?>
                   </select>
                   <span class="error" id="behalfDepartmentError"><?= err('behalfDepartment') ?></span>
               </div>
               <div class="form-group">
                   <label for="behalfDoctor">Select Doctor</label>
                   <select id="behalfDoctor" name="behalfDoctor">
                       <option value="">Select Doctor</option>
                       <?= options($doctors, 'behalfDoctor') ?>
                   </select>
                   <span class="error" id="behalfDoctorError"><?= err('behalfDoctor') ?></span>
               </div>
               <div class="form-group">
                   <label for="behalfDate">Appointment Date</label>
                   <input type="date" id="behalfDate" name="behalfDate" min="<?= date('Y-m-d') ?>" value="<?= old('behalfDate') ?>">
                   <span class="error" id="behalfDateError"><?= err('behalfDate') ?></span>
               </div>
               <div class="form-group">
                   <label for="behalfTime">Appointment Time</label>
                   <select id="behalfTime" name="behalfTime">
                       <option value="">Select Time</option>
                       <?= options($times, 'behalfTime') ?>
                   </select>
                   <span class="error" id="behalfTimeError"><?= err('behalfTime') ?></span>
               </div>
               <button type="submit">Book Appointment</button>
           </form>
           <p id="behalfResult" class="result"></p>
       </section>
   </div>
   <script src="script.js"></script>
</body>
</html>