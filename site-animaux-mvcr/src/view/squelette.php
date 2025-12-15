<?php
$html = <<<EOF
<!DOCTYPE html>
<html lang="fr">
    <head>
        <title>{$title}</title>
        <meta charset="utf-8">
        <link rel="stylesheet" href="/L3/exoMVCR/skin/screen.css">
    </head>
    <body>
        
        <nav class="menu">
          <ul>
            <li><a href="{$this->indexURL}">Acceuil</a></li>
            <li><a href="{$this->animalsURL}">Mes Animaux</a></li>
            <li><a href="{$this->createURL}">Nouvel animal</a></li>
          </ul>
        </nav>
        <h3 class="feedback">{$this->feedback}</h3>
        <h1>{$title}</h1>
        {$content}
    </body>
</html>
EOF;

echo $html;