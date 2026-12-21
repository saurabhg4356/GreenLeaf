<?php
include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $pname = $_POST["pname"];
    $bname = $_POST["bname"];
    $cat = $_POST["cat"];
    $price = $_POST["price"];
    $quan = $_POST["quan"];
    $sun = $_POST["sun"];
    $water = $_POST["water"];
    $email = $_POST["email"];
    $add = $_POST["add"];
    $sql = $conn->prepare("insert into plants(pname,bname,category,price,quantity,sunlight,watering,email,date) values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("sssiissss",$pname,$bname,$cat,$price,$quan,$sun,$water,$email,$add);
    if($sql->execute()){
        header("Location:dashboard.php");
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
                <h2>Add Plant</h2>
            </div>
            
            <div
                class="container col-4 rounded shadow my-4 py-3"
            >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Plant Name :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Botanical Name :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="bname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Plant Category :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="cat"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Selling Price :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Available Quantity :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="quan"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Sunlight Requirement :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="sun"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Watering Frequency :</label>
                        <input
                            type="text"
                            class="form-control"
                            name="water"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Supplier Email :</label>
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
                        <label for="" class="form-label">Added Date :</label>
                        <input
                            type="date"
                            class="form-control"
                            name="add"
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
