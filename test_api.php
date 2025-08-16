<?php

echo "=== Test API Miab Tela ===\n\n";

// Test de base
echo "1. Test de l'authentification...\n";

$data = [
    'email' => 'admin@miabtela.com',
    'password' => 'password'
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://localhost:8000/api/login");
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode == 200) {
    $result = json_decode($response, true);
    if (isset($result['token'])) {
        echo "✅ Authentification réussie!\n";
        echo "   Token: " . substr($result['token'], 0, 20) . "...\n";
        
        // Test du dashboard
        echo "\n2. Test du dashboard...\n";
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "http://localhost:8000/api/dashboard");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $result['token'],
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $dashboardResponse = curl_exec($ch);
        $dashboardHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($dashboardHttpCode == 200) {
            $dashboardData = json_decode($dashboardResponse, true);
            echo "✅ Dashboard accessible!\n";
            echo "   Clients: " . $dashboardData['total_clients'] . "\n";
            echo "   Commandes: " . $dashboardData['total_commandes'] . "\n";
        } else {
            echo "❌ Dashboard non accessible (HTTP $dashboardHttpCode)\n";
        }
    } else {
        echo "❌ Token non reçu\n";
    }
} else {
    echo "❌ Authentification échouée (HTTP $httpCode)\n";
    echo "   Réponse: $response\n";
}

echo "\n=== Test terminé ===\n";
