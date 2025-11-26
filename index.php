<?php
// Conexão com o banco de dados
$conn = new mysqli("localhost", "root", "", "flash_entrega");
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

// Aqui é para Inserir serviço
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['titulo'], $_POST['descricao'], $_POST['preco'])) {
    $titulo = $conn->real_escape_string($_POST['titulo']);
    $descricao = $conn->real_escape_string($_POST['descricao']);
    $preco = $conn->real_escape_string($_POST['preco']);
    $imagemDestino = "img/sem-imagem.jpg";

    $conn->query("INSERT INTO servicos (titulo, descricao, preco, imagem) 
                  VALUES ('$titulo','$descricao','$preco','$imagemDestino')");
    $mensagem_servico = "Serviço cadastrado com sucesso!";
}

// Esse e para Inserir contato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nome'], $_POST['email'], $_POST['mensagem'])) {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $mensagem = $conn->real_escape_string($_POST['mensagem']);

    $conn->query("INSERT INTO contatos (nome, email, mensagem) VALUES ('$nome', '$email', '$mensagem')");
    $mensagem_sucesso = "Mensagem enviada com sucesso!";
}

// Carregar os serviços
$servicos = $conn->query("SELECT * FROM servicos ORDER BY data_criacao DESC");

// Carregar depoimentos
$depoimentos = $conn->query("SELECT * FROM contatos ORDER BY data_envio DESC");

?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Flash Entrega</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
html { scroll-behavior: smooth; }
.carousel-img { height: 650px; width: 100%; object-fit: cover; }
.carousel-caption { background: rgba(0,0,0,0.5); padding: 10px; border-radius: 5px; }
.card-img-top { height: 200px; object-fit: cover; }
</style>
</head>
<body>

<!-- Aqui fica a parte do NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="#">
      <img src="logo.jpg" alt="Logo" height="40">
      <span class="ms-2">Flash Entrega</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#servicos">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#empresa">Empresa</a></li>
        <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Aqui temos o CARROSSEL com as imagens dos serviços -->
<div id="carouselExample" class="carousel slide position-relative" data-bs-ride="carousel">
<div class="carousel-inner">
<div class="carousel-item active">
<img src="Entrega local.jpg" class="d-block w-100 carousel-img" alt="Serviço 1">
<div class="carousel-caption d-none d-md-block">
<h5>Entrega Rápida e Segura</h5>
<p>Atendemos toda a região com qualidade.</p>
</div>
</div>

<div class="carousel-item">
<img src="Entrega interestadual.webp" class="d-block w-100 carousel-img" alt="Serviço 2">
<div class="carousel-caption d-none d-md-block">
<h5>Transporte Interestadual</h5>
<p>Segurança e agilidade entre cidades.</p>
</div>
</div>

<div class="carousel-item">
<img src="3 img.jpg" class="d-block w-100 carousel-img" alt="Serviço 3">
<div class="carousel-caption d-none d-md-block">
<h5>Itens Frágeis</h5>
<p>Manuseio especializado para cargas delicadas.</p>
</div>
</div>
</div>

<button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>
</div>

<!-- Essa é a SEÇÃO SERVIÇOS -->
<section id="servicos" class="container my-5">
<h2 class="mb-4 text-center">Serviços</h2>

<?php if(isset($mensagem_servico)): ?>
<div class="alert alert-success"><?= $mensagem_servico ?></div>
<?php endif; ?>

<!-- Formulário para cadastrar o serviço-->
<div class="mb-4 border p-3 rounded bg-light">
<h5>Cadastrar novo serviço:</h5>
<form method="post">
<div class="mb-3">
<label class="form-label">Título</label>
<input type="text" name="titulo" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Descrição</label>
<textarea name="descricao" class="form-control" rows="2" required></textarea>
</div>

<div class="mb-3">
<label class="form-label">Preço (R$)</label>
<input type="number" step="0.01" name="preco" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">Cadastrar Serviço</button>
</form>
</div>

<!-- LISTA DOS SERVIÇOS -->
<div class="row g-4">
<?php if($servicos->num_rows > 0): ?>
<?php while($s = $servicos->fetch_assoc()): ?>
<div class="col-md-4">
<div class="card h-100">
<img src="<?= $s['imagem'] ?>" class="card-img-top">

<div class="card-body">
<h5 class="card-title"><?= $s['titulo'] ?></h5>
<p><?= $s['descricao'] ?></p>
<p><strong>R$ <?= number_format($s['preco'],2,',','.') ?></strong></p>

<!-- Aqui é para as CURTIDAS DO SERVIÇO -->
<p><strong>Curtidas: <?= $s['curtidas'] ?></strong></p>

<a href="curtir_servico.php?id=<?= $s['id'] ?>" class="btn btn-outline-primary btn-sm">
Curtir
</a>

</div>
</div>
</div>
<?php endwhile; ?>

<?php else: ?>
<p class="text-center">Nenhum serviço cadastrado ainda.</p>
<?php endif; ?>
</div>
</section>

<!-- SOBRE A EMPRESA - Aqui temos um pequeno resumo -->
<section id="empresa" class="bg-light py-5">
<div class="container">
<h2 class="mb-4 text-center text-md-start">Sobre a Empresa</h2>

<div class="row">
<div class="col-12 col-md-8">
<p class="text-justify mb-3">
A <strong>Flash Entrega</strong> é uma empresa especializada em soluções de transporte e logística, oferecendo serviços rápidos, seguros e eficientes. Atuamos com foco total na satisfação do cliente, garantindo que cada entrega seja realizada com profissionalismo, agilidade e responsabilidade.
Contamos com equipe preparada, estrutura moderna e processos otimizados para atender desde pequenas encomendas até cargas maiores, sempre prezando pela pontualidade e integridade dos itens transportados.
Nosso compromisso é proporcionar uma experiência de entrega confiável e transparente, conectando pessoas e empresas de forma simples, prática e eficiente.
</p>
</div>

<div class="col-12 col-md-4">
<div class="border p-3 bg-white rounded">
<p><strong>Endereço:</strong> Avenida Nereu Ramos...</p>
<p><strong>Telefone:</strong> (49) 99926-7322</p>

<iframe src="https://www.google.com/maps?q=Av.+Nereu+Ramos,+3777D,+Chapecó,+SC&output=embed"
width="100%" height="200" style="border:0;"></iframe>
</div>
</div>
</div>
</div>
</section>

<!--CONTATO -->
<section id="contato" class="container my-5">
<h2 class="mb-3">Fale Conosco</h2>

<?php if(isset($mensagem_sucesso)): ?>
<div class="alert alert-success"><?= $mensagem_sucesso ?></div>
<?php endif; ?>

<form method="post">
<div class="mb-3">
<label class="form-label">Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">E-mail</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Mensagem</label>
<textarea name="mensagem" class="form-control" rows="3" required></textarea>
</div>

<button type="submit" class="btn btn-primary">Enviar</button>
</form>
</section>

<!--DEPOIMENTOS COM CURTIR-->
<section id="depoimentos" class="container my-5">
<h2 class="mb-4 text-center">Depoimentos</h2>

<div class="row g-4">
<?php if($depoimentos->num_rows > 0): ?>
<?php while($d = $depoimentos->fetch_assoc()): ?>

<div class="col-md-6">
<div class="card h-100">
<div class="card-body">

<h5><?= $d['nome'] ?></h5>
<p><?= nl2br($d['mensagem']) ?></p>

<p class="text-muted"><?= date("d/m/Y H:i", strtotime($d['data_envio'])) ?></p>

<!-- CURTIDAS DOS DEPOIMENTOS - Aqui fica a parte de curtir-->
<p><strong>Curtidas: <?= $d['curtidas'] ?></strong></p>

<a href="curtir_depoimento.php?id=<?= $d['id'] ?>" class="btn btn-outline-success btn-sm">
Curtir
</a>

</div>
</div>
</div>

<?php endwhile; ?>
<?php else: ?>
<p class="text-center">Nenhum depoimento cadastrado ainda</p>
<?php endif; ?>
</div>
</section>

<footer class="bg-primary text-white text-center py-3">
2025 - Flash Entrega
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
