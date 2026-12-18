<?php

namespace Templates\BigPro\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class BigProTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'BigPro';

    protected string $moduleNameLower = 'bigpro';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
