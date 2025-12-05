<?php






?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Login</title>
</head>
<body>
    <header>
        <div class="navbar">
            <a href="index.php"><h3 class="navbar-btn">Home</h3></a>
            <a href="about.php"><h3 class="navbar-btn">About</h3></a>
            <a href="login.php"><h3 class="navbar-btn">Login</h3></a>
        </div>
    </header>

    <div class=tela>
        <div class="ballon">
            <form action="GET" class="dados_login">
                <h2>LOGIN</h2>
                <p class="texto">Email:
                <input type="email" name="email" class="caixa_email">
                </p>
                <p class="texto">Senha:
                <input type="password" name="senha" class="caixa_senha">
                </p>
                <button type="button">Entrar</button>
            </form>

        </div>
    </div>

</body>
</html>