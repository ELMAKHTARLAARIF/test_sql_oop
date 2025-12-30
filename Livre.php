<?php
class Livre extends Document implements Empruntable{
    private string $auteur;

    public function __construct($title, $id,$auteur,$numeroEdition)
    {
        parent::__construct($title, $id);
        $this->auteur=$auteur;
    }
    public function emprunter(){
        echo "hello".$this->auteur;
    }
}
