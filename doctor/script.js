// ===== Helper functions =====

// Make text safe before putting it inside HTML
function escapeHtml(text) {
    let div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}

// Show error message
function showError(input, errorId, message) {
    if (input) {
        input.classList.add("errorBorder");
        input.classList.remove("successBorder");
    }

    let errorBox = document.getElementById(errorId);
    if (errorBox) {
        errorBox.textContent = message;
    }
}

// Show green border for valid input
function showSuccess(input) {
    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
}

// Clear error messages and borders
function clearErrors(formId) {
    let form = document.getElementById(formId);
    let errors = form.querySelectorAll(".error");

    errors.forEach(function(item) {
        item.innerHTML = "";
    });

    let fields = form.querySelectorAll("input, select, textarea");
    fields.forEach(function(field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
}

// Send a form to PHP with AJAX (XMLHttpRequest) and read the JSON answer
function sendForm(form, url, resultId, onSuccess) {
    let resultBox = document.getElementById(resultId);
    resultBox.className = "result";
    resultBox.textContent = "";

    let xhr = new XMLHttpRequest();

    xhr.open("POST", url, true);

    xhr.onload = function() {
        let data;

        try {
            data = JSON.parse(xhr.responseText);
        } catch (error) {
            resultBox.className = "result failed";
            resultBox.textContent = "Server error. Please try again.";
            return;
        }

        if (data.success) {
            resultBox.className = "result";
            resultBox.textContent = data.message;

            if (onSuccess) {
                onSuccess(data);
            }
        } else {
            resultBox.className = "result failed";
            resultBox.textContent = data.message;

            // Show the server side validation errors under each field
            if (data.errors) {
                for (let key in data.errors) {
                    let input = form.querySelector('[name="' + key + '"]') ||
                                form.querySelector('[name="' + key + '[]"]');
                    showError(input, key + "Error", data.errors[key]);
                }
            }
        }
    };

    xhr.onerror = function() {
        resultBox.className = "result failed";
        resultBox.textContent = "Could not connect to the server.";
    };

    xhr.send(new FormData(form));
}


// ===== Doctor profile =====
const profileForm = document.getElementById("profileForm");

if (profileForm) {
    profileForm.addEventListener("submit", function(event) {
        event.preventDefault();
        clearErrors("profileForm");

        let name = document.getElementById("doctorName");
        let email = document.getElementById("doctorEmail");
        let mobile = document.getElementById("doctorMobile");
        let specialization = document.getElementById("specialization");

        let valid = true;

        if (name.value.trim() === "") {
            showError(name, "doctorNameError", "Doctor name is required.");
            valid = false;
        } else if (!/^[A-Za-z. ]+$/.test(name.value.trim())) {
            showError(name, "doctorNameError", "Only letters, dots and spaces are allowed.");
            valid = false;
        } else if (name.value.trim().length < 3) {
            showError(name, "doctorNameError", "Name must be at least 3 characters.");
            valid = false;
        } else {
            showSuccess(name);
        }

        if (email.value.trim() === "") {
            showError(email, "doctorEmailError", "Email is required.");
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            showError(email, "doctorEmailError", "Enter a valid email address.");
            valid = false;
        } else {
            showSuccess(email);
        }

        if (!/^01[3-9][0-9]{8}$/.test(mobile.value.trim())) {
            showError(mobile, "doctorMobileError", "Enter an 11 digit mobile number starting with 013-019.");
            valid = false;
        } else {
            showSuccess(mobile);
        }

        if (specialization.value === "") {
            showError(specialization, "specializationError", "Please select a specialization.");
            valid = false;
        } else {
            showSuccess(specialization);
        }

        if (valid) {
            sendForm(profileForm, "process_profile.php", "profileResult", function(data) {
                // Update the welcome name in the header without reloading
                document.getElementById("welcomeName").textContent = data.doctorName;
            });
        }
    });
}


// ===== Manage availability =====
const availabilityForm = document.getElementById("availabilityForm");

if (availabilityForm) {
    availabilityForm.addEventListener("submit", function(event) {
        event.preventDefault();
        clearErrors("availabilityForm");

        let days = availabilityForm.querySelectorAll('input[name="day[]"]:checked');
        let startTime = document.getElementById("startTime");
        let endTime = document.getElementById("endTime");

        let valid = true;

        if (days.length === 0) {
            document.getElementById("dayError").textContent = "Please select at least one available day.";
            valid = false;
        }

        if (startTime.value === "") {
            showError(startTime, "startTimeError", "Start time is required.");
            valid = false;
        } else {
            showSuccess(startTime);
        }

        if (endTime.value === "") {
            showError(endTime, "endTimeError", "End time is required.");
            valid = false;
        } else if (startTime.value !== "" && endTime.value <= startTime.value) {
            showError(endTime, "endTimeError", "End time must be later than start time.");
            valid = false;
        } else {
            showSuccess(endTime);
        }

        if (valid) {
            sendForm(availabilityForm, "process_availability.php", "availabilityResult", function(data) {
                document.getElementById("savedAvailability").textContent =
                    "Current availability: " + data.current;
            });
        }
    });
}


// ===== Search patient by name (live search) =====
const patientSearch = document.getElementById("patientSearch");

if (patientSearch) {
    patientSearch.addEventListener("input", function() {
        let searchValue = this.value.toLowerCase();
        let rows = document.querySelectorAll("#patientList tr");

        rows.forEach(function(row) {
            let patientName = row.cells[0].textContent.toLowerCase();

            if (patientName.includes(searchValue)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
}


// ===== View patient history (AJAX GET, JSON answer) =====
function viewHistory(id) {
    let box = document.getElementById("historyResult");
    box.innerHTML = "Loading...";

    let xhr = new XMLHttpRequest();

    xhr.open("GET", "history.php?id=" + encodeURIComponent(id), true);

    xhr.onload = function() {
        let data;

        try {
            data = JSON.parse(xhr.responseText);
        } catch (error) {
            box.innerHTML = "Server error. Please try again.";
            return;
        }

        if (!data.success) {
            box.textContent = data.message;
            return;
        }

        let html = "<h3>History of " + escapeHtml(data.patient.patientName) +
                   " (Age " + escapeHtml(String(data.patient.patientAge)) + ")</h3>";

        html += "<p><strong>Previous Appointments</strong></p>";
        html += "<table><thead><tr><th>Date</th><th>Department</th><th>Doctor</th><th>Reason</th><th>Status</th></tr></thead><tbody>";

        if (data.visits.length === 0) {
            html += "<tr><td colspan='5'>No previous appointments.</td></tr>";
        }

        data.visits.forEach(function(v) {
            html += "<tr><td>" + escapeHtml(v.appointmentDate) + "</td><td>" +
                    escapeHtml(v.department) + "</td><td>" +
                    escapeHtml(v.doctor) + "</td><td>" +
                    escapeHtml(v.reason) + "</td><td>" +
                    escapeHtml(v.status) + "</td></tr>";
        });

        html += "</tbody></table>";

        html += "<p><strong>Previous Prescriptions</strong></p>";
        html += "<table><thead><tr><th>Date</th><th>Diagnosis</th><th>Medicine</th><th>Dosage</th><th>Duration</th></tr></thead><tbody>";

        if (data.prescriptions.length === 0) {
            html += "<tr><td colspan='5'>No prescriptions yet.</td></tr>";
        }

        data.prescriptions.forEach(function(p) {
            html += "<tr><td>" + escapeHtml(p.createdAt.substring(0, 10)) + "</td><td>" +
                    escapeHtml(p.diagnosis) + "</td><td>" +
                    escapeHtml(p.medicine) + "</td><td>" +
                    escapeHtml(p.dosage) + "</td><td>" +
                    escapeHtml(p.duration) + "</td></tr>";
        });

        html += "</tbody></table>";

        box.innerHTML = html;
    };

    xhr.onerror = function() {
        box.innerHTML = "Could not connect to the server.";
    };

    xhr.send();
}


// ===== Prescription =====
const prescriptionForm = document.getElementById("prescriptionForm");

if (prescriptionForm) {
    prescriptionForm.addEventListener("submit", function(event) {
        event.preventDefault();
        clearErrors("prescriptionForm");

        let patient = document.getElementById("presPatient");
        let diagnosis = document.getElementById("diagnosis");
        let medicine = document.getElementById("medicine");
        let dosage = document.getElementById("dosage");
        let duration = document.getElementById("duration");

        let valid = true;

        if (patient.value === "") {
            showError(patient, "patientNameError", "Please select a patient.");
            valid = false;
        } else {
            showSuccess(patient);
        }

        if (diagnosis.value.trim() === "") {
            showError(diagnosis, "diagnosisError", "Diagnosis or notes are required.");
            valid = false;
        } else {
            showSuccess(diagnosis);
        }

        if (medicine.value.trim() === "") {
            showError(medicine, "medicineError", "Medicine name is required.");
            valid = false;
        } else {
            showSuccess(medicine);
        }

        if (dosage.value.trim() === "") {
            showError(dosage, "dosageError", "Dosage is required.");
            valid = false;
        } else {
            showSuccess(dosage);
        }

        if (duration.value.trim() === "") {
            showError(duration, "durationError", "Duration is required.");
            valid = false;
        } else {
            showSuccess(duration);
        }

        if (valid) {
            sendForm(prescriptionForm, "process_prescription.php", "prescriptionMessage", function(data) {
                let p = data.prescription;

                document.getElementById("prescriptionResult").innerHTML =
                    "<div class='prescription-box'>" +
                    "<p><strong>Patient:</strong> " + escapeHtml(p.patientName) + "</p>" +
                    "<p><strong>Diagnosis:</strong> " + escapeHtml(p.diagnosis) + "</p>" +
                    "<p><strong>Medicine:</strong> " + escapeHtml(p.medicine) + "</p>" +
                    "<p><strong>Dosage:</strong> " + escapeHtml(p.dosage) + "</p>" +
                    "<p><strong>Duration:</strong> " + escapeHtml(p.duration) + "</p>" +
                    "</div>";

                // Clear the form for the next prescription
                prescriptionForm.reset();
                clearErrors("prescriptionForm");
            });
        }
    });
}
