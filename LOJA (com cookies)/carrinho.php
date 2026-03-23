<?php
session_start();
 
error_reporting(E_ALL);
ini_set('display_errors', 1);
 
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit();
}
 
if (!isset($_SESSION["carrinho"])) {
    $_SESSION["carrinho"] = [];
}
 
// REMOVER
if (isset($_POST["remover"])) {
    $id = $_POST["remover"];
 
    if (isset($_SESSION["carrinho"][$id])) {
        $_SESSION["carrinho"][$id]--;
 
        if ($_SESSION["carrinho"][$id] <= 0) {
            unset($_SESSION["carrinho"][$id]);
        }
    }
 
    header("Location: carrinho.php");
    exit();
}
 
if (isset($_POST["finalizar"])) {
   
    $seu_numero = "5513974061866";
   
    $_SESSION["carrinho"] = [];
 
    $link_whatsapp = "https://api.whatsapp.com/send?phone=" . $seu_numero;
   
    echo "<script>window.location.href = '$link_whatsapp';</script>";
    exit();
}
 
$produtos = [
    1 => ['nome'=>'Pelúcia Kuromi','preco'=>120, 'imagem' => 'https://i.pinimg.com/736x/b4/0c/3d/b40c3d6c32f1d90a4b3cf1367fbf368e.jpg'],
    2 => ['nome'=>'Caneca My Melody','preco'=>60, 'imagem' => 'https://i.pinimg.com/736x/06/e8/56/06e8564cc164f1c31e564c5da74f6659.jpg'],
    3 => ['nome'=>'Mochila Hello Kitty','preco'=>180, 'imagem' => 'https://i.pinimg.com/736x/0b/0b/92/0b0b924df87eecb1861c0cd0541477d3.jpg']
];
?>
 
<!DOCTYPE html>
<html>
<head>
    <title>Carrinho - SIS STORE</title>
    <link rel="icon" href= SIS.STORE(3).png>
    <style>
        body { font-family: Arial; background:#f5e6ff; text-align:center; padding: 20px; }
        .item-carrinho {
            background: white;
            margin: 10px auto;
            padding: 15px;
            border-radius: 15px;
            width: 350px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .item-carrinho img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; }
        .total-box { font-size: 20px; font-weight: bold; color: #a64dff; margin: 20px; }
        .botao-remover {
            background-color: #ff8fa3; color: white; border: none;
            padding: 5px 10px; border-radius: 10px; cursor: pointer;
        }
        .btn-finalizar {
            background: #741570;
            color: white; border: none;
            padding: 15px 30px; border-radius: 25px;
            font-size: 18px; cursor: pointer; font-weight: bold;
        }
        .btn-finalizar:hover { background: #8c1280; }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
 
<h2>🛒 Seu Carrinho</h2>
 
<?php
$total = 0;
 
if (empty($_SESSION["carrinho"])) {
    echo "<p>O carrinho está vazio!</p>";
} else {
    foreach ($_SESSION["carrinho"] as $id => $quantidade) {
        if (isset($produtos[$id])) {
            $p = $produtos[$id];
            $total += $p['preco'] * $quantidade;
            ?>
            <div class="item-carrinho">
                <img src="<?php echo $p['imagem']; ?>">
                <div>
                    <strong><?php echo $p['nome']; ?></strong><br>
                    Qtd: <?php echo $quantidade; ?><br>
                    R$ <?php echo $p['preco']; ?>
                </div>
                <form method="post">
                    <input type="hidden" name="remover" value="<?php echo $id; ?>">
                    <button type="submit" class="botao-remover">❌</button>
                </form>
            </div>
            <?php
        }
    }
    echo "<div class='total-box'>Total: R$ " . $total . "</div>";
    ?>
   
    <form method="post">
        <button type="submit" name="finalizar" class="btn-finalizar">📱 Finalizar no WhatsApp</button>
    </form>
<?php } ?>
 
<br>
<a href="dashboard.php" style="color: #a64dff; text-decoration: none; font-weight: bold;">⬅ Voltar para a loja</a>
 
</body>
</html>