<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    require base_path('routes/api_admin.php');
    require base_path('routes/api_service_provider.php');
    require base_path('routes/api_broker.php');
    require base_path('routes/api_client.php');
    require base_path('routes/api_claims.php');
});
