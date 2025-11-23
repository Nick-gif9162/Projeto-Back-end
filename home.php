<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Encanto do Pão - Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="CSS/estilos.css">
<link rel="stylesheet" href="CSS/navbar_estilo.css">
<link rel="stylesheet" href="CSS/acessibilidade.css">
<link rel="stylesheet" href="CSS/PopUp_login.css">
<link rel="stylesheet" href="CSS/home.css">

</head>
<body>

<?php include 'navbar.php'; ?>

<section class="foco d-flex align-items-center justify-content-center">
  <h1 class="text-center text-white">Bem-vindo à Padaria Artesanal</h1>
</section>

<div class="accessibility-panel">
  <i class="fas fa-moon btn" id="darkModeToggle" aria-label="Alternar para modo escuro"></i>
  <i class="fas fa-search-plus btn" id="increaseFontSize" aria-label="Aumentar fonte"></i>
  <i class="fas fa-search-minus btn" id="decreaseFontSize" aria-label="Diminuir fonte"></i>
</div>

<main class="container py-5">

  <section id="sobre" class="py-5">
    <div class="row align-items-center">
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="imagens/sobrenos.jpg" alt="Padaria artesanal" class="img-fluid rounded shadow">
      </div>
      <div class="col-md-6">
        <h3>Nossa História</h3>
        <p>A <strong>Encanto do Pão</strong> é uma padaria artesanal, produzindo pães com fermentação natural Levain, sem aditivos químicos.</p>
        <p>O pão natural possui menos glúten e lactobacilos exclusivos, garantindo sabor e durabilidade.</p>
        <p>O tempo de preparo estendido permite um produto consumível por vários dias sem perder qualidade.</p>
      </div>
    </div>
  </section>

  <section id="valores" class="py-5 text-center">
    <h2>Nossos Valores</h2>
    <div class="row mt-4">
      <div class="col-md-4 mb-3">
        <h4>Qualidade</h4>
        <p>Ingredientes selecionados e sabor inigualável.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h4>Frescura</h4>
        <p>Todos os produtos são preparados no dia.</p>
      </div>
      <div class="col-md-4 mb-3">
        <h4>Compromisso</h4>
        <p>Atendimento com dedicação e carinho.</p>
      </div>
    </div>
  </section>

  <section id="categorias" class="py-5">
    <h2 class="text-center mb-4">Nosso Cardápio</h2>
    <div class="row g-4">
      <div class="col-12 col-md-4">
        <button class="card h-100 shadow rounded-4 border-0 text-start p-0 hover-scale" style="background:#DEB887;" onclick="window.location.href='cardapio.php'">
          <img src="https://i.panelinha.com.br/i1/228-bk-7824-blog-ayu1111.webp" class="card-img-top rounded-top-4" alt="Café da Manhã">
          <div class="card-body">
            <h5 class="card-title">Café da Manhã</h5>
            <p class="card-text">Comece bem o dia com nossas delícias matinais.</p>
          </div>
        </button>
      </div>
      <div class="col-12 col-md-4">
        <button class="card h-100 shadow rounded-4 border-0 text-start p-0 hover-scale" style="background:#DEB887;" onclick="window.location.href='cardapio.php'">
          <img src="https://www.coisasdaleia.com.br/wp-content/uploads/2015/06/opcao-de-almoco-1.jpg" class="card-img-top rounded-top-4" alt="Almoço">
          <div class="card-body">
            <h5 class="card-title">Almoço</h5>
            <p class="card-text">Pratos quentinhos e variados para sua tarde.</p>
          </div>
        </button>
      </div>
      <div class="col-12 col-md-4">
        <button class="card h-100 shadow rounded-4 border-0 text-start p-0 hover-scale" style="background:#DEB887;" onclick="window.location.href='cardapio.php'">
          <img src="https://www.falamart.com.br/wp-content/uploads/2021/08/bebidas-aperitivas.jpg" class="card-img-top rounded-top-4" alt="Bebidas">
          <div class="card-body">
            <h5 class="card-title">Bebidas</h5>
            <p class="card-text">Refresque-se com nossas opções geladinhas.</p>
          </div>
        </button>
      </div>
    </div>
  </section>

  <section id="produtos" class="py-5 text-center">
    <h2 class="mb-4">Nossos Produtos</h2>
    <p class="text-muted mb-5">
      Todos os produtos são artesanais, livres de aditivos e produzidos com ingredientes locais sempre que possível.
    </p>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-bread-slice"></i></div>
          <h5 class="fw-bold">Pães de Fermentação Natural</h5>
          <p>Linha completa de pães artesanais. Faça seu pedido online.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-mug-hot"></i></div>
          <h5 class="fw-bold">Café da Manhã "O Dia Todo"</h5>
          <p>All Day Breakfast, combos servidos durante todo o dia.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-utensils"></i></div>
          <h5 class="fw-bold">Lanches & Refeições</h5>
          <p>Mais de 20 opções de lanches e refeições servidos diariamente.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-coffee"></i></div>
          <h5 class="fw-bold">Carta de Cafés</h5>
          <p>Cafés moídos na hora e encapsulados.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-egg"></i></div>
          <h5 class="fw-bold">Brusquetas, Saladas & Omeletes</h5>
          <p>Servidos durante todo o dia.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="produto-item p-4 h-100">
          <div class="icon-circle mx-auto mb-3"><i class="fas fa-wine-glass-alt"></i></div>
          <h5 class="fw-bold">Sucos, Bebidas & Delicatessen</h5>
          <p>Produtos parceiros artesanais e bebidas variadas.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <h2 class="mb-4">Nossos melhores comentários:</h2>
    <form id="CommentForm" class="mb-4">
      <div class="mb-3">
        <label for="username" class="form-label">🚹 Nome:</label>
        <input type="text" class="form-control" id="username" placeholder="Seu nome..." required>
      </div>
      <div class="mb-3">
        <label for="comment" class="form-label">Comentário:</label>
        <textarea class="form-control" id="comment" rows="3" placeholder="Escreva seu comentário..." required></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Enviar comentário</button>
    </form>
    <div id="commentList"></div>
  </section>

</main>

<div id="footer-container"></div>

<div class="overlay" id="overlay">
  <div class="popup">
    <span class="fechar" onclick="fecharPopup()">&times;</span>
    <h2>Entrar</h2>
    <p>Faça login para acessar sua conta!</p>
    <input type="text" id="usuario" placeholder="E-mail">
    <input type="password" id="senha" placeholder="Senha">
    <label><input type="checkbox" id="lembrar"> Lembrar-me</label>
    <button onclick="login()">LOGIN</button>
    <p class="mensagem" id="mensagem"></p>
    <div class="link">
      <p>Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
  </div>
</div>

<script src="JS/acessibilidade.js"></script>
<script src="JS/comentarios.js"></script>
<script src="NavScript.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  window.addEventListener("DOMContentLoaded", function () {
    document.getElementById("footer-container").innerHTML = `
      <footer class="mt-5 py-4 text-center" style="background-color: var(--cor-primaria); color:white; border-top-left-radius:20px; border-top-right-radius:20px;">
        <p>© 2025 Encanto do Pão - Todos os direitos reservados</p>
      </footer>
    `;
  });
</script>

</body>
</html>