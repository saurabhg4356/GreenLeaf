<?php
include "db.php";
$result = $conn->query("select * from plants");
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=Plants.csv");
$output = fopen("php://output","w");
fputcsv($output,array("Pant ID","Plant Name","Botanical Name","Plant Category","Selling Price","Available Quantity","Sunlight Requirement","Watering Frequency","Supplier Email","Available date"));
while ($row= $result->fetch_assoc()) {
    fputcsv($output,$row);
}

?>



