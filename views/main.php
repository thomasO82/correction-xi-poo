<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>

<body>
    <header>
        <h1>Page d'accueil</h1>
    </header>
    <main>
        <section>
            <h2>Ajout de post</h2>
            <form action="/addPost" method="post">
                <div>
                    <label for="titre">Titre</label>
                    <input type="text" id="titre" name="titre">
                </div>
                <div>
                    <label for="content">Email</label>
                    <textarea name="content" id="content"></textarea>
                </div>
                <button>Valider</button>
            </form>
        </section>
        <section>
            <h2>liste des posts</h2>
            <div>
                <?php foreach ($posts as $post) : ?>
                    <?php if (isset($_POST["updateId"]) && $_POST["updateId"] == $post->getId()) : ?>
                        <form action="/updatePost" method="post">
                            <div>
                                <label for="titre">Titre</label>
                                <input type="text" id="titre" name="titre" value=<?= $post->getTitle() ?>>
                            </div>
                            <div>
                                <label for="content">Email</label>
                                <textarea name="content" id="content"><?= $post->getContent() ?></textarea>
                            </div>
                            <button name="updatePost" value=<?= $post->getId() ?>>Valider</button>
                        </form>

                    <?php else : ?>
                        <article>
                            <h3><?= $post->getTitle() ?></h3>
                            <p><?= $post->getContent() ?></p>
                            <p><?= $post->getNameAuthor() ?></p>
                            <?php if ($post->getAuthor() == $_SESSION["user"]["id"]) : ?>

                                <form action="/deletePost" method="post">
                                    <button name="id" value=<?= $post->getId() ?>>Delete</button>
                                </form>
                                <form method="post">
                                    <button name="updateId" value=<?= $post->getId() ?>>Modifier</button>
                                </form>
                            <?php endif ?>
                        </article>
                    <?php endif ?>

                <?php endforeach ?>
            </div>
        </section>
    </main>
</body>

</html>