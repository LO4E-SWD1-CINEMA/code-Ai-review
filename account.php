<link rel="stylesheet" href="css/style.css">
<script src="js/web.js" defer></script>

<h1 class="admin-title">Admin Panel</h1>

<!-- Switch buttons -->
<div class="scroll-tabs">
    <button class="tab-btn active" data-tab="users">Gebruikers</button>
    <button class="tab-btn" data-tab="films">Films</button>
    </div>

<!-- Users tab -->
<div class="tab-content" id="users">
    <div class="admin-section">
        <h3>Nieuwe gebruiker</h3>
        <form method="post" class="admin-form">
            <input type="text" name="naam" placeholder="Naam" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="wachtwoord" placeholder="Wachtwoord" required>
            <select name="rol" required>
                <option value="">Rol kiezen</option>
                <option value="klant">Klant</option>
                <option value="medewerker">Medewerker</option>
                <option value="admin">Admin</option>
            </select>
            <button type="submit" name="add" class="btn-submit">Toevoegen</button>
        </form>
    </div>

    <div class="admin-section">
        <h3>Gebruikers</h3>
        <table class="admin-table">
            <tr><th>ID</th><th>Naam</th><th>Email</th><th>Rol</th><th>Acties</th></tr>
            <?php foreach($users as $u): ?>
                <tr>
                    <form method="post">
                        <td><?= $u['id'] ?><input type="hidden" name="id" value="<?= $u['id'] ?>"></td>
                        <td><input name="naam" value="<?= htmlspecialchars($u['naam']) ?>"></td>
                        <td><input name="email" value="<?= htmlspecialchars($u['email']) ?>"></td>
                        <td>
                            <select name="rol">
                                <option value="klant" <?= $u['rol']=='klant'?'selected':'' ?>>Klant</option>
                                <option value="medewerker" <?= $u['rol']=='medewerker'?'selected':'' ?>>Medewerker</option>
                                <option value="admin" <?= $u['rol']=='admin'?'selected':'' ?>>Admin</option>
                            </select>
                        </td>
                        <td>
                            <button name="update" class="btn-update">Update</button>
                            <button name="delete" class="btn-delete" onclick="return confirm('Zeker weten?')">Verwijder</button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<!-- Films tab -->
 


<div class="tab-content" id="films" style="display:none;">


    <div class="admin-section">
        <h3>Film toevoegen / bewerken</h3>
        <form method="post" enctype="multipart/form-data" class="film-form">
            <input type="hidden" name="film_id" id="film_id">
            <input type="text" name="film_naam" id="film_naam" placeholder="Titel *" required>
            <input type="text" name="film_locatie" id="film_locatie" placeholder="Locatie">
            <input type="text" name="film_genre" id="film_genre" placeholder="Genre">
            <input type="date" name="film_datum" id="film_datum">
            <input type="text" name="film_zaal" id="film_zaal" placeholder="Zaal">
            <input type="file" name="film_image">
            <button name="add_film" id="film_submit_btn" class="btn-submit">Opslaan</button>
        </form>
    </div>

    <div class="admin-section">
        <h3>Alle films</h3>
        <div class="films-grid">
            <?php foreach($films as $film): ?>
                <div class="film-card">
                    <?php if($film['image']): ?>
                        <img src="<?= $film['image'] ?>" class="film-img">
                    <?php else: ?>
                        <div class="no-image">Geen afbeelding</div>
                    <?php endif; ?>
                    <div class="film-info">
                        <h4><?= htmlspecialchars($film['Film_naam']) ?></h4>
                        <p><strong>Genre:</strong> <?= $film['genre'] ?></p>
                        <p><strong>Locatie:</strong> <?= $film['locatie'] ?></p>
                        <p><strong>Datum:</strong> <?= $film['datum'] ?></p>
                        <p><strong>Zaal:</strong> <?= $film['zaal']  ?></p>
                        <button type="button" class="btn-update-film"
                                data-id="<?= $film['Film_id'] ?>"
                                data-naam="<?= htmlspecialchars($film['Film_naam']) ?>"
                                data-locatie="<?= htmlspecialchars($film['locatie'] ?? "") ?>" 
                                data-genre="<?= htmlspecialchars($film['genre'] ?? "") ?>"
                                data-datum="<?= $film['datum'] ?>"
                                data-zaal="<?= htmlspecialchars($film['zaal'] ?? "" )  ?>">
                               <!--  Gebruik ?? '' om NULL-waarden om te zetten naar een lege string. Dit voorkomt de PHP Deprecated fout bij htmlspecialchars(). -->
                            Update
                        </button>
                         
                        <form method="post" style="margin-top:5px;">
                            <input type="hidden" name="film_id" value="<?= $film['Film_id'] ?>">
                            <button name="delete_film" class="btn-delete-film" onclick="return confirm('Zeker weten?')">Verwijder</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>


