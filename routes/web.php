<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EvenementController;

// Route pour afficher le formulaire (GET) [cite: 6]
Route::get('/evenements/creer', [EvenementController::class, 'create']);

// Route pour enregistrer les données (POST) [cite: 7]
Route::post('/evenements', [EvenementController::class, 'store']);

// Route pour afficher la liste
Route::get('/evenements', [EvenementController::class, 'index']);

// Routes pour édition et suppression d'un événement
Route::get('/evenements/{evenement}/edit', [EvenementController::class, 'edit']);
Route::put('/evenements/{evenement}', [EvenementController::class, 'update']);
Route::delete('/evenements/{evenement}', [EvenementController::class, 'destroy']);

Route::get('/', function () {
    $name = 'victoire';
    return view('welcome', ['name' => $name]);
});

Route::get('/home', function () {
    return view('home');
});


Route::get('/event', function () {
    $events = [
        [
            'title' => 'demi-finale de la caf',
            'location' => 'Stade de kamalondo',
            'description' => 'un match de football opposant le tp mazembe au st eloi lupopo.',
            'price' => 20000,
            'date' => '2026-04-07',
            'time' => '15:00'
        ],
        [
            'title' => 'finale de la caf',
            'location' => 'Stade de kamalondo',
            'description' => 'un match de football opposant le tp mazembe au st eloi lupopo.',
            'price' => 30000,
            'date' => '2026-05-07',
            'time' => '15:00'
        ]
    ];
    return view('event', ['events' => $events]);
});

// Route pour ta page en français (BIEN SÉPARÉE)
Route::get('/evenements', function () {
    $evenements = [
        [
            'titre' => 'Festival Amani Lubumbashi',
            'description' => 'Un grand concert pour la paix avec des artistes locaux et internationaux.',
            'organisateur' => 'Asbl Amani', // Nouvelle clé
            'lieu' => 'Stade TP Mazembe',
            'debut' => '2026-06-15 14:00:00',
            'prix_entree' => '10 000 FC'
        ],
        [
            'titre' => 'Exposition d\'Art Katangais',
            'description' => 'Une galerie éphémère présentant les sculptures et peintures locales.',
            'organisateur' => 'Institut Français', // Nouvelle clé
            'lieu' => 'Halle de l’Étoile',
            'debut' => '2026-07-02 10:00:00',
            'prix_entree' => 'Gratuit'
        ],
        [
            'titre' => 'Marathon de Lubumbashi',
            'description' => 'Course de 10 km à travers les principaux quartiers de la ville.',
            'organisateur' => 'Club Athlétique de Lubumbashi', // Nouvelle clé
            'lieu' => 'Parc de la Fraternité',
            'debut' => '2026-08-20 07:00:00',
            'prix_entree' => '5 000 FC'
        ]
    ];

    return view('evenements', ['evenements' => $evenements]);
});

// Challenge 5 : Route de test pour tableau vide
Route::get('/test-vide', function () {
    $evenements = []; // On simule une base de données vide
    return view('evenements', ['evenements' => $evenements]);
});

// Route une fois que la BDD a des données pour les événements
Route::get('/evenements', [EvenementController::class, 'index']);
