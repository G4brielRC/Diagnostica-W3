<!DOCTYPE php>
<php lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Formulário de Contato</title>
   

<style>
    /* Reset básico */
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


/* Tabela */
h1 {
    text-align: center;
    margin-bottom: 20px;
    margin-top: 20px;
    color: #222;
}

/* =========================
   FORMULÁRIO
========================= */
.form-container {
    width: 90%;
    max-width: 550px;
    margin: auto;
    margin-top: 40px;
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.form-container h2 {
    color: #222;
    margin-bottom: 5px;
    text-align: center;
}

.form-container p {
    color: #555;
    font-size: 0.9rem;
    margin-bottom: 20px;
    text-align: center;
}

form label {
    display: block;
    text-align: left;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}

form input,
form select,
form textarea {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 0.95rem;
}

form input[type="submit"] {
    background-color: rgb(216, 45, 2);
    color: white;
    border: none;
    cursor: pointer;
    margin-top: 20px;
    font-size: 1rem;
    font-weight: bold;
    border-radius: 25px;
    padding: 10px 25px;
    transition: transform 0.3s ease;
}


footer
{
    background-color: #222;
    color: white;
    text-align: center;
    padding: 20px 0;
    margin-top: 130px;
    position: relative;
    bottom: 0;
    width: 100%;
}



/* =========================
   RESPONSIVIDADE
========================= */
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

    <!-- CONTEÚDO -->
    <main class="form-container">
        <h2>Formulário de Contato</h2>
        <p>Preencha os campos abaixo para enviar sua mensagem ou dúvida.</p>

        <form action="#" method="post" enctype="multipart/form-data">
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome completo" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

            <label for="telefone">Telefone:</label>
            <input type="tel" id="telefone" name="telefone" placeholder="(XX) XXXXX-XXXX" pattern="\(\d{2}\)\s\d{4,5}-\d{4}" required>

            <label for="assunto">Assunto:</label>
            <select id="assunto" name="assunto" required>
                <option value="">Selecione</option>
                <option value="duvida">Dúvida</option>
                <option value="elogio">Elogio</option>
                <option value="reclamacao">Reclamação</option>
                <option value="outro">Outro</option>
            </select>

            <label for="mensagem">Mensagem:</label>
            <textarea id="mensagem" name="mensagem" rows="5" placeholder="Digite sua mensagem" required></textarea>

            

            <input type="submit" value="Enviar Mensagem">
        </form>
    </main>
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Paulistão. Todos os direitos reservados.</p>
        </div>
    </footer>
</body>
</php>