<?php

class class_Film
{
    public $id;
    public $naam;
    public $genre;
    public $locatie;
    public $datum;
    public $image;

    public function __construct($naam, $id, $genre, $locatie, $datum, $image)
    {
        $this->id = $id;
        $this->naam = $naam;
        $this->genre = $genre;
        $this->locatie = $locatie;
        $this->datum = $datum;
        $this->image = $image;
    }

    public function filmBox()
    {
        $safeDesc = htmlspecialchars("{$this->genre} · {$this->locatie} · {$this->datum}", ENT_QUOTES);
        $title = htmlspecialchars($this->naam, ENT_QUOTES);
        $img = htmlspecialchars($this->image, ENT_QUOTES);
        echo "
    <article class='A_film_card' id='A_film_{$this->id}'>
        <img src='{$img}' alt='{$title}' class='A_film_poster'>

        <div class='A_film_info'>
            <h4 class='A_film_title'>{$title}</h4>
            <div class='A_film_meta'>{$safeDesc}</div>
            <p class='A_film_description'>Bekijk details voor meer informatie over deze film.</p>
            <div class='A_film_actions'>
                <a href='film.php?id={$this->id}' class='A_btn A_btn--edit'>Bekijk</a>
                <a href='Reservering.php?film={$this->id}' class='A_btn A_btn--delete'>Reserveer</a>
            </div>
        </div>
    </article>";
    }
}

