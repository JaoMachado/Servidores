<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servidor de Integração - TCC</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.05);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            max-width: 800px;
        }
        h1 { margin-bottom: 10px; font-size: 2.5em; }
        p { color: #a0a0a0; margin-bottom: 40px; }
        
        .grid-menu {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            border-radius: 15px;
            text-decoration: none;
            color: white;
            transition: transform 0.3s, background 0.3s;
            border: 1px solid transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.2);
            border-color: #4CAF50;
        }

        .icon { font-size: 40px; margin-bottom: 15px; }
        .title { font-weight: bold; font-size: 1.2em; margin-bottom: 5px; }
        .desc { font-size: 0.9em; color: #ccc; }

        /* Cores especificas para cada card */
        .wp:hover { border-color: #21759b; }
        .php:hover { border-color: #8892bf; }
        .java:hover { border-color: #f89820; }
    </style>
</head>
<body>

    <div class="container">
        <h1>Central de Projetos</h1>
        <p>Servidor Ubuntu 24.04 | Apache | Tomcat | MariaDB</p>

        <div class="grid-menu">
            <a href="/wordpress" class="card wp">
                <div class="icon">📝</div>
                <div class="title">Documentação (CMS)</div>
                <div class="desc">WordPress rodando no Apache</div>
            </a>

            <a href="/teste.php" class="card php">
                <div class="icon">🐘</div>
                <div class="title">Aplicação PHP</div>
                <div class="desc">Consulta Nativa ao Banco</div>
            </a>

            <a href="#" onclick="irParaJava()" class="card java">
                <div class="icon">☕</div>
                <div class="title">Aplicação Java</div>
                <div class="desc">JSP rodando no Tomcat (:8080)</div>
            </a>
        </div>
    </div>

    <script>
        function irParaJava() {
            // Pega o IP atual e adiciona a porta 8080 automaticamente
            window.location.href = "http://" + window.location.hostname + ":8080/teste.jsp";
        }
    </script>
</body>
</html>
