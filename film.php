<?php

class class_Film {
    public $id;
    public $naam;
    public $genre;
    public $locatie;
    public $datum;
    public $image;
 
    public function __construct($naam, $id, $genre, $locatie, $datum, $image) {
        $this->id = $id;
        $this->naam = $naam;
        $this->genre = $genre;
        $this->locatie = $locatie;
        $this->datum = $datum;
        $this->image = $image;
    }
 

public function filmBox() {
    echo "
    <div class='fp-film-card'>
        <img src='{$this->image}' alt='{$this->naam}' class='fp-film-img'>

        <div class='fp-film-info'>
            <h3>{$this->naam}</h3>
            <p><strong>Genre:</strong> {$this->genre}</p>
            <p><strong>Locatie:</strong> {$this->locatie}</p>
            <p><strong>Datum:</strong> {$this->datum}</p>
        </div>
    </div>";
}



}