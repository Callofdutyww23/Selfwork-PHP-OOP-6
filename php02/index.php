<?php
require_once __DIR__ . '/Categoria.php';

class Post
{
    public $titolo;
    public $categoria;
    public $tag;

    public function __construct($titolo, Categoria $categoria, array $tag)
    {
        $this->titolo = $titolo;
        $this->categoria = $categoria;
        $this->tag = $tag;
    }

    public function visualizzaArticolo()
    {
        echo "Titolo: " . $this->titolo . PHP_EOL;
        echo "Categoria: " . $this->categoria->nome . PHP_EOL;
        echo "Tag: " . implode(', ', $this->tag) . PHP_EOL;
        echo "--------------------" . PHP_EOL;
    }
}

$tecnologia = new Categoria('Tecnologia');
$sport = new Categoria('Sport');

$post1 = new Post('Imparare PHP', $tecnologia, ['PHP', 'Programmazione']);
$post2 = new Post('Il calcio italiano', $sport, ['Calcio', 'Serie A']);

$post1->visualizzaArticolo();
$post2->visualizzaArticolo();