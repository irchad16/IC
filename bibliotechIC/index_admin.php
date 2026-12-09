<?php
session_start();
$con = "mysql:dbname=bibliotecaic;host=localhost";
$user = "root";
$pass = "";
// Criar a ligação
$pdo = new PDO($con, $user, $pass);
$livro_editar = null;

// 1. CARREGAR DADOS PARA EDITAR (quando se clica no lápis)
if (isset($_GET["editar"])) {
    $codigo_editar = $_GET["editar"];
    $sql_editar = "SELECT * FROM livros WHERE codigo = $codigo_editar";
    $res_editar = $pdo->query($sql_editar);
    $livro_editar = $res_editar->fetch();
}

// 2. GUARDAR (INSERT) OU ATUALIZAR (UPDATE)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST["titulo"];
    $autor = $_POST["autor"];
    $disponivel = isset($_POST["disponivel"]) ? 1 : 0;

    // Verificar se foi enviada uma nova imagem de capa
    $capa = "";
    if (isset($_FILES["capa"]) && $_FILES["capa"]["error"] == 0) {
        $capa = basename($_FILES["capa"]["name"]);
        move_uploaded_file($_FILES["capa"]["tmp_name"], "images/" . $capa);
    }

    // Se existir 'codigo_original', estamos a EDITAR (UPDATE)
    if (!empty($_POST["codigo_original"])) {
        $codigo_original = $_POST["codigo_original"];
        
        // Se escolheu uma nova capa, atualiza também a coluna 'capa'
        if ($capa != "") {
            $sql_update = "UPDATE livros SET titulo = '$titulo', autor = '$autor', disponivel = $disponivel, capa = '$capa' WHERE codigo = '$codigo_original'";
        } else {
            $sql_update = "UPDATE livros SET titulo = '$titulo', autor = '$autor', disponivel = $disponivel WHERE codigo = '$codigo_original'";
        }
        $pdo->query($sql_update);
    } 
    // Caso contrário, estamos a INSERIR (INSERT)
    else {
        $codigo = $_POST["codigo"];
        $sql_insert = "INSERT INTO livros (codigo, titulo, autor, disponivel, capa) 
                       VALUES ($codigo, '$titulo', '$autor', $disponivel, '$capa')";
        $pdo->query($sql_insert);
    }

    header("Location: index_admin.php");
    exit();
}

// 3. CÓDIGO PARA ELIMINAR
if (isset($_GET["eliminar"])) {
    $cod = $_GET["eliminar"];   
    $sql_delete = "DELETE FROM livros WHERE codigo=" . $cod;
    $res_delete = $pdo->query($sql_delete);
    header("Location: index_admin.php");
    exit();
}
 
// 4. FAZER CONSULTA
$sql = "SELECT * FROM livros";
$resultados = $pdo->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <title>BiblioTech - Administração</title>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="css/biblioteca.css" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
</head>
<body>
<div id="wrap">
    <div id="header">
        <h1 id="logo-text"><a href="index_admin.php"><i class="fa-solid fa-book-open-reader"></i>BiblioTech</a></h1>
        <p id="slogan">Painel de Administração - Bem-vindo, <?php echo $_SESSION["nome"]; ?></p>
        <div id="top-menu">
            <h4><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> TERMINAR SESSÃO</a></h4>
        </div>
    </div>
    <div id="nav">
        <ul>
            <li id="current"><a href="index_admin.php"><i class="fa-solid fa-gauge"></i> Painel Admin</a></li>
        </ul>
    </div>
    <div id="content">
        <div id="main">
            <h2><a><i class="fa-solid fa-screwdriver-wrench"></i> GESTÃO DO ACERVO DE LIVROS</a></h2>

            <div class="admin-form-box">
                <h3>
                    <?php if ($livro_editar != null) { ?>
                        <i class="fa-solid fa-pen-to-square"></i> Editar Livro
                    <?php } else { ?>
                        <i class="fa-solid fa-plus-circle"></i> Adicionar Novo Livro
                    <?php } ?>
                </h3>
                
                <form action="index_admin.php" method="POST" class="form-inline" enctype="multipart/form-data">
                    <!-- Campo oculto SEM disabled para enviar o código original ao PHP -->
                    <?php if ($livro_editar != null) { ?>
                        <input type="hidden" name="codigo_original" value="<?php echo $livro_editar['codigo']; ?>" />
                    <?php } ?>
               
                    <div class="form-row">
                        <div class="form-group">
                            <label for="codigo">Código:</label>
                            <!-- 1. Campo disabled quando estamos a editar -->
                            <input type="text" id="codigo" name="codigo" placeholder="Código do livro" 
                                   value="<?php if ($livro_editar != null) echo $livro_editar['codigo']; ?>" 
                                   <?php if ($livro_editar != null) echo 'disabled'; ?> required />
                        </div>
                        <div class="form-group">
                            <label for="titulo">Título do Livro:</label>
                            <input type="text" id="titulo" name="titulo" placeholder="Título da obra" 
                                   value="<?php if ($livro_editar != null) echo $livro_editar['titulo']; ?>" required />
                        </div>
                        <div class="form-group">
                            <label for="autor">Autor:</label>
                            <input type="text" id="autor" name="autor" placeholder="Nome do autor" 
                                   value="<?php if ($livro_editar != null) echo $livro_editar['autor']; ?>" required />
                        </div>
                    </div>

                    <div class="form-actions">
                        <label class="checkbox-label">
                            <!-- 2. Checkbox marcada apenas se for novo livro ou se disponivel == 1 -->
                            <input type="checkbox" name="disponivel" value="1" 
                                   <?php if ($livro_editar == null || $livro_editar['disponivel'] == 1) echo 'checked'; ?> />
                            Disponível para requisição
                        </label>
                        
                        <div class="form-group">
                            <label for="capa">Capa:</label>
                            <!-- 3. Só é required ao inserir; ao editar mostra o nome da capa atual -->
                            <input type="file" id="capa" name="capa" <?php if ($livro_editar == null) echo 'required'; ?> />
                            <?php if ($livro_editar != null && !empty($livro_editar['capa'])) { ?>
                                    <div style="display: flex; align-items: center; gap: 10px; margin-top: 8px; padding: 6px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
            <img src="images/<?php echo ($livro_editar['capa']); ?>" 
                 alt="Capa atual" 
                 style="width: 38px; height: 52px; object-fit: cover; border-radius: 3px; border: 1px solid #cbd5e1;" />
    
                            <small style="display: block; margin-top: 4px; color: #555;">
                                    Capa atual: <strong><?php echo $livro_editar['capa']; ?></strong>
                                </small>
                            </div>
                            <?php } ?>
                        </div>

                        <div style="display: flex; gap: 10px; align-items: center;">
                            <button type="submit" class="btn-guardar" style="padding: 8px 15px; background-color: #15b137; color: white; text-decoration: none; border-radius: 4px; font-size: 14px;">
                                <i class="fa-solid fa-floppy-disk"></i> 
                                <?php echo ($livro_editar != null) ? 'Atualizar Livro' : 'Guardar Livro'; ?>
                            </button>

                            <!-- 4. Botão Cancelar visível apenas durante a edição -->
                            <?php if ($livro_editar != null) { ?>
                                <button type="button" class="btn-guardar"  style="padding: 8px 15px; background-color: #dc2626; color: white; text-decoration: none; border-radius: 4px; font-size: 14px;" onclick="window.location.href='index_admin.php';">
                                    <i class="fa-solid fa-xmark"></i> Cancelar
                            </button>
                            <?php } ?>
                        </div>
                    </div>
                </form>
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
                        <a href="index_admin.php?editar=<?php echo $linha["codigo"]; ?>" class="btn-acao editar" title="Editar">
                            <i class="fa-solid fa-pen"></i>
                        </a>
                        <a href="index_admin.php?eliminar=<?php echo $linha["codigo"]; ?>" class="btn-acao eliminar" title="Eliminar" onclick="return confirm('Tem a certeza que pretende eliminar este livro?');">
                            <i class="fa-solid fa-trash"></i>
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
