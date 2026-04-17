<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>

<body>
    <header>
        <h1>Connexcion</h1>
    </header>
    <main>
        <section>
            <form  method="post">
                <div>
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                </div>
                <div>
                    <p><?= $error ?></p>
                </div>
                <button>Valider</button>
            </form>
        </section>
    </main>
</body>

</html>