<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portfolio - Ahlam El Bouhati</title>
    <style>
        body {
    font-family: Arial;
    margin: 0;
    padding: 0;
}

/* Header */
header {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 20px;
}

/* Menu */
nav {
    background-color: #555;
    text-align: center;
    padding: 10px;
}

nav a {
    color: white;
    margin: 10px;
    text-decoration: none;
    font-weight: bold;
}

/* Sections */
section {
    padding: 20px;
}

/* Projects */
.project {
    background-color: #f4f4f4;
    margin: 10px 0;
    padding: 15px;
    border-radius: 5px;
}

/* Form */
form {
    display: flex;
    flex-direction: column;
    width: 300px;
}

input, textarea {
    margin: 5px 0;
    padding: 10px;
}

button {
    background-color: #333;
    color: white;
    padding: 10px;
    border: none;
}

/* Success message */
.success {
    color: green;
    margin-top: 10px;
}

/* Footer */
footer {
    background-color: #333;
    color: white;
    text-align: center;
    padding: 10px;
}
    </style>
</head>
<body>

    <header>
        <h1>Ahlam El Bouhati</h1>
        <p>Développeuse Web</p>
    </header>
    <nav>
        <a href="#about">À propos</a>
        <a href="#projects">Projets</a>
        <a href="#contact">Contact</a>
    </nav>
    <section id="about">
        <h2>À propos</h2>
        <p>
            Je suis Ahlam El Bouhati, développeuse web passionnée par la création des sites modernes.
        </p>
    </section>
    <section id="projects">
        <h2>Mes Projets</h2>

        <div class="project">
            <h3>Projet 1</h3>
            <p>Site e-commerce simple en HTML/CSS</p>
        </div>

        <div class="project">
            <h3>Projet 2</h3>
            <p>Application To-Do List en JavaScript</p>
        </div>

    </section>
    <section id="contact">
        <h2>Contact</h2>

        <form method="POST">
            <input type="text" name="nom" placeholder="Votre nom" required>
            <input type="email" name="email" placeholder="Votre email" required>
            <textarea name="message" placeholder="Votre message" required></textarea>
            <button type="submit">Envoyer</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nom = $_POST["nom"];
            $email = $_POST["email"];
            $message = $_POST["message"];

            echo "<p class='success'>Merci $nom, votre message a été envoyé !</p>";
        }
        ?>

    </section>
    <footer>
        <p>2026 Ahlam El Bouhati</p>
    </footer>

</body>
</html>