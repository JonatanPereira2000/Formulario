<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="css/style.css" />

  <title>Novo Usuario</title>
</head>

<body>
  <div class="container">
    <section class="header">
      <h2>Nova Conta</h2>
    </section>

    <form id="form" class="form" method="POST" action="index.php">
      <input type="hidden" name="acao" value="cadastrar">
      <div class="form-content">
        <label for="username">Nome do usuário</label>
        <input type="text" id="username" name="txtnome" placeholder="Digite o nome do usuário..."/>
        <!-- <a>Aqui vai a mensagem de erro...</a> -->
      </div>

      <div class="form-content">
        <label for="email">Email</label>
        <input type="email" id="email" name="txtemail" placeholder="Digite o seu Email..." />
        <!-- <a>Aqui vai a mensagem de erro...</a> -->
      </div>

      <div class="form-content">
        <label for="password">Senha</label>
        <input type="password" id="password" name="txtpassword" placeholder="Digite a sua senha..." />
        <!-- <a>Aqui vai a mensagem de erro...</a> -->
      </div>

      <div class="form-content">
        <label for="password-confirmation">Confirmação de senha</label>
        <input type="password" id="password-confirmation" name="txtconfirmarsenha" placeholder="Digite a sua senha novamente..." />
        <!-- <a>Aqui vai a mensagem de erro...</a> -->
      </div>

      <button type="submit" value="cadastrar">Cadastrar</button>

    </form>
  </div>
</body>

</html>