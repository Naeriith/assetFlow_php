<?php
declare(strict_types=1);

$baseUrl = 'http://localhost:8000';

function testHttp(string $nom, bool $resultat): void
{
    echo ($resultat ? '[OK] ' : '[ERREUR] ') . $nom . PHP_EOL;
}

function getPage(string $url): array
{
    $context = stream_context_create([
        'http' => [
            'ignore_errors' => true,
            'timeout' => 5
        ]
    ]);

    $contenu = @file_get_contents($url, false, $context);
    $headers = $http_response_header ?? [];

    $statut = 0;

    if (isset($headers[0]) &&
        preg_match('/HTTP\/\S+\s+(\d+)/', $headers[0], $matches)) {
        $statut = (int) $matches[1];
    }

    return [
        'statut' => $statut,
        'contenu' => $contenu ?: ''
    ];
}

$page = getPage($baseUrl . '/index.php?route=home');

testHttp(
    'Accueil : code HTTP 200',
    $page['statut'] === 200
);

testHttp(
    'Accueil : contenu présent',
    str_contains($page['contenu'], 'AssetFlow')
);

$page = getPage($baseUrl . '/index.php?route=assets');

testHttp(
    'Inventaire : code HTTP 200',
    $page['statut'] === 200
);

testHttp(
    'Inventaire : contenu présent',
    str_contains($page['contenu'], 'Parc Informatique')
);

$page = getPage($baseUrl . '/index.php?route=page-inconnue');

testHttp(
    'Page inconnue : code HTTP 404',
    $page['statut'] === 404
);

testHttp(
    'Page inconnue : message présent',
    str_contains($page['contenu'], 'Page introuvable')
);


$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'search' => 'AST-00003'
]));

testHttp(
    'Recherche par code inventaire',
    str_contains($page['contenu'], 'AST-00003')
);

testHttp(
    'Recherche ciblée : aucun autre matériel',
    !str_contains($page['contenu'], 'AST-00001')
);

$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'search' => 'Lenovo'
]));

testHttp(
    'Recherche par désignation',
    str_contains($page['contenu'], 'Lenovo')
);

$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'type' => 'ecran'
]));

testHttp(
    'Filtre par type écran',
    str_contains($page['contenu'], 'AST-00004')
        && str_contains($page['contenu'], 'AST-00005')
        && !str_contains($page['contenu'], 'AST-00001')
);

$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'statut' => 'disponible'
]));

testHttp(
    'Filtre par statut disponible',
    str_contains($page['contenu'], 'AST-00003')
        && !str_contains($page['contenu'], 'AST-00001')
);

$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'available' => '1'
]));

testHttp(
    'Filtre matériels déployables',
    str_contains($page['contenu'], 'AST-00003')
        && !str_contains($page['contenu'], 'AST-00001')
);

$page = getPage($baseUrl . '/index.php?' . http_build_query([
    'route' => 'assets',
    'type' => 'laptop',
    'statut' => 'disponible'
]));

testHttp(
    'Combinaison type et statut',
    str_contains($page['contenu'], 'AST-00003')
        && !str_contains($page['contenu'], 'AST-00002')
);
