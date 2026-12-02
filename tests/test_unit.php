<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

function test(string $nom, bool $resultat): void
{
    echo ($resultat ? '[OK] ' : '[ERREUR] ') . $nom . PHP_EOL;
}

$texte = 'Ordinateur portable';
$resultat = e($texte);
test('Affichage du texte normal', $resultat === 'Ordinateur portable');

$texte = '<script>alert("test")</script>';
$resultat = e($texte);
test('Echappement des balises HTML', $resultat === '&lt;script&gt;alert(&quot;test&quot;)&lt;/script&gt;');

$texte = null;
$resultat = e($texte);
test('Gestion d une valeur nulle', $resultat === '');

$texte = 123;
$resultat = e($texte);
test('Conversion d un nombre en texte', $resultat === '123');
