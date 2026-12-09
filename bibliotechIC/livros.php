<?php
$con = "mysql:dbname=bibliotecaic;host=localhost";
$user = "root";
$pass = "";
//criar a ligação
$pdo = new PDO($con, $user, $pass);
function procurarLivros($pdo, $q)
{
    if ($q == '') {
        $sql = "SELECT * FROM livros";
    } else {
        $sql = "SELECT * FROM livros WHERE titulo LIKE '%$q%' OR autor LIKE '%$q%'";
    }
    $resultados = $pdo->query($sql);
    return $resultados->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="pt-pt">

<head>
    <title>BiblioTechIC - Catálogo de Livros</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/biblioteca.css" type="text/css" />
    <!-- Biblioteca de Ícones Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />


</head>

<body>
    <div id="wrap">
        <div id="header">
            <h1 id="logo-text"><a href="index.php"><i class="fa-solid fa-book-open-reader"></i>BiblioTechIC</a></h1>
            <p id="slogan">O conhecimento à distância de um clique</p>
            <div id="top-menu">
                <h4><a href="login.php"><i class="fa-solid fa-user-lock"></i> ÁREA DO LEITOR / ADMIN</a></h4>
            </div>
        </div>
        <div id="nav">
            <ul>
                <li><a href="index.php"><i class="fa-solid fa-house"></i> Início</a></li>
                <li><a href="sobre.php"><i class="fa-solid fa-circle-info"></i> A Biblioteca</a></li>
                <li id="current"><a href="livros.php"><i class="fa-solid fa-book"></i> Catálogo</a></li>
                <li><a href="contacto.php"><i class="fa-solid fa-envelope"></i> Contactos</a></li>
            </ul>
        </div>
        <div id="content">
            <div id="main">
                <h2><a><i class="fa-solid fa-list"></i> CATÁLOGO DE OBRAS DISPONÍVEIS</a></h2>
                <form method="get" action="livros.php">
                    <label>Livro a pesquisar:</label>
                    <input type="text" id="q" name="q" value="<?php if (isset($_GET['q'])) {
                                                                    echo $_GET['q'];
                                                                } else {
                                                                    echo '';
                                                                } ?>" />
                    <button type="submit" value="Pesquisar">pesquisar</button>

                </form>

                <?php
                $q = $_GET['q'] ?? '';
                $livros = procurarLivros($pdo, $q); //consulta
                ?>


                <table id="table_list">
                    <tr>
                        <th>Código</th>
                        <th>Título do Livro</th>
                        <th>Autor</th>
                        <th>Disponibilidade</th>
                        <th>Capa</th>
                    </tr>
                    <?php
                    foreach ($livros as $linha) {
                        echo "<tr>";
                        echo "<td>" . $linha["codigo"] . "</td>";
                        echo "<td>" . $linha["titulo"] . "</td>";
                        echo "<td>" . $linha["autor"] . "</td>";
                        if ($linha["disponivel"] == 1)
                            $d = '<i class="fa-solid fa-circle-check" style="color: #16a34a;"></i> Disponível';
                        else
                            $d = '<i class="fa-solid fa-circle-xmark" style="color: #ff0000;"></i> Indisponível';
                        echo '<td>' . $d . "</td>";
                        echo '<td><img src="images/'  . $linha["capa"] .  '" width=100  ></td>';
                        echo "</tr>";
                    }
                    ?>
                </table>
            </div>
        </div>
        <div id="footer">
            <p>&copy; 2026 BIBLIOTECH - Todos os direitos reservados</p>
        </div>
    </div>
</body>

</html>