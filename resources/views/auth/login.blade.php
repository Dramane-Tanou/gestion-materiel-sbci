<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Connexion</title>
    <style>
        body {
            /* Dégradé rouge clair pour le fond */
            background: linear-gradient(135deg, #e54646, #ff6b6b);
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* Logo en haut à gauche */
 .logo {
    position: absolute;
    top: 20px;
    left: 20px;
}

.logo img {
    height: 80px; /* ajuste la taille du logo */
    width: auto;
    border-radius: 12px; /* arrondit seulement les coins */
}



        .container {
            background: rgba(255, 255, 255, 0.85); /* fond clair semi-transparent */
            backdrop-filter: blur(10px); /* effet verre dépoli */
            padding: 2.5rem;
            border-radius: 25px; /* arrondi moderne */
            max-width: 400px;
            width: 100%;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
        }

        .container h1 {
            font-size: 1.8rem;
            color: #e54646;
            text-align: center;
            margin-bottom: 1.8rem;
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid transparent;
            border-radius: 15px;
            margin-bottom: 1rem;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.9);
            color: #333;
            font-size: 1rem;
            transition: 0.3s ease-in-out;
        }

        input::placeholder {
            color: #888;
        }

        input:focus {
            border-color: #e54646;
            outline: none;
            background: #fff;
        }

        .email-group {
            display: flex;
            align-items: center;
        }

        .email-group input {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            flex: 1;
        }

        .email-group span {
            background: rgba(229, 70, 70, 0.9);
            padding: 0.75rem 1rem;
            border-top-right-radius: 15px;
            border-bottom-right-radius: 15px;
            color: #fff;
            font-weight: 500;
        }

        button {
            width: 100%;
            padding: 0.9rem;
            background: #e54646;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(229, 70, 70, 0.4);
        }

        button:hover {
            background: #ff3d3d;
            transform: scale(1.05);
        }

        .message {
            font-size: 0.9rem;
            margin-bottom: 1rem;
            text-align: center;
        }

        .message.success {
            color: #16a34a;
        }

        .message.error {
            color: #dc2626;
        }

        .demo-box {
            background: #fff7f7;
            border: 1px solid #f4caca;
            color: #6b1d1d;
            border-radius: 14px;
            padding: 0.9rem 1rem;
            margin-bottom: 1.2rem;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .demo-box strong {
            display: block;
            margin-bottom: 0.25rem;
            color: #b91c1c;
        }

        .demo-box code {
            background: #fef2f2;
            border-radius: 8px;
            padding: 0.12rem 0.35rem;
            font-size: 0.9em;
            color: #7f1d1d;
        }

        .back-button {
            display: block;
            margin-top: 1.2rem;
            text-align: center;
            text-decoration: none;
            color: #e54646;
            font-weight: bold;
            transition: 0.3s;
        }

        .back-button:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Logo en haut à gauche -->
<div class="logo">
    <img src="/img/page_accueil.jpg" alt="Logo de l'entreprise">
</div>

<div class="container">
    <h1>Connexion - Parc Informatique</h1>

    @if (session('status'))
        <div class="message success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="message error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="demo-box">
        <strong>Compte de démonstration</strong>
        Email : <code>sbcigestion@gmail.com</code><br>
        Mot de passe : <code>SBCI2025!</code>
    </div>

    <form method="POST" action="{{ route('login') }}" onsubmit="return addGmailSuffix()">
        @csrf

        <label for="emailPrefix">Nom</label>
        <div class="email-group">
            <input id="emailPrefix" type="text" placeholder="votre.nom" required />
            <span>@gmail.com</span>
        </div>
        <input type="hidden" name="email" id="fullEmail" />

        <label for="password">Mot de passe</label>
        <input id="password" placeholder="votre mot de passe" name="password" type="password" required />

        <button type="submit">Connexion</button>
    </form>
</div>

<script>
    function addGmailSuffix() {
        const prefix = document.getElementById('emailPrefix').value.trim();
        document.getElementById('fullEmail').value = prefix + '@gmail.com';
        return true;
    }
</script>

</body>
</html>
