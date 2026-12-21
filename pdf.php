<?php
include "db.php";
require "vendor/autoload.php";
$result = $conn->query("select * from plants");
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->setFont("times","I","12");
$html='<table>
    <tr>
    <td>Pant ID</td>
    <td>Plant Name</td>
    <td>Botanical Name</td>
    <td>Plant Category</td>
    <td>Selling Price</td>
    <td>Available Quantity</td>
    <td>Sunlight Requirement</td>
    <td>Watering Frequency</td>
    <td>Supplier Email</td>
    <td>Available date</td>
    </tr>';
while ($row=$result->fetch_assoc()) {
   $html.=
   '<tr>
   <td>'.$row["id"].'</td>
    <td>'.$row["pname"].'</td>
    <td>'.$row["bname"].'</td>
    <td>'.$row["category"].'</td>
    <td>'.$row["price"].'</td>
    <td>'.$row["quantity"].'</td>
    <td>'.$row["watering"].'</td>
    <td>'.$row["email"].'</td>
    <td>'.$row["date"].'</td>
    </tr>';

}
$html.='</table>';
$pdf->writeHTML($html,true,false,true,false,"");
$pdf->Output("Plants.pdf","D");



























