<?php
// Check session en redirect naar index.html als niet klopt met database
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="nl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Creddit</title>
        <link rel="stylesheet" href="stylesheet.css">
    </head>
    <body>
        <main class="chat-page">
            <header class="chat-header">
                <div>
                    <h1>Creddit</h1>
                    <p>Welkom bij creddit, <?php echo $_SESSION['username']; ?>!</p>
                </div>
                <a class="logout-link" href="logout.php">Uitloggen</a>
            </header>

            <div id="user-data">
                Userdata
            </div>

            <div class="chat-layout">
                <section id="chat-container" class="chat-panel">
                    <div class="panel-heading">
                        <div>
                            <h2>Berichten</h2>
                            <p>Hier kun je de berichten van iedereen lezen.</p>
                        </div>
                        <button class="button-secondary" id="refresh-button" type="button">Vernieuwen</button>
                    </div>

                    <div id="chat-history" role="log">
                        <p class="chat-placeholder">Laden...</p>
                    </div>
                    <p id="chat-status" class="status-message" role="status"></p>

                    <form id="chat-form" class="chat-form">
                        <label class="visually-hidden" for="chat-input">Bericht</label>
                        <input type="text" id="chat-input" placeholder="Typ een bericht..." autocomplete="off" required>
                        <button class="button-primary" id="send-button" type="submit">Stuur</button>
                    </form>
                    <p id="send-status" class="status-message" role="status"></p>
                </section>

                <aside id="key-container" class="key-panel">
                    <h2>Versleuteling</h2>
                    <p>Voer een sleutel in om berichten te ontcijferen en je eigen berichten te versleutelen. Je kunt deze bijvoorbeeld met vrienden delen.</p>
                    <label for="key-input">Sleutel</label>
                    <input type="text" id="key-input" placeholder="Typ de sleutel..." autocomplete="off">
                    <button class="button-secondary" id="key-button" type="button">Instellen</button>
                    <p id="key-status" class="status-message" role="status"></p>
                </aside>
            </div>
        </main>
        <script src="script.js"></script>
    </body>
</html>
