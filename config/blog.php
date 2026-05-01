<?php
/**
 * Configuration du blog Hellyse
 * Modifiez les accès MySQL et le mot de passe admin avant la mise en ligne.
 */
return [
    'db' => [
        'host'    => '127.0.0.1',
        'name'    => 'hellyse',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    /** Compte rédacteur (publication d’articles et images) — à changer en production */
    'admin_username' => 'admin',
    'admin_password' => '1234',
    /** Chemin absolu vers la racine du site (Dermallab) */
    'root_path' => dirname(__DIR__),
    /** URL ou chemin depuis la racine web (ex. '' ou '/Dermallab') */
    'base_url' => '',
];
