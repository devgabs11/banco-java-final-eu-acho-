<?php
    include 'conecta.php';
    session_start();
    if (!isset($_SESSION["user"])) {
        echo "<script language='javascript' type='text/javascript'>
        window.location.href='index.php';
        </script>";
        exit;
    }

?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="content-language" content="pt-br">
        <title>SALGADOS DA MAMÃE</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
        <style>
            body {
                padding: 5px;
                margin: 5px;
            }
            h2 {
                color: gray;
            }
            .main-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 15px 10px;
            }
            .user-info {
                display: flex;
                align-items: center;
                gap: 8px;
                color: gray;
            }
            .username {
                font-weight: bold;
            }
            .logout-link {
                color: red;
                font-weight: bold;
                text-decoration: none;
            }
            .logout-link:hover {
                text-decoration: underline;
            }

        </style>
        
    </head>
    <body>
        <header class="main-header">
            <h2>SALGADINHOS DA MAMÃE</h2>
            <div class="user-info">
                <?php
                    if (!empty($_SESSION["user"])) {
                        $usuario = $_SESSION["user"];
                        echo "<span class='username'>".htmlspecialchars($usuario)." | </span><a class='logout-link' href='sair.php'>SAIR</a>";
                    }
                ?>
            </div>
        </header>
        <hr>
        <nav>
            <?php
                include 'menu.php';
            ?>
        </nav>
        <br>
        <center><h2>DASHBOARD</h2></center>
 
        <div class="row justify-content row-cols-1 row-cols-md-4 mb-5 text-center">
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sw">
                    <div class="card-header py-3">
                        <h2>TOTAL DE CLIENTES</h2>
                    </div>
                    <div class="card-body text-start">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php
                                      $result = $conn->query("SELECT COUNT(id) AS total_clientes FROM clientes");
                                      $data = $result->fetch_assoc();
                                      echo "<h2>Total clientes: " . $data['total_clientes'] . "</h2>";{
                                            while ($registro = $result -> fetch_array()) {
                                               $quantidade = $sql;
                                               $quantidade = ['quatidade'];
                                               
                                            }
                                        }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                </div>       
            </div>
        </div>
                                
                                </tr> 
            </div>   

            <div class="row justify-content row-cols-1 row-cols-md-4 mb-5 text-center">
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sw">
                    <div class="card-header py-3">
                        <h2>TOTAL DE PEDIDOS</h2>
                    </div>
                    <div class="card-body text-start">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr >
                                    <?php
                                      $pedidos = $conn->query("SELECT COUNT('id_pedido') AS total_pedido FROM pedidos");
                                      $data = $pedidos->fetch_assoc();
                                      echo "<h2>Total de pedidos feitos : " . $data['total_pedido'] . "</h2>";{
                                            while ($registro = $pedidos -> fetch_array()) {
                                               $quantidade = $pedidos;
                                               $quantidade = ['pedidos'];
                                            }
                                        }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                </div>       
            </div>
        </div>
                                
                                </tr> 
            </div>   

            <div class="row justify-content row-cols-1 row-cols-md-4 mb-5 text-center">
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sw">
                    <div class="card-header py-3">
                        <h2>VALOR ARRECADADO</h2>
                    </div>
                    <div class="card-body text-start">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr >
                                    <?php
                                      $pedidos = $conn->query("SELECT COUNT(id) as total_pedido, SUM(total) as total_pago from pedidos ");
                                      $data = $pedidos->fetch_assoc();
                                      echo "<h2>valor arrecadado: " . $data['total_pago'] . "</h2>";{
                                            while ($registro = $pedidos -> fetch_array()) {
                                               $quantidade = $pedidos;
                                               $quantidade = ['pedidos'];
                                            }
                                        }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                </div>       
            </div>
        </div>
                                
                                </tr> 
            </div>   
            <div class="row justify-content row-cols-1 row-cols-md-4 mb-5 text-center">
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sw">
                    <div class="card-header py-3">
                        <h2>salgados</h2>
                    </div>
                    <div class="card-body text-start">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr >
                                    <?php
                                      $pedidos = $conn->query("SELECT COUNT(id) AS tipos_de_salgados FROM salgados; ");
                                      $data = $pedidos->fetch_assoc();
                                      echo "<h2>opções de salgados: " . $data['tipos_de_salgados'] . "</h2>";{
                                            while ($registro = $pedidos -> fetch_array()) {
                                               $quantidade = $pedidos;
                                               $quantidade = ['pedidos'];
                                            }
                                        }
                                    ?>
                            </tbody>
                        </table>
                    </div>
                </div>       
            </div>
        </div>
                           
                                </tr> 
                                <div>
            </div>   
            <div class="col">
                <div class="card mb-4 rounded-3 shadow-sw">
                    <div class="card-header py-3">
                        <h2>PEDIDOS POR CLIENTES</h2>
                    </div>
                    <div class="card-body text-center">
                        <?php
                            include 'grafpedcli.php';
                        ?>
                    </div>
                </div> 
</html>