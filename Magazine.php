<?php
class Magazine extends Document implements Empruntable
{

    private string $numeroEdition;

    public function __construct($title, $id, $numeroEdition)
    {
        parent::__construct($title, $id);
        $this->numeroEdition = $numeroEdition;
    }
    public function emprunter()
    {
        echo "this is :" . $this->numeroEdition;
    }
    public function rendre()
    {
        echo "this is :" . $this->numeroEdition;
    }
}
