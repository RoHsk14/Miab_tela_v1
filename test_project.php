<?php
/**
 * Test simple du projet Laravel
 * Ce fichier permet de vérifier que les composants principaux sont en place
 */

echo "=== Test du Projet Laravel ===\n\n";

// Vérification des fichiers essentiels
$essential_files = [
    'app/Http/Controllers/AuthController.php',
    'app/Http/Controllers/DashboardController.php',
    'app/Http/Controllers/ClientController.php',
    'app/Http/Controllers/TailleurController.php',
    'app/Http/Controllers/MesureController.php',
    'app/Http/Controllers/RappelController.php',
    'app/Http/Middleware/RoleMiddleware.php',
    'app/Models/User.php',
    'app/Models/Client.php',
    'app/Models/Tailleur.php',
    'app/Models/Mesure.php',
    'app/Models/Rappel.php',
    'routes/web.php',
    'resources/views/layouts/app.blade.php',
    'resources/views/dashboard/admin.blade.php',
    'resources/views/tailleurs/index.blade.php',
    'resources/views/mesures/index.blade.php',
    'resources/views/rappels/index.blade.php'
];

echo "Vérification des fichiers essentiels :\n";
$missing_files = [];
foreach ($essential_files as $file) {
    if (file_exists($file)) {
        echo "✓ $file\n";
    } else {
        echo "✗ $file (MANQUANT)\n";
        $missing_files[] = $file;
    }
}

echo "\n";

// Vérification des vues créées
$views = [
    'resources/views/tailleurs/create.blade.php',
    'resources/views/tailleurs/edit.blade.php',
    'resources/views/mesures/create.blade.php',
    'resources/views/mesures/edit.blade.php',
    'resources/views/mesures/show.blade.php',
    'resources/views/rappels/create.blade.php',
    'resources/views/rappels/edit.blade.php',
    'resources/views/rappels/show.blade.php',
    'resources/views/rappels/config.blade.php'
];

echo "Vérification des vues créées :\n";
$missing_views = [];
foreach ($views as $view) {
    if (file_exists($view)) {
        echo "✓ $view\n";
    } else {
        echo "✗ $view (MANQUANT)\n";
        $missing_views[] = $view;
    }
}

echo "\n";

// Résumé
if (empty($missing_files) && empty($missing_views)) {
    echo "🎉 Tous les fichiers sont en place ! Le projet est prêt.\n";
} else {
    echo "⚠️  Fichiers manquants :\n";
    if (!empty($missing_files)) {
        echo "   - Fichiers essentiels : " . count($missing_files) . "\n";
    }
    if (!empty($missing_views)) {
        echo "   - Vues : " . count($missing_views) . "\n";
    }
}

echo "\n=== Fin du test ===\n";
