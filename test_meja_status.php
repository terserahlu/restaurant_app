<?php

require_once 'vendor/autoload.php';

use App\Models\Meja;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Meja Status Constants:\n";
echo "STATUS_TERSEDIA: " . Meja::STATUS_TERSEDIA . "\n";
echo "STATUS_TIDAK_TERSEDIA: " . Meja::STATUS_TIDAK_TERSEDIA . "\n";
echo "STATUS_DIISI: " . Meja::STATUS_DIISI . "\n";

echo "\nTesting database update with 'tidak_tersedia' status:\n";
try {
    $meja = Meja::first();
    if ($meja) {
        echo "Found meja: " . $meja->nomer_meja . " (ID: " . $meja->id . ")\n";
        echo "Current status: " . $meja->status . "\n";
        
        // Test updating to tidak_tersedia
        $meja->status = Meja::STATUS_TIDAK_TERSEDIA;
        $meja->save();
        
        echo "Updated status to: " . $meja->fresh()->status . "\n";
        echo "✅ SUCCESS: Database update with 'tidak_tersedia' works!\n";
        
        // Reset back to tersedia
        $meja->status = Meja::STATUS_TERSEDIA;
        $meja->save();
        echo "Reset status back to: " . $meja->fresh()->status . "\n";
    } else {
        echo "No meja found in database\n";
    }
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}
