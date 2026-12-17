<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Blade::directive('rupiah', fn ($amount) => "<?php echo 'Rp'.number_format($amount,0,',','.'); ?>");
    }
}
