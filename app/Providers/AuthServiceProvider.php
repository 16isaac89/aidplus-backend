<?php

namespace App\Providers;

use App\Models\Broker;
use App\Models\Claim;
use App\Models\ClaimAttachment;
use App\Models\Client;
use App\Models\ServiceProvider as ServiceProviderModel;
use App\Models\User;
use App\Policies\BrokerPolicy;
use App\Policies\ClaimAttachmentPolicy;
use App\Policies\ClaimPolicy;
use App\Policies\ClientPolicy;
use App\Policies\ServiceProviderPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Broker::class => BrokerPolicy::class,
        Claim::class => ClaimPolicy::class,
        ClaimAttachment::class => ClaimAttachmentPolicy::class,
        Client::class => ClientPolicy::class,
        ServiceProviderModel::class => ServiceProviderPolicy::class,
        User::class => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
