<?php

require __DIR__ . '/../vendor/autoload.php';

use silverorange\DevTest\Config;
use silverorange\DevTest\Database;
use silverorange\DevTest\Model\Post;

$config = new Config();
$db = (new Database($config->dsn))->getConnection();

// Folder containing post data
$dataDir = __DIR__ . '/../data/';
$files = glob($dataDir . '*.json');

foreach ($files as $file) {
    $content = json_decode(file_get_contents($file), true);
    $imprted = Post::importPost($db,$content);
    if($imprted){
        echo "Imported: {$content['title']}\n";
    }  
}