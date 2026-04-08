<?php

namespace App\Listeners;

use Stancl\Tenancy\Events\TenancyBootstrapped;
use Illuminate\Support\Facades\Config;

class ConfigureTenantMail
{
    public function handle(TenancyBootstrapped $event)
    {
        $useCustomSmtp = tenant_setting('use_custom_smtp', false);

        if ($useCustomSmtp) {
            Config::set('mail.mailers.smtp.host', tenant_setting('smtp_host', config('mail.mailers.smtp.host')));
            Config::set('mail.mailers.smtp.port', tenant_setting('smtp_port', config('mail.mailers.smtp.port')));
            Config::set('mail.mailers.smtp.encryption', tenant_setting('smtp_encryption', config('mail.mailers.smtp.encryption')));
            Config::set('mail.mailers.smtp.username', tenant_setting('smtp_username', config('mail.mailers.smtp.username')));
            Config::set('mail.mailers.smtp.password', tenant_setting('smtp_password', config('mail.mailers.smtp.password')));
            Config::set('mail.from.address', tenant_setting('smtp_from_address', config('mail.from.address')));
            Config::set('mail.from.name', tenant_setting('smtp_from_name', config('mail.from.name')));
        }
    }
}
