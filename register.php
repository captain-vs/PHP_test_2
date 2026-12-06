<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include 'db.php';

    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $gender = $_POST['gender'];
    $city = $_POST['city'];
    $department = $_POST['department'];
    

    $sql = $conn->prepare("insert into users(name, email, password, mobile,gender, city, department) VALUES (?, ?, ?, ?,?,?,?)");
    $sql->bind_param("sssisss", $name, $email, $pass, $mobile, $gender, $city, $department);

    if ($sql->execute()) {
        header('Location: login.php');
        exit();
    }
}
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
        </header>
        <main>

        <h1 class="text-center">Register With Us</h1>

        <div
            class="container col-4 border rounded p-3 mt-5 showdow"
        >
            <form action="" method="post">



            <div class="mb-3">
                <label for="" class="form-label">Name</label>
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
                <label for="" class="form-label">Email</label>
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
                <label for="" class="form-label">Mobile</label>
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
                <label for="" class="form-label">Gender</label>
                <input
                    type="text"
                    class="form-control"
                    name="gender"
                    id=""
                    aria-describedby="helpId"
                    placeholder=""
                />
            </div>
            <div class="mb-3">
                <label for="" class="form-label">City</label>
                <input
                    type="text"
                    class="form-control"
                    name="city"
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
                    <option value="">IT</option>
                    <option value="">HR</option>
                    <option value="">Accounts</option>
                    <option value="">Sales</option>
                    
                </select>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">Password</label>
                <input
                    type="text"
                    class="form-control"
                    name="pass"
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
