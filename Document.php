<?php
abstract class Document
{
    private string $title;
    private int $id;

    public function __construct($title, $id)
    {
        $this->title = $title;
        $this->id = $id;
    }

    public function setTitle($title)
    {
        if (!empty($title)) {
            $this->title = $title;
        }
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function setId($id)
    {
        if (!empty($id)) {
            $this->id = $id;
        }
    }
    public function getId()
    {
        return $this->id;
    }

    public function afficherDetails(){
        echo $this->title;
        echo $this->id;
    }
}
