<?php 
session_start(); 
include 'db.php'; 

// Fetch user details for the form
if (isset($_GET['id'])) { 
    $id = $_GET['id']; 
    $sql = $conn->prepare("select * from employee WHERE id = ?"); 
    $sql->bind_param("i", $id); 
    $sql->execute(); 
    $user = $sql->get_result()->fetch_assoc(); 
} 

// Process form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") { 
    $id = $_POST["id"]; 
    $name = $_POST["name"]; 
    $email = $_POST["email"]; 
    $mobile = $_POST["mobile"]; 
    $designation = $_POST["designation"]; 
    $department = $_POST["department"]; 
    $salary = $_POST["salary"]; 
    $join = $_POST["join"]; 

    $sql = $conn->prepare("update employee SET emplyoee_name=?, email=?, mobile=?, designation=?, department=?, salary=?, joining_date=? WHERE id=?"); 
    
    // FIXED: Changed $emplyoee_name to $name, and $joining_date to $join to match your variables above
    $sql->bind_param("sssssdsi", $name, $email, $mobile, $designation, $department, $salary, $join, $id); 
    
    if ($sql->execute()) { 
        header("Location: dashboard.php"); 
        exit(); 
    } else {
        echo "Error updating record: " . $conn->error;
    }
} 
?> 
<!doctype html> 
<html lang="en" data-bs-theme="light"> 
<head> 
    <title>Update Employee</title> 
    <meta charset="utf-8" /> 
    <meta name="viewport" content="width=device-width, initial-scale=1" /> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" /> 
</head> 
<body> 
<header> 
    <nav class="navbar navbar-expand-sm navbar-light bg-light" > 
        <div class="container"> 
            <a class="navbar-brand" href="#">Employee Management</a> 
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId" aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation" > 
                <span class="navbar-toggler-icon"></span> 
            </button> 
            <div class="collapse navbar-collapse" id="collapsibleNavId"> 
                <ul class="navbar-nav me-auto mt-2 mt-lg-0"> 
                    <li class="nav-item"> 
                        <a class="nav-link active" href="#" aria-current="page" >Hello <?php echo isset($_SESSION['name']) ? $_SESSION['name'] : 'User'; ?></a> 
                    </li> 
                </ul> 
                <form class="d-flex my-2 my-lg-0" action="logout.php" method="post"> 
                    <input class="form-control me-sm-2" type="text" placeholder="Search" /> 
                    <button class="btn btn-outline-success my-2 my-sm-0" type="submit" > Logout </button> 
                </form> 
            </div> 
        </div> 
    </nav> 
</header> 
<main> 
    <h1 class="text-center mt-4">Update Employee</h1> 
    <div class="container col-4 border rounded p-3 mt-5 shadow" > 
        <form action="" method="post"> 
            <input type="hidden" name="id" value="<?php echo isset($user['id']) ? $user['id'] : ''; ?>" />

            <div class="mb-3"> 
                <label for="" class="form-label">Employee Name</label> 
                <input type="text" class="form-control" name="name" value="<?php echo isset($user['emplyoee_name']) ? $user['emplyoee_name'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Emp Email</label> 
                <input type="text" class="form-control" name="email" value="<?php echo isset($user['email']) ? $user['email'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Emp Mobile</label> 
                <input type="text" class="form-control" name="mobile" value="<?php echo isset($user['mobile']) ? $user['mobile'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Designation</label> 
                <input type="text" class="form-control" name="designation" value="<?php echo isset($user['designation']) ? $user['designation'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Department</label> 
                <select class="form-select" name="department"> 
                    <option value="">Select one</option> 
                    <option value="IT" <?php echo (isset($user['department']) && $user['department'] == 'IT') ? 'selected' : ''; ?>>IT</option> 
                    <option value="HR" <?php echo (isset($user['department']) && $user['department'] == 'HR') ? 'selected' : ''; ?>>HR</option> 
                    <option value="Accounts" <?php echo (isset($user['department']) && $user['department'] == 'Accounts') ? 'selected' : ''; ?>>Accounts</option> 
                    <option value="Sales" <?php echo (isset($user['department']) && $user['department'] == 'Sales') ? 'selected' : ''; ?>>Sales</option> 
                </select> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Salary</label> 
                <input type="text" class="form-control" name="salary" value="<?php echo isset($user['salary']) ? $user['salary'] : ''; ?>" /> 
            </div> 
            <div class="mb-3"> 
                <label for="" class="form-label">Joining</label> 
                <input type="date" class="form-control" name="join" value="<?php echo isset($user['joining_date']) ? $user['joining_date'] : ''; ?>" /> 
            </div> 
            <button type="submit" class="btn btn-primary" > Submit </button> 
        </form> 
    </div> 
</main> 
<footer> 
</footer> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" ></script> 
</body> 
</html>


