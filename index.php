<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HealthCare Portal - Main Menu</title>
<style>
*{box-sizing:border-box}
body{margin:0;
font-family:Arial,sans-serif;
background:#f3f6fa;
color:#243447}
header{background:#174c72;
color:#fff;
text-align:center;
padding:28px 15px}
main{max-width:900px;
margin:40px auto;
padding:20px}
.grid{display:grid;
grid-template-columns:repeat(auto-fit,minmax(210px,1fr));
gap:18px}
a.card{display:block;
background:#fff;
border-radius:10px;
padding:28px 20px;
text-align:center;
text-decoration:none;
color:#174c72;
box-shadow:0 3px 12px #0001;
border:1px solid #e1e8ef}
a.card:hover{transform:translateY(-3px);
box-shadow:0 7px 18px #0002}
h2{margin-top:0}
p{color:#586777}
</style></head><body>
<header><h1>HealthCare Portal</h1><p style="color:#fff">Select your portal to continue</p></header>
<main><div class="grid">
<a class="card" href="patient/index.php"><h2>Patient Portal</h2><p>Patient profile and appointment booking</p></a>
<a class="card" href="doctor/index.php"><h2>Doctor Portal</h2><p>Schedule, availability, patient history and prescriptions</p></a>
<a class="card" href="receptionist/index.php"><h2>Receptionist Portal</h2><p>Walk-in registration and live queue</p></a>
<a class="card" href="admin/index.php"><h2>Admin Portal</h2><p>Staff, departments and user management</p></a>
</div></main></body></html>