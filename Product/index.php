<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-11">
                <div class="card shadow mb-5">
                    <div class="card-header  text-black  py-3">
                        <h2 class="mb-0" id="formTitle">Product Management</h2>
                    </div>
                    <div class="card-body">
                        <div id="alertMessage"></div>
                        <form id="productForm">
                            <input type="hidden" name="product_id" id="product_id">
                            <fieldset>
                                <h4 class="text-primary mb-3">Add Products</h4>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="product_name" class="form-label">Product Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="product_name" name="product_name"
                                            placeholder="Enter product name">
                                        <div id="productNameError" class="text-danger small"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="category" class="form-label">Category <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" id="category" name="category">
                                            <option value="">Select Category</option>
                                            <option value="Electronics">Electronics</option>
                                            <option value="Clothing">Clothing</option>
                                            <option value="Food">Food</option>
                                            <option value="Furniture">Furniture</option>
                                            <option value="Accessories">Accessories</option>
                                            <option value="Other">Other</option>
                                        </select>
                                        <div id="categoryError" class="text-danger small"></div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label">Price <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="price" name="price"
                                            placeholder="Enter price" min="0" step="0.01">
                                        <div id="priceError" class="text-danger small"></div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="quantity" class="form-label">Quantity <span
                                                class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="quantity" name="quantity"
                                            placeholder="Enter quantity" min="0" step="1">
                                        <div id="quantityError" class="text-danger small"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"
                                        placeholder="Enter product description"></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" id="submitBtn" class="btn btn-success">Save</button>
                                    <button type="button" id="cancelBtn"
                                        class="btn btn-outline-secondary">Reset</button>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                    <div class="card-footer text-center text-muted">Product Management System</div>
                </div>

                <div class="card shadow">
                    <div class="card-header bg-black text-white  py-3">
                        <h3 class="mb-0">Products List</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <input type="search" id="search" class="form-control"
                                placeholder="Search by ID, product name or category">
                        </div>
                        <div class="table-responsive">
                            <table id="productTable"
                                class="table table-bordered table-striped table-hover align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Product ID</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Description</th>
                                        <th>Date Registered</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted text-center" id="tableFooter">Product Information Table</div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            let action = "create";
            LoadProducts();

            function showAlert(type, message) {
                $("#alertMessage").html(`<div class="alert alert-${type} alert-dismissible fade show">
            ${escapeHtml(message)}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>`);
            }

            function resetForm() {
                $("#productForm")[0].reset();
                $("#product_id").val("");
                action = "create";
                $("#formTitle").text("Product Registration Form");
                $("#submitBtn").prop("disabled", false).text("Register Product");
                $("#cancelBtn").text("Clear");
                $(".form-control, .form-select").removeClass("is-invalid");
                $(".text-danger.small").text("");
            }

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

            $("#product_name").on("blur input", function () {
                validateField("#product_name", "#productNameError", "Product name is required!", $(this).val().trim() === "");
            });
            $("#category").on("change blur", function () {
                validateField("#category", "#categoryError", "Please select a category!", $(this).val() === "");
            });
            $("#price").on("blur input", function () {
                let price = Number($(this).val());
                validateField("#price", "#priceError", "Please enter a valid price!", $(this).val() === "" || !Number.isFinite(price) || price < 0);
            });
            $("#quantity").on("blur input", function () {
                let quantity = Number($(this).val());
                validateField("#quantity", "#quantityError", "Quantity must be a whole number (0 or more)!", $(this).val() === "" || !Number.isInteger(quantity) || quantity < 0);
            });

            function validateForm() {
                $("#product_name").trigger("blur");
                $("#category").trigger("change");
                $("#price").trigger("blur");
                $("#quantity").trigger("blur");
                return $("#productForm .is-invalid").length === 0;
            }

            $("#productForm").on("submit", function (event) {
                event.preventDefault();
                if (!validateForm()) return;

                $.ajax({
                    url: "products.php",
                    method: "POST",
                    data: $(this).serialize() + "&action=" + action,
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            showAlert("success", response.message);
                            resetForm();
                            LoadProducts();
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log("Status:", status, "Error:", error, "Response:", xhr.responseText);
                        showAlert("danger", "Request failed. Check the browser console and PHP response.");
                    }
                });
            });

            $("#cancelBtn").click(resetForm);

            function LoadProducts() {
                $.ajax({
                    url: "products.php",
                    method: "POST",
                    data: { action: "readAll" },
                    dataType: "json",
                    success: function (response) {
                        let output = "";
                        if (response.status && response.data) {
                            response.data.forEach(function (item) {
                                output += `<tr>
                            <td>${item.product_id}</td>
                            <td>${escapeHtml(item.product_name)}</td>
                            <td>${escapeHtml(item.category)}</td>
                            <td>${Number(item.price).toFixed(2)}</td>
                            <td>${item.quantity}</td>
                            <td>${escapeHtml(item.description)}</td>
                            <td>${escapeHtml(item.date_registered)}</td>
                            <td><div class="d-flex gap-2">
                                <button class="btn btn-sm btn-warning edit" data-id="${item.product_id}">Edit</button>
                                <button class="btn btn-sm btn-danger delete" data-id="${item.product_id}">Delete</button>
                            </div></td>
                        </tr>`;
                            });
                            $("#productTable tbody").html(output);
                            $("#tableFooter").text("Total Products: " + response.data.length);
                        } else {
                            $("#productTable tbody").html("");
                            $("#tableFooter").text("No Products Found");
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to load products!");
                    }
                });
            }

            function escapeHtml(value) {
                return $("<div>").text(value ?? "").html();
            }

            $(document).on("click", ".edit", function () {
                let id = $(this).attr("data-id");
                $.ajax({
                    url: "products.php",
                    method: "POST",
                    data: { action: "read", product_id: id },
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            let data = response.data;
                            $("#product_id").val(data.product_id);
                            $("#product_name").val(data.product_name);
                            $("#category").val(data.category);
                            $("#price").val(data.price);
                            $("#quantity").val(data.quantity);
                            $("#description").val(data.description);
                            action = "update";
                            $("#formTitle").text("Update Product Information");
                            $("#submitBtn").text("Update Product");
                            $("#cancelBtn").text("Cancel");
                            $("html, body").animate({ scrollTop: $(".card").first().offset().top }, 500);
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to get product information!");
                    }
                });
            });

            $(document).on("click", ".delete", function () {
                let id = $(this).attr("data-id");
                let row = $(this).closest("tr");
                let productName = row.find("td:eq(1)").text();
                if (!confirm("Are you sure you want to delete " + productName + "?")) return;

                $.ajax({
                    url: "products.php",
                    method: "POST",
                    data: { action: "delete", product_id: id },
                    dataType: "json",
                    success: function (response) {
                        if (response.status) {
                            showAlert("success", response.message);
                            LoadProducts();
                        } else {
                            showAlert("danger", response.message);
                        }
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        showAlert("danger", "Unable to delete product!");
                    }
                });
            });

            $("#search").on("keyup", function () {
                let value = $(this).val().toLowerCase().trim();
                $("#productTable tbody tr").filter(function () {
                    let id = $(this).find("td:eq(0)").text().toLowerCase();
                    let name = $(this).find("td:eq(1)").text().toLowerCase();
                    let category = $(this).find("td:eq(2)").text().toLowerCase();
                    $(this).toggle(id.includes(value) || name.includes(value) || category.includes(value));
                });
            });
        });
    </script>
</body>

</html>