<!DOCTYPE php>
<php lang="pt-BR">
<head>
    <title>Paulistão 2025</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">



    <style>
    
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}

/* NAVBAR */
nav {
    background-color: #222;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px;
}

#logo {
    height: 50px;
}

.nav-links button {
    background: none;
    border: none;
    color: white;
    padding: 10px 15px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s;
}

.nav-links button:hover {
    background: #444;
    border-radius: 5px;
}

/* CABEÇALHO */
.header {
    text-align: center;
    padding: 20px;
    background-color: rgb(216, 45, 2);
    color: #000;
}

.header h1 {
    margin: 0;
}

.header p {
    margin-top: 5px;
}


/* =========================
   BANNER
========================= */
.banner {
    position: relative;
    width: 100%;
    height: 600px; /* altura fixa como estava antes */
    overflow: hidden;
}

.banner-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover; /* faz a imagem cobrir a div inteira */
    z-index: 0;
}

.banner-content {
    position: relative;
    z-index: 1; /* coloca o texto acima da imagem */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
}

.banner-text {
    font-size: 3rem;
    font-weight: bold;
    color: white;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    text-align: center;
}


.conteudo {
    width: 90%;
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.conteudo h2 {
    margin-bottom: 15px;
    color: #222;
}

.conteudo p {
    margin-bottom: 15px;
    text-align: justify;
    line-height: 1.6;
}

#imagem-conteudo {
    display: block;
    margin: 20px auto;
    max-width: 100%;
    border-radius: 8px;
}

#subtitulo {
    text-align: center;
    font-style: italic;
    font-size: 0.9rem;
    color: #555;
}


footer {
    margin-top: 100px;
    text-align: center;
    padding: 20px;
    background-color: #222;
    color: white;
    position: relative;
    bottom: 0;
    width: 100%;
}

@media (max-width: 768px) {
    nav {
        flex-direction: column;
        height: auto;
        padding: 10px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
        margin-top: 10px;
    }

    .banner {
        height: 400px;
    }
    
    .banner-text h1 {
        font-size: 1.8rem;
    }

    .banner-text p {
        font-size: 1rem;
    }

    .conteudo {
        padding: 15px;
    }
}
    </style>
</head>

<body>
  
    <nav id="top">
        <img src="{{asset('assets/img/Paulistao.png')}}" alt="Logo Paulistão" id="logo">
    

        <div class="nav-links">
    

            <button onclick="location.href='/'">CAMPEONATO</button>
            <button onclick="location.href='/times'">TIMES</button>
            <button onclick="location.href='/tabela'">TABELA</button>
            <button onclick="location.href='/form'">FORMULÁRIO</button>




        </div>
    </nav>


    
    <!-- Na seção do banner, substitua por: -->
    <section class="banner">
    <img src="{{ asset('assets/img/banner.png') }}" alt="Banner Paulistão 2025" class="banner-img">
    <div class="banner-content">
        <p class="banner-text">PAULISTÃO Sicredi 2025</p>
    </div>
</section>


    <hr>

    <main class="conteudo">
        <h2 id="campeonato">Sobre o Campeonato</h2>
        <p>O Campeonato Paulista de Futebol, mais conhecido como Campeonato Paulista ou ainda Paulistão, é a competição
            profissional desse esporte no estado de São Paulo.
            Organizada pela Federação Paulista de Futebol desde 1941, é a liga de futebol mais antiga do Brasil, sendo
            realizada ininterruptamente desde 1902.
            Seu atual campeão é o Corinthians, vencedor da edição de 2025, quando conquistou seu trigésimo primeiro
            título na competição.</p>

        <img id="imagem-conteudo" src="{{ asset('assets/img/campeao.webp') }}" alt="xxx">
        <p id="subtitulo">Corinthians erguendo a taça após derrotar o rival Palmeiras na final do Campeonato Paulista</p>
    </main>


    <!-- Rodapé -->
     <footer>
        <div class="footer-container">
            <p>&copy; 2025 Paulistão. Todos os direitos reservados.</p>
        </div>
    </footer>
</body>


</php>