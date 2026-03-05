<link rel="stylesheet" href="css/style.css">
<script type="module" src="JavaScript/web.js"></script>

<h1 class="admin-title">Admin Panel</h1>

<div id="admin-panel">

    <?php if (isset($melding)): ?>
        <div class="admin-melding"><?= htmlspecialchars($melding) ?></div>
    <?php endif; ?>

    <!-- Switch buttons -->
    <div class="scroll-tabs">
        <button class="admin-tab-btn active" data-tab="users">Gebruikers</button>
        <button class="admin-tab-btn" data-tab="films">Films</button>
        <button class="admin-tab-btn" data-tab="extra">Extra</button>
    </div>

    <!-- Users tab -->
    <div class="admin-tab-content" id="users">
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
                <tr>
                    <th>ID</th>
                    <th>Naam</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acties</th>
                </tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <form method="post">
                            <td><?= $u['id'] ?><input type="hidden" name="id" value="<?= $u['id'] ?>"></td>
                            <td><input name="naam" value="<?= htmlspecialchars($u['naam']) ?>"></td>
                            <td><input name="email" value="<?= htmlspecialchars($u['email']) ?>"></td>
                            <td>
                                <select name="rol">
                                    <option value="klant" <?= $u['rol'] == 'klant' ? 'selected' : '' ?>>Klant</option>
                                    <option value="medewerker" <?= $u['rol'] == 'medewerker' ? 'selected' : '' ?>>Medewerker</option>
                                    <option value="admin" <?= $u['rol'] == 'admin' ? 'selected' : '' ?>>Admin</option>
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



    <div class="admin-tab-content" id="films" style="display:none;">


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
            <div class="admin-films-grid">
                <?php foreach ($films as $film): ?>
                    <div class="admin-film-card">
                        <?php
                        // Make sure original or uploaded images are always used
                        $imagePath = (isset($film['image']) && $film['image'] !== "" && file_exists(__DIR__ . '/' . $film['image']))
                            ? $film['image']
                            : "Images/default.jpg";
                        ?>
                        <img src="<?= htmlspecialchars($imagePath) ?>" class="admin-film-img" alt="<?= htmlspecialchars($film['Film_naam']) ?>">

                        <div class="admin-film-info">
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
                                data-zaal="<?= htmlspecialchars($film['zaal'] ?? "")  ?>">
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
</div>

    <!-- Extra admin tools -->
    <div class="admin-tab-content" id="extra" style="display:none;">
        <div class="admin-section">
            <h3>Wachtwoord wijzigen (Admin)</h3>
            <form method="post" class="admin-form">
                <label>Gebruiker</label>
                <select name="user_id" required>
                    <option value="">Kies gebruiker</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['naam'] . ' (' . $u['email'] . ')') ?></option>
                    <?php endforeach; ?>
                </select>
                <input type="password" name="new_password" placeholder="Nieuw wachtwoord" required>
                <button type="submit" name="change_password" class="btn-submit">Wijzig wachtwoord</button>
            </form>
        </div>

        <div class="admin-section">
            <h3>Zaalbeheer</h3>
            <form method="post" class="admin-form" style="margin-bottom:1rem;">
                <input type="text" name="zaal_naam" placeholder="Zaal naam" required>
                <input type="number" name="zaal_plaatsen" placeholder="Aantal plaatsen">
                <button type="submit" name="add_zaal" class="btn-submit">Maak Zaal</button>
            </form>

            <h4>Beschikbare zalen (editable)</h4>
            <table class="admin-table">
                <tr><th>ID</th><th>Naam</th><th>Plaatsen</th><th>Reserveringen</th><th>Acties</th></tr>
                <?php if (!empty($zalen)): foreach ($zalen as $zz): 
                    $id = $zz['zaal_id'] ?? $zz['id'];
                    $naam = htmlspecialchars($zz['zaal_naam'] ?? $zz['naam']);
                    // find reservation count
                    $count = '';
                    foreach ($resPerZaal as $r) {
                        if (($r['zaal_id'] ?? $r['id']) == $id) { $count = $r['totaal_reserveringen'] ?? $r['totaal_reserveringen']; break; }
                    }
                ?>
                    <tr>
                        <form method="post">
                            <td><?= $id ?><input type="hidden" name="zaal_id" value="<?= $id ?>"></td>
                            <td><input name="zaal_naam" value="<?= $naam ?>"></td>
                            <td><input type="number" name="zaal_plaatsen" value="<?= $zz['aantal_plaatsen'] ?? ($zz['aantalPlaatsen'] ?? '') ?>"></td>
                            <td><?= $count ?></td>
                            <td>
                                <button name="update_zaal" class="btn-update">Update</button>
                                <button name="delete_zaal" class="btn-delete" onclick="return confirm('Verwijder zaal?')">Verwijder</button>
                            </td>
                        </form>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5">Geen zalen gevonden.</td></tr>
                <?php endif; ?>
            </table>
        </div>

        <div class="admin-section">
            <h3>Medewerkers</h3>
            <form method="post" class="admin-form">
                <input type="text" name="medewerker_naam" placeholder="Naam" required>
                <input type="number" name="medewerker_functie" placeholder="Functie ID (optioneel)">
                <button type="submit" name="add_medewerker" class="btn-submit">Voeg medewerker toe</button>
            </form>

            <h4>Alle medewerkers</h4>
            <table class="admin-table">
                <tr><th>ID</th><th>Naam</th><th>Functie</th><th>Acties</th></tr>
                <?php if (!empty($medewerkers)): foreach ($medewerkers as $mm): ?>
                    <tr>
                        <td><?= $mm['id'] ?></td>
                        <td><?= htmlspecialchars($mm['naam']) ?></td>
                        <td><?= htmlspecialchars($mm['functie'] ?? '') ?></td>
                        <td>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="medewerker_id" value="<?= $mm['id'] ?>">
                                <button name="delete_medewerker" class="btn-delete" onclick="return confirm('Verwijder medewerker?')">Verwijder</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="4">Geen medewerkers gevonden.</td></tr>
                <?php endif; ?>
            </table>
        </div>
    </div>