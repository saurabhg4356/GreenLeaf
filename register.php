<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = password_hash($_POST["pass"],PASSWORD_DEFAULT);
    $num = $_POST["num"];
    $dob = $_POST["dob"];
    $add = $_POST["add"];
    $city = $_POST["city"];
    $acc = $_POST["acc"];
    $con = $_POST["con"];
    $sql = $conn->prepare("insert into users(name,email,password,phone,dob,address,city,accounttype,contact) values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssisssss",$name,$email,$pass,$num,$dob,$add,$city,$acc,$con);
    if($sql->execute()){
        header("Location:login.php");
    }
    else{
        echo " <script>alert('error ocur')</script>";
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
        <div
            class="container text-center my-4"
        >
            <h2>Register With us</h2>
        </div>
        <div
            class="container col-4 rounded shadow my-4 py-3"
        >
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label">Full Name :</label>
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
                    <label for="" class="form-label">Email :</label>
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
                    <label for="" class="form-label">Password :</label>
                    <input
                        type="text"
                        class="form-control"
                        name="pass"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                   
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Phone Number :</label>
                    <input
                        type="number"
                        class="form-control"
                        name="num"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Date of Birth :</label>
                    <input
                        type="date"
                        class="form-control"
                        name="dob"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Address :</label>
                    <input
                        type="text"
                        class="form-control"
                        name="add"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                    
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">City :</label>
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
                    <label for="" class="form-label">Account Type :</label>
                    <select
                        class="form-select form-select-lg"
                        name="acc"
                        id=""
                    >
                        <option value="Customer">Customer</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="" class="form-label">Preferred Contact:</label>
                    <select
                        class="form-select form-select-lg"
                        name="con"
                        id=""
                    >
                        <option value="Email">Email</option>
                        <option value="Phone">Phone</option>
                        <option value="SMS">SMS</option>
                    </select>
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
