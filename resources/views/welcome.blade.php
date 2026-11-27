<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Desafio | DIO</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            :root {
                --bg-color: #d9d9d9;
                --text-primary: #484d50;
                --link-color: #111111;
                --link-hover: #555555;
            }

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                background-color: var(--bg-color);
                color: var(--text-primary);
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            header {
                display: flex;
                justify-content: flex-end;
                padding: 18px 25px;
            }

            main {
                flex: 1;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 20px;
            }

            .title {
                font-size: clamp(42px, 8vw, 84px);
                margin-bottom: 30px;
                line-height: 1.1;
            }

            .links {
                display: flex;
                flex-wrap: wrap;
                justify-content: center;
                gap: 20px 35px;
            }

            .links a {
                color: var(--link-color);
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
                transition: color 0.2s ease, transform 0.2s ease;
            }

            .links a:hover {
                color: var(--link-hover);
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        @if (Route::has('login'))
            <header>
                <nav class="links" aria-label="Autenticação">
                    @auth
                        <a href="{{ url('/home') }}">Home</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Register</a>
                        @endif
                    @endauth
                </nav>
            </header>
        @endif

        <main>
            <h1 class="title">Desafio | DIO</h1>

            <nav class="links" aria-label="Links do Projeto e Bandas">
                <a href="https://github.com/HigorCamposGit" target="_blank" rel="noopener noreferrer">GitHub | Higor de Campos</a>
                <a href="https://github.com/danbonattis/dio-laravel-api" target="_blank" rel="noopener noreferrer">Projeto Base | GitHub</a>
                <a href="https://www.megadeth.com/" target="_blank" rel="noopener noreferrer">Megadeth</a>
                <a href="https://www.metallica.com/" target="_blank" rel="noopener noreferrer">Metallica</a>
                <a href="http://www.cannibalcorpse.net/" target="_blank" rel="noopener noreferrer">Cannibal Corpse</a>
            </nav>
        </main>
    </body>
</html>