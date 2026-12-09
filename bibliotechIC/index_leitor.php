<?php
session_start();
$con = "mysql:dbname=bibliotecaic;host=localhost";
$user = "root";
$pass = "";
// Criar a ligação
$pdo = new PDO($con, $user, $pass);
$sql = "SELECT * FROM livros where disponivel=1";
$resultados = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <title>BiblioTech - Leitor</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/biblioteca.css" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
<div id="wrap">
    <div id="header">
        <h1 id="logo-text"><a href="index_admin.php"><i class="fa-solid fa-book-open-reader"></i>BiblioTech</a></h1>
        <p id="slogan">Painel do Leitor - Bem-vindo, <?php echo $_SESSION["nome"]; ?></p>
        <div id="top-menu">
            <h4><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> TERMINAR SESSÃO</a></h4>
        </div>
    </div>
    <div id="nav">
        <ul>
            <li id="current"><a href="index_admin.php"><i class="fa-solid fa-gauge"></i> Painel do Leitor</a></li>
        </ul>
    </div>
    <div id="content">
        <div id="main">
            <h2><a><i class="fa-solid fa-screwdriver-wrench"></i> GESTÃO DE EMPRÉSTIMOS DE LIVROS</a></h2>

            <div class="admin-form-box">
                <h3>
                        <i class="fa-solid fa-book"></i> 
                        Livros que podem ser requisitados
              
                </h3>
                
            
            </div>
            
            <table id="table_list">
                <tr>
                    <th>Código</th>
                    <th>Título do Livro</th>
                    <th>Autor</th>
                    <th>Estado</th>
                    <th style="text-align: center;">Ações</th>
                </tr>
                <?php foreach($resultados->fetchAll() as $linha) {
                    echo "<tr>";
                    echo "<td>".$linha["codigo"]."</td>";
                    echo "<td>".$linha["titulo"]."</td>";
                    echo "<td>".$linha["autor"]."</td>";
                    if($linha["disponivel"] == 1)
                        $d = '<i class="fa-solid fa-circle-check" style="color: #16a34a;"></i> Disponível';
                    else
                        $d = '<i class="fa-solid fa-circle-xmark" style="color: #ff0000;"></i> Indisponível'; 
                    echo '<td>'.$d."</td>";
                ?>
                    <td style="text-align: center;">
                        <a href="requisitar.php?requisitar=<?php echo $linha["codigo"]; ?>" class="btn-acao editar" title="Requisitar">
                            <i class="fa-solid fa-book"></i>
                        </a>
                        
                    </td>
                <?php echo "</tr>";
                } ?>
            </table>
        </div>
    </div>
    <div id="footer">
        <p>&copy; 2026 BIBLIOTECH - Administração</p>
    </div>
</div>
</body>
</html>
