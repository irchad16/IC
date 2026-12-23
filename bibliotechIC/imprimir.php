<?php
session_start();
$con="mysql:dbname=empresa;host=localhost;charset=utf8";
$dbuser="root";
$dbpass="";
$pdo=new PDO($con,$dbuser,$dbpass);
$sql="SELECT id,nome,preco FROM produtos";
$result=$pdo->query($sql);
include ('../fpdf/fpdf.php');
$number_of_products = $result->rowCount();
//Initializar as 3 colunas
$column_code = "";
$column_name = "";
$column_price = "";


//Para cada linha adiciona o registo � vari�vel
foreach($result->fetchAll() as $row )
{
    $code = $row["id"];
    $name = $row["nome"];
    $price = $row["preco"];
   
    $column_code = $column_code.$code."\n";    
    $column_name = $column_name.$name."\n";
    $column_price = $column_price.$price."\n";
     
}

//Criar novo ficheiro PDF
$pdf=new FPDF();
$pdf->AddPage();
//Posi��o do nome dos campos
$Y_Fields_Name_position = 40;
//Posi��o dos registos da tabela
$Y_Table_Position = 46;



 $pdf->SetFillColor(0,232,0);
//Bold para o cabe�alho da tabela
$pdf->SetFont('Arial','B',12);
$pdf->SetY($Y_Fields_Name_position);
$pdf->SetX(45);
$pdf->Cell(20,6,'ID',1,0,'L',1);
$pdf->SetX(65);
$pdf->Cell(100,6,'NOME',1,0,'L',1);
$pdf->SetX(135);
$pdf->Cell(30,6,'PRE�O',1,0,'R',1);
$pdf->Ln();

//Mostra as 3 colunas com os seus registos
$pdf->SetFont('Arial','',12);
$pdf->SetY($Y_Table_Position);
$pdf->SetX(45);
$pdf->MultiCell(20,6,$column_code,1);
$pdf->SetY($Y_Table_Position);
$pdf->SetX(65);
$pdf->MultiCell(100,6,$column_name,1);
$pdf->SetY($Y_Table_Position);
$pdf->SetX(135);
$pdf->MultiCell(30,6,$column_price,1,'R');


//Criar linhas para separar os registos da tabela
$i = 0;
$pdf->SetY($Y_Table_Position);
while ($i < $number_of_products)
{
    $pdf->SetX(45);
    $pdf->MultiCell(120,6,'',1);
    $i = $i +1;
}

$pdf->Output();
?>
