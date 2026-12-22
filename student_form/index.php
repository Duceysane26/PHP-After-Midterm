<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-11">

                <!-- Registration Form -->
                <div class="card shadow mb-5">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h2 class="mb-0" id="formTitle">Student Registration Form</h2>
                    </div>

                    <div class="card-body">
                        <div id="alertMessage"></div>

                        <form id="studentForm">
                            <fieldset>
                                <legend class="text-primary mb-3">Personal Information</legend>
                                <input type="hidden" name="student_id" id="student_id">

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="first_name" name="first_name"
                                            placeholder="Enter first name">
                                        <div id="firstNameError" class="text-danger small"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="last_name" name="last_name"
                                            placeholder="Enter last name">
                                        <div id="lastNameError" class="text-danger small"></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label d-block">Gender <span
                                                class="text-danger">*</span></label>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="male" name="gender"
                                                value="Male">
                                            <label for="male" class="form-check-label">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" id="female" name="gender"
                                                value="Female">
                                            <label for="female" class="form-check-label">Female</label>
                                        </div>
                                        <div id="genderError" class="text-danger small"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="age" class="form-label">Age <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="age" name="age"
                                            placeholder="Enter age" min="1">
                                        <div id="ageError" class="text-danger small"></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="address" class="form-label">Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="address" name="address"
                                            placeholder="Enter address">
                                        <div id="addressError" class="text-danger small"></div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="class" class="form-label">Class <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="class" name="class">
                                            <option value="">Select Class</option>
                                            <option value="CA231">CA231</option>
                                            <option value="CA232">CA232</option>
                                            <option value="CA233">CA233</option>
                                            <option value="CA234">CA234</option>
                                            <option value="CA235">CA235</option>
                                            <option value="CA236">CA236</option>
                                            <option value="CA237">CA237</option>
                                        </select>
                                        <div id="classError" class="text-danger small"></div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="grade" class="form-label">Grade <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="grade" name="grade"
                                            placeholder="Enter grade" min="0" max="100" step="0.01">
                                        <div id="gradeError" class="text-danger small"></div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" id="submitBtn" class="btn btn-primary">Register</button>
                                    <button type="button" id="cancelBtn"
                                        class="btn btn-outline-secondary">Clear</button>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">Student Registration System</div>
                </div>

                <!-- Student Table -->
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center py-3">
                        <h3 class="mb-0">Registered Students</h3>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <input type="search" id="search" class="form-control"
                                placeholder="Search by ID, full name, address or class">
                        </div>

                        <div class="table-responsive">
                            <table id="studentTable"
                                class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Student ID</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Gender</th>
                                        <th>Age</th>
                                        <th>Address</th>
                                        <th>Class</th>
                                        <th>Grade</th>
                                        <th>Date Registered</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody><!-- AJAX data will appear here --></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted text-center" id="tableFooter">Student Information Table</div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {

            LoadStudents();
            let action = "create";

            // ---------- Show Alert ----------
            function showAlert(type, message) {
                $("#alertMessage").html(`
            <div class="alert alert-${type} alert-dismissible fade show">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>`);
            }

            // ---------- Reset Form ----------
            function resetForm() {
                $("#studentForm")[0].reset();
                $("#student_id").val("");
                action = "create";
                $("#formTitle").text("Student Registration Form");
                $("#submitBtn").prop("disabled", false).text("Register");
                $("#cancelBtn").text("Clear");
                $(".form-control, .form-select").removeClass("is-invalid");
                $(".text-danger.small").text("");
            }

            // ---------- Field Validation ----------
            function validateField(field, error, message, condition) {
                if (condition) {
                    $(error).text(message);
                    $(field).addClass("is-invalid");
                    return false;
                } else {
                    $(error).text("");
                    $(field).removeClass("is-invalid");
                    return true;
                }
            }

            $("#first_name").on("blur input", function () {
                validateField("#first_name", "#firstNameError", "First Name is required!", $(this).val().trim() === "");
            });

            $("#last_name").on("blur input", function () {
                validateField("#last_name", "#lastNameError", "Last Name is required!", $(this).val().trim() === "");
            });

            $("#age").on("blur input", function () {
                let age = Number($(this).val());
                validateField("#age", "#ageError", "Please enter a valid age!", $(this).val() === "" || !Number.isInteger(age) || age < 1);
            });

            $("#address").on("blur input", function () {
                validateField("#address", "#addressError", "Address is required!", $(this).val().trim() === "");
            });

            $("#class").on("change blur", function () {
                validateField("#class", "#classError", "Please select class!", $(this).val() === "");
            });

            $("#grade").on("blur input", function () {
                let grade = Number($(this).val());
                validateField("#grade", "#gradeError", "Grade must be between 0 and 100!", $(this).val() === "" || !Number.isFinite(grade) || grade < 0 || grade > 100);
            });

            $("input[name='gender']").on("change", function () {
                $("#genderError").text("");
            });

            // ---------- Validate Form ----------
            function validateForm() {
                let valid = true;

                $("#first_name").trigger("blur");
                $("#last_name").trigger("blur");
                $("#age").trigger("blur");
                $("#address").trigger("blur");
                $("#class").trigger("change");
                $("#grade").trigger("blur");

                if (!$("input[name='gender']:checked").val()) {
                    $("#genderError").text("Please select gender!");
                    valid = false;
                } else {
                    $("#genderError").text("");
                }

                if ($("#studentForm .is-invalid").length > 0) {
                    valid = false;
                }

                if (!valid) {
                    let firstInvalid = $("#studentForm .is-invalid").first();
                    if (firstInvalid.length > 0) {
                        $("html, body").animate({ scrollTop: firstInvalid.offset().top - 100 }, 400);
                    }
                }
                return valid;
            }

            // ---------- Submit Form ----------
            $("#studentForm").on("submit", function (event) {
                event.preventDefault();
                if (!validateForm()) return;

                $.ajax({
                    url: "students.php",
                    method: "POST",
                    data: $(this).serialize() + "&action=" + action,
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            showAlert("success", response.message);
                            resetForm();
                            LoadStudents();
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log("Status:", status);
                        console.log("Error:", error);
                        console.log("Response:", xhr.responseText);
                        showAlert("danger", "Request failed. Check the browser console and PHP response.");
                    }
                });
            });

            // ---------- Clear / Cancel ----------
            $("#cancelBtn").click(function () {
                resetForm();
            });

            // ---------- Read All Students ----------
            function LoadStudents() {
                $.ajax({
                    url: "students.php",
                    method: "POST",
                    data: { action: "readAll" },
                    dataType: "json",
                    success: function (response) {
                        let output = "";
                        if (response.status) {
                            response.data.forEach(function (item) {
                                output += `<tr>
                            <td>${item.student_id}</td>
                            <td>${escapeHtml(item.first_name)}</td>
                            <td>${escapeHtml(item.last_name)}</td>
                            <td>${escapeHtml(item.gender)}</td>
                            <td>${item.age}</td>
                            <td>${escapeHtml(item.address)}</td>
                            <td>${escapeHtml(item.class)}</td>
                            <td>${item.grade}</td>
                            <td>${escapeHtml(item.date_registered)}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <button class="btn btn-sm btn-warning edit" data-id="${item.student_id}">Edit</button>
                                    <button class="btn btn-sm btn-danger delete" data-id="${item.student_id}">Delete</button>
                                </div>
                            </td>
                        </tr>`;
                            });
                            $("#studentTable tbody").html(output);
                            $("#tableFooter").text("Total Students: " + response.data.length);
                        } else {
                            $("#studentTable tbody").html("");
                            $("#tableFooter").text("No Students Found");
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to load students!");
                    }
                });
            }

            // ---------- Escape HTML ----------
            function escapeHtml(value) {
                return $("<div>").text(value ?? "").html();
            }

            // ---------- Read One Student / Edit ----------
            $(document).on("click", ".edit", function () {
                let id = $(this).attr("data-id");

                $.ajax({
                    url: "students.php",
                    method: "POST",
                    data: { action: "read", student_id: id },
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            let data = response.data;
                            $("#student_id").val(data.student_id);
                            $("#first_name").val(data.first_name);
                            $("#last_name").val(data.last_name);
                            $("input[name='gender'][value='" + data.gender + "']").prop("checked", true);
                            $("#age").val(data.age);
                            $("#address").val(data.address);
                            $("#class").val(data.class);
                            $("#grade").val(data.grade);

                            action = "update";
                            $("#formTitle").text("Update Student Information");
                            $("#submitBtn").text("Update");
                            $("#cancelBtn").text("Cancel");
                            $("html, body").animate({ scrollTop: $(".card").first().offset().top }, 500);
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to get student information!");
                    }
                });
            });

            // ---------- Delete Student ----------
            $(document).on("click", ".delete", function () {
                let id = $(this).attr("data-id");
                let row = $(this).closest("tr");
                let fullName = row.find("td:eq(1)").text() + " " + row.find("td:eq(2)").text();

                if (!confirm("Are you sure you want to delete " + fullName + "?")) return;

                $.ajax({
                    url: "students.php",
                    method: "POST",
                    data: { action: "delete", student_id: id },
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            showAlert("success", response.message);
                            LoadStudents();
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to delete student!");
                    }
                });
            });

            // ---------- Search Students ----------
            $("#search").on("keyup", function () {
                let value = $(this).val().toLowerCase().trim();
                $("#studentTable tbody tr").filter(function () {
                    let studentId = $(this).find("td:eq(0)").text().toLowerCase();
                    let firstName = $(this).find("td:eq(1)").text().toLowerCase();
                    let lastName = $(this).find("td:eq(2)").text().toLowerCase();
                    let fullName = firstName + " " + lastName;
                    let address = $(this).find("td:eq(5)").text().toLowerCase();
                    let studentClass = $(this).find("td:eq(6)").text().toLowerCase();

                    $(this).toggle(
                        studentId.includes(value) ||
                        fullName.includes(value) ||
                        address.includes(value) ||
                        studentClass.includes(value)
                    );
                });
            });

        });
    </script>
</body>

</html>