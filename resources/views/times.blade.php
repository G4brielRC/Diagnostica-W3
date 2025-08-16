<!DOCTYPE php>
<php lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Times - Paulistão 2025</title>
   

    <style>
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

/* LISTA DE CLUBES */
.clubes-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 20px;
    padding: 20px;
}

.clube-card {
    background: white;
    padding: 15px;
    text-align: center;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.clube-card img {
    width: 80px;
    height: auto;
    margin-bottom: 10px;
}

.clube-card:hover {
    transform: scale(1.05);
}

/* RODAPÉ */
footer {
    background-color: #222;
    color: white;
    text-align: center;
    padding: 15px;
}

    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav id="top">
        <img src="{{asset('assets/img/Paulistao.png')}}" alt="Logo Paulistão" id="logo">
        <div class="nav-links">
            <button onclick="location.href='/'">CAMPEONATO</button>
            <button onclick="location.href='/times'">TIMES</button>
            <button onclick="location.href='/tabela'">TABELA</button>
            <button onclick="location.href='/form'">FORMULÁRIO</button>

        </div>
    </nav>

    <header class="header">
        <h1>Clubes do Paulistão 2025</h1>
        <p>Confira os 16 times que disputam a competição</p>
    </header>

    <!-- LISTA DE TIMES -->
    <section class="clubes-container">

        <div class="clube-card">
            <img src="{{ asset('assets/img/corinthians.png') }}" alt="Corinthians">
            <h3>Corinthians</h3>
            <p>São Paulo</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/palmeiras.png') }}" alt="Palmeiras">
            <h3>Palmeiras</h3>
            <p>São Paulo</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/santos.png') }}" alt="Santos">
            <h3>Santos</h3>
            <p>Santos</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/sao_paulo.png') }}" alt="São Paulo">
            <h3>São Paulo</h3>
            <p>São Paulo</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/agua_santa.png') }}" alt="Água Santa">
            <h3>Água Santa</h3>
            <p>Diadema</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/portuguesa.png') }}" alt="Portuguesa">
            <h3>Portuguesa</h3>
            <p>São Paulo</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/mirassol.png') }}" alt="Mirassol">
            <h3>Mirassol</h3>
            <p>Mirassol</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/inter.png') }}" alt="Inter de Limeira">
            <h3>Inter de Limeira</h3>
            <p>Limeira</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/bragantino.png') }}" alt="RB Bragantino">
            <h3>RB Bragantino</h3>
            <p>Bragança Paulista</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/ponte.png') }}" alt="Ponte Preta">
            <h3>Ponte Preta</h3>
            <p>Campinas</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/guarani.png') }}" alt="Guarani">
            <h3>Guarani</h3>
            <p>Campinas</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/velo.png') }}" alt="Velo Clube">
            <h3>Velo Clube</h3>
            <p>Rio Claro</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/novorizontino.png') }}" alt="Novorizontino">
            <h3>Novorizontino</h3>
            <p>Novorizonte</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/botafogo.png') }}" alt="Botafogo-SP">
            <h3>Botafogo-SP</h3>
            <p>Ribeirão Preto</p>
        </div>

        <div class="clube-card">
            <img src="{{ asset('assets/img/sao_bernardo.png') }}" alt="São Bernardo">
            <h3>São Bernardo</h3>
            <p>São Bernardo do Campo</p>
        </div>

        <div class="clube-card">
            <img src=" {{ asset('assets/img/noroeste.png') }}" alt="Noroeste">
            <h3>Noroeste</h3>
            <p>Baixada Santista</p>
        </div>

    </section>

    <!-- RODAPÉ -->
    <footer>
        <p>&copy; 2025 Paulistão. Todos os direitos reservados.</p>
    </footer>

</body>
</php>