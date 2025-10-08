<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Employee</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Add Employee</h2>
                  <form method="post" action="">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Middle Name</label>
                <input type="text" name="middle_name" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Birth Date</label>
                <input type="date" name="birth_date" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Contact No</label>
                <input type="text" name="contact_no" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Branch</label>
                <select name="branch" class="form-select" required>
                    <option value="">-- Select Branch --</option>
                    <option value="K1">K1</option>
                    <option value="K1 tupi">K1 tupi</option>
                    <option value="Garios">Garios</option>
                    <option value="Kishii moto">Kishii moto</option>
                    <option value="SEC Gensan">SEC Gensan</option>
                    <option value="KFTD">KFTD</option>
                    <option value="KRTCM">KRTCM</option>
                    <option value="KRTCS">KRTCS</option>
                    <option value="LTSSM">LTSSM</option>
                    <option value="LTSSG">LTSSG</option>
                    <option value="LTSSI">LTSSI</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Position</label>
                <input type="text" name="position" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option>Active</option>
                    <option>Inactive</option>
                    <option>Resigned</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Date Hired</label>
                <input type="date" name="date_hired" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Basic Salary</label>
                <input type="number" name="basic_salary" step="0.01" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>SSS No</label>
                <input type="text" name="sss_no" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>PhilHealth No</label>
                <input type="text" name="philhealth_no" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>Pag-IBIG No</label>
                <input type="text" name="pagibig_no" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>TIN No</label>
                <input type="text" name="tin_no" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
                <label>ID No</label>
                <input type="text" name="id_no" class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="../views/index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
