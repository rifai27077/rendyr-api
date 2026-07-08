<?php

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Support\Facades\Hash;

$email = 'darmawangsa.sportcenter@gmail.com';

echo "<h1>Debug User: $email</h1>";

$user = User::where('email', $email)->first();

if (!$user) {
    echo "<p style='color:red'>User TIDAK DITEMUKAN di database.</p>";
} else {
    echo "<ul>";
    echo "<li><strong>ID:</strong> " . $user->id . "</li>";
    echo "<li><strong>Nama:</strong> " . $user->name . "</li>";
    echo "<li><strong>Status Aktif (is_active):</strong> " . ($user->is_active ? "AKTIF (1)" : "TIDAK AKTIF (0)") . "</li>";
    echo "<li><strong>Outlet ID:</strong> " . $user->outlet_id . "</li>";
    echo "<li><strong>Role ID:</strong> " . ($user->userXRole->role_id ?? 'N/A') . "</li>";
    echo "<li><strong>Created At:</strong> " . $user->created_at . "</li>";
    echo "</ul>";

    $outlet = Outlet::find($user->outlet_id);
    if ($outlet) {
        echo "<h3>Status Outlet:</h3>";
        echo "<ul>";
        echo "<li><strong>Nama Outlet:</strong> " . $outlet->name . "</li>";
        echo "<li><strong>End Date Langganan:</strong> " . $outlet->end_date . "</li>";
        echo "<li><strong>Is Open:</strong> " . ($outlet->is_open ? "YA" : "TIDAK") . "</li>";
        echo "</ul>";
    } else {
        echo "<p style='color:orange'>Outlet tidak ditemukan.</p>";
    }
}

echo "<hr><p>Hapus file ini setelah selesai pengecekan.</p>";
