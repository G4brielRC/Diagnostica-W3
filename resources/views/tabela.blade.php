
<!DOCTYPE php>
<php lang="pt-BR">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paulistão 2025</title>


    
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


/* Tabela */
h1 {
    text-align: center;
    margin-bottom: 20px;
    margin-top: 20px;
    color: #222;
}

table {
    width: 95%;
    margin: auto;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 10px;
    border: 1px solid #ccc;
    text-align: center;
}

th {
    background-color: #222;
    color: white;
}

caption {
    font-weight: bold;
    margin: 10px 0;
}

/* Alterna cor de linhas */
tbody tr:nth-child(even) {
    background-color: #f1f1f1;
}

/* RODAPÉ */
footer {
    background-color: #222;
    margin-top: 40px;
    color: white;
    text-align: center;
    padding: 15px;
}


/* Responsividade */
@media (max-width: 768px) {
    nav {
        flex-direction: column;
        height: auto;
        padding: 10px;
    }

    .nav-links {
        flex-wrap: wrap;
        justify-content: center;
    }

    .nav-links button {
        font-size: 0.8rem;
        padding: 8px 15px;
    }

    table {
        font-size: 0.85rem;
    }
}


</style>

</head>


<body>
    <nav id="top">
        <img src="{{asset('assets/Paulistao.png')}}" alt="Logo Paulistão" id="logo">


        <div class="nav-links">
           <!-- <button onclick="location.href='#campeonato'">CAMPEONATO</button>
            <button onclick="location.href='#times'">TIMES</button>
            <button onclick="location.href='#tabela'">TABELA</button>
            <button onclick="location.href='#formulario'">FORMULÁRIO</button> -->

            <button onclick="location.href='/'">CAMPEONATO</button>
            <button onclick="location.href='/times'">TIMES</button>
            <button onclick="location.href='/tabela'">TABELA</button>
            <button onclick="location.href='/form'">FORMULÁRIO</button>


        </div>
    </nav>


    <main>
        <h1>Paulistão 2025 - Classificação</h1>


        <table id="tabela">
            <caption>Tabela Atualizada</caption>
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>Time</th>
                    <th>Pts</th>
                    <th>J</th>
                    <th>V</th>
                    <th>E</th>
                    <th>D</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Corinthians</td>
                    <td>27</td>
                    <td>12</td>
                    <td>8</td>
                    <td>3</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>São Bernardo</td>
                    <td>23</td>
                    <td>12</td>
                    <td>7</td>
                    <td>2</td>
                    <td>3</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Palmeiras</td>
                    <td>23</td>
                    <td>12</td>
                    <td>7</td>
                    <td>5</td>
                    <td>1</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Ponte Preta</td>
                    <td>22</td>
                    <td>12</td>
                    <td>6</td>
                    <td>4</td>
                    <td>2</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>São Paulo</td>
                    <td>19</td>
                    <td>12</td>
                    <td>5</td>
                    <td>4</td>
                    <td>3</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Santos</td>
                    <td>18</td>
                    <td>12</td>
                    <td>5</td>
                    <td>3</td>
                    <td>4</td>
                </tr>
                <tr>
                    <td>7</td>
                    <td>Novorizontino</td>
                    <td>18</td>
                    <td>12</td>
                    <td>4</td>
                    <td>6</td>
                    <td>2</td>
                </tr>
                <tr>
                    <td>8</td>
                    <td>Mirassol</td>
                    <td>17</td>
                    <td>12</td>
                    <td>5</td>
                    <td>2</td>
                    <td>5</td>
                </tr>
                <tr>
                    <td>9</td>
                    <td>Bragantino</td>
                    <td>17</td>
                    <td>12</td>
                    <td>5</td>
                    <td>2</td>
                    <td>5</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td>Guarani</td>
                    <td>13</td>
                    <td>12</td>
                    <td>3</td>
                    <td>4</td>
                    <td>5</td>
                </tr>
                <tr>
                    <td>11</td>
                    <td>Velo Clube</td>
                    <td>13</td>
                    <td>12</td>
                    <td>3</td>
                    <td>4</td>
                    <td>5</td>
                </tr>
                <tr>
                    <td>12</td>
                    <td>Portuguesa</td>
                    <td>13</td>
                    <td>12</td>
                    <td>2</td>
                    <td>7</td>
                    <td>3</td>
                </tr>
                <tr>
                    <td>13</td>
                    <td>Botafogo-SP</td>
                    <td>11</td>
                    <td>12</td>
                    <td>2</td>
                    <td>5</td>
                    <td>5</td>
                </tr>
                <tr>
                    <td>14</td>
                    <td>Noroeste</td>
                    <td>12</td>
                    <td>12</td>
                    <td>1</td>
                    <td>5</td>
                    <td>6</td>
                </tr>
                <tr>
                    <td>15</td>
                    <td>Água Santa</td>
                    <td>7</td>
                    <td>12</td>
                    <td>1</td>
                    <td>4</td>
                    <td>7</td>
                </tr>
                <tr>
                    <td>16</td>
                    <td>Inter de Limeira</td>
                    <td>7</td>
                    <td>12</td>
                    <td>0</td>
                    <td>7</td>
                    <td>5</td>
                </tr>
            </tbody>
        </table>
    </main>
    <footer>
        <div class="footer-container">
            <p>&copy; 2025 Paulistão. Todos os direitos reservados.</p>
        </div>
    </footer>
</body>


</php>
