<?php
include 'db.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $emplyoee_name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $designation = $_POST["designation"];
    $department = $_POST["department"];
    $salary = $_POST["salary"];
    $join = $_POST["join"];
    


    $sql = $conn->prepare("insert into employee (emplyoee_name, email, mobile, designation, department, salary, joining_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $sql->bind_param("ssissds",$emplyoee_name, $email, $mobile, $designation, $department , $salary, $join);
    $sql->execute();

    header("Location: dashboard.php");
    exit();
}

$result = $conn->query("select * from employee");
?>




<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->


            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Employe Management</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Hello <?php echo $_SESSION['name']; ?> <span class="visually-hidden"></span></a
                                    <span class="visually-hidden"></span></a
                                >
                            </li>
                            
                           
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php" method="post">
                           
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>


        <h1 class="text-center">Add Employee</h1>

        <div
            class="container col-4 border rounded p-3 mt-5 showdow"
        >

    
            <form action="" method="post">

                   <div class="mb-3">
                <label for="" class="form-label">Emplyoee Name</label>
                <input
                    type="text"
                    class="form-control"
                    name="name"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Emp Email</label>
                <input
                    type="text"
                    class="form-control"
                    name="email"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Emp Mobile</label>
                <input
                    type="text"
                    class="form-control"
                    name="mobile"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">

                <label for="" class="form-label">Designation</label>
                <input
                    type="text"
                    class="form-control"
                    name="designation"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">Department</label>
                <select
                    class="form-select form-select-lg"
                    name="department"
                    id=""
                >
                    <option selected>Select one</option>
                    <option value="IT">IT</option>
                    <option value="HR">HR</option>
                    <option value="Accounts">Accounts</option>
                    <option value="Sales">Sales</option>
                    
                </select>
            </div>


            <div class="mb-3">
                <label for="" class="form-label">Salary</label>
                <input
                    type="text"
                    class="form-control"
                    name="salary"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Joining</label>
                <input
                    type="date"
                    class="form-control"
                    name="join"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            
            <button
                type="submit"
                class="btn btn-primary"
            >
                Submit
            </button>
            

            







            </form>
        </div>
        


 
        <h1 class="text-center my-5">Show Employee Table</h1>
        <div
            class="container col-8 border rounded p-3 mt-5 showdow"
        >


        <div
            class="table-responsive"
        >
            <table
                class="table table-primary"
            >
                <thead>
                    <tr>
                        <th scope="col">Emplye name</th>
                        <th scope="col">Emp Email</th>
                        <th scope="col">Emp MObile</th>
                        <th scope="col">Emp Designation</th>
                        <th scope="col">Emp Department</th>
                        <th scope="col">Emp salary</th>
                        <th scope="col">Emp joining date</th>
                        <th scope="col">Action</th>
                        <th scope="col">Action</th>
                        
                    </tr>
                </thead>
                <tbody>

                <?php while($row = $result->fetch_assoc()) { ?>

                    <tr class="">
                        <td scope="row"><?php echo $row['emplyoee_name']  ?></td>
                        <td><?php echo $row['email']  ?></td>
                        <td><?php echo $row['mobile']  ?></td>
                        <td><?php echo $row['designation']  ?></td>
                        <td><?php echo $row['department']  ?></td>
                        <td><?php echo $row['salary']  ?></td>
                        <td><?php echo $row['joining_date']  ?></td>
                        <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Edit</a></td>
                        <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
                        
                    </tr>
                  

                <?php } ?>

                </tbody>
            </table>
        </div>
        

            
        </div>
        




        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
