<?php
include "db.php";
$result = $conn->query("select * from plants");
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <link rel="stylesheet" href="style.css">
        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
        <style>
            td:hover {
                transition: transform 0.3s ease;
                transform: scale(1.05);
                transform: scale(100px);
                transform: scale(180px);
                transform: skewY(100px);
                transform: translateY(120deg);
                transform: rotate(360deg);
            }
        </style>
    </head>

    <body>
        <header><nav
            class="navbar navbar-expand-sm navbar-light bg-light py-4"
        >
            <div class="container ">
                <a class="navbar-brand" href="#">GreenLeaf</a>
                
                <div class="collapse navbar-collapse " id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0 d-flex ">
                        <li class="nav-item">
                            <a class="nav-link " href="pdf.php" aria-current="page"
                                >Generate PDF
                                <span class="visually-hidden">(current)</span></a
                            >
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="csv.php">Generate Excel(CSV)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="addplant.php">Add Plant</a>
                        </li>
                        
                    </ul>
                    <form class="d-flex my-2 my-lg-0" action="logout.php">
                        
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
        
            <!-- place navbar here -->
        </header>
        <main>
            <div
                class="container my-4"
            >
                <!-- Flexbox container for aligning the toasts -->
                <div
                    aria-live="polite"
                    aria-atomic="true"
                    class="d-flex justify-content-center align-items-center"
                >
                    <!-- Then put toasts within -->
                    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header">
                            
                            <strong class="me-auto">Welcome <?= $_SESSION["name"]?>!</strong>
                            <small></small>
                            <button
                                type="button"
                                class="btn-close"
                                data-bs-dismiss="toast"
                                aria-label="Close"
                            ></button>
                        </div>
                        <div class="toast-body">
                            Welcome to GreenLeaf.
                        </div>
                    </div>
                </div>
                
                
                
            </div>
            <div
                class="container"
            >
                <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                    <ol class="carousel-indicators">
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="0"
                            class="active"
                            aria-current="true"
                            aria-label="First slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="1"
                            aria-label="Second slide"
                        ></li>
                        <li
                            data-bs-target="#carouselId"
                            data-bs-slide-to="2"
                            aria-label="Third slide"
                        ></li>
                    </ol>
                    <div class="carousel-inner" role="listbox">
                        <div class="carousel-item active">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ5G7BptzLMHhh5HqBfMad0JnkKdEBCHKNY_hJ7PLUxcg&s=10"
                                class="w-100 d-block"
                                alt="First slide"
                                height="600px"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTfz99Vb0VGRvpVMgqGpyQP0QN1xG7DUA1IksgaxCE0Ag&s=10"
                                class="w-100 d-block"
                                alt="Second slide"
                                height="600px"
                            />
                        </div>
                        <div class="carousel-item">
                            <img
                                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRSKZpQ4dZ9xRx5cjZFJ4fWhpK57O7mqDzBIEnmMrRU0g&s=10"
                                class="w-100 d-block"
                                alt="Third slide"
                                height="600px"
                            />
                        </div>
                    </div>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="prev"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#carouselId"
                        data-bs-slide="next"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                
            </div>
            <div
                class="container text-center my-4"
            >
                <h2>All Palnts Detail</h2>
            </div>
            <div
                class="table-css container my-4"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead style="padding: 30px;">
                            <tr style="padding: 100px;">
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Plant Id</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Plant Name </th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Botanical Name</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Plant Category </th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Selling Price</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Available Quantity</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Sunlight Requirement</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Watering Frequency </th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Supplier Email</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Added Date</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Action</th>
                                <th scope="col" style="font-family: Georgia, 'Times New Roman', Times, serif; font-variant: small-caps; font-weight: 800px;text-decoration: underline wavy violet; background: linear-gradient(45deg,red,blue,yellow);">Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()) {?>
                                <tr class="">
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet; " ><?=$row["id"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["pname"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["bname"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["category"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["price"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["quantity"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["sunlight"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["watering"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["email"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><?=$row["date"]?></td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="edit.php?id=<?=$row["id"]?>"
                                    role="button"
                                    >Edit</a
                                >
                                </td>
                                <td scope="row" style="color: blueviolet; font-size: 20px; font-family: Georgia, 'Times New Roman', Times, serif; text-shadow: 4px 6px 6px violet;"><a
                                    name=""
                                    id=""
                                    class="btn btn-primary"
                                    href="delete.php?id=<?=$row["id"]?>"
                                    role="button"
                                    >Delete</a
                                >
                                </td>
                            </tr>
                            <?php }?>
                            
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
        <script>
                    const toastEl = document.querySelector(".toast");
                    const toast = new bootstrap.Toast(toastEl);
                    toast.show();
                </script>
    </body>
</html>
