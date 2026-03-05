
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movie Search</title>
    <link rel="icon" href="Images/conifav.png" type="image/png">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="Search_body00">
<?php include 'header.php'; ?>

<div id="search-container">
      <h1 id="search-title">Movie Finder</h1>
    <div id="search-and-filter">
       
        <div id="search-box">
            <input type="text" id="keyword" placeholder="Search for movies...">
        </div>

     
        <div id="filter-panel">
            <h2>Filters</h2>

            <label for="filter-genre">Genre:</label>
            <select id="filter-genre">
                <option value="">All</option>
                <option value="Actie">Actie</option>
                <option value="Drama">Drama</option>
                <option value="Comedy">Comedy</option>
                <option value="Animatie">Animatie</option>
                <option value="Horror">Horror</option>
                <option value="Familie">Familie</option>
                <option value="Thriller">Thriller</option>
                <option value="Historisch">Historisch</option>
                <option value="Sport">Sport</option>
            </select>

            <label for="filter-duur-min">Min Duur:</label>
            <input type="number" id="filter-duur-min" placeholder="Min">

            <label for="filter-duur-max">Max Duur:</label>
            <input type="number" id="filter-duur-max" placeholder="Max">

            <button id="apply-filters">Apply</button>
        </div>
    </div>


    <div id="results"></div>
</div>

<script type="module" src="JavaScript/search.js"></script>
</body>
</html>