<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Réinitialisation du mot de passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg">
        <div class="text-center mb-6">
            <a href="/">
                <h1 class="text-3xl font-bold text-indigo-600">Réinitialisation du mot de passe</h1>
            </a>
        </div>

        <div class="mb-4 text-sm text-gray-600">
            Veuillez entrer votre adresse email. Nous vous enverrons un lien pour réinitialiser votre mot de passe.
        </div>

        <!-- Statut de session -->
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif

        <!-- Erreurs de validation -->
        @if ($errors->any())
            <div class="mb-4">
                <ul class="list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-gray-700">Adresse Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:outline-none" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <a href="{{ route('login') }}" 
                   class="text-sm text-indigo-600 hover:underline">
                   ← Retour à la connexion
                </a>

                <button type="submit" 
                        class="bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                    Envoyer le lien de réinitialisation
                </button>
            </div>
        </form>
    </div>

</body>
</html>
