<?php

namespace App\Support;

use App\Models\Broker;
use App\Models\Client;
use App\Models\ServiceProvider;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class OrganizationModule
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $routePrefix,
        public readonly string $userType,
        public readonly string $modelClass,
        public readonly string $foreignKey,
    ) {
    }

    public static function fromKey(string $key): self
    {
        return match ($key) {
            'service_provider' => new self('service_provider', 'Service Provider', 'service-providers', 'service_provider', ServiceProvider::class, 'service_provider_id'),
            'broker' => new self('broker', 'Broker', 'brokers', 'broker', Broker::class, 'broker_id'),
            'client' => new self('client', 'Client', 'clients', 'client', Client::class, 'client_id'),
            default => throw new InvalidArgumentException('Unsupported organization module ['.$key.'].')
        };
    }

    public static function all(): array
    {
        return [
            self::fromKey('service_provider'),
            self::fromKey('broker'),
            self::fromKey('client'),
        ];
    }

    public static function fromRoutePrefix(string $prefix): self
    {
        foreach (self::all() as $module) {
            if ($module->routePrefix === $prefix) {
                return $module;
            }
        }

        throw new InvalidArgumentException('Unsupported organization route prefix ['.$prefix.'].');
    }

    public function resolve(string $value): Model
    {
        /** @var Model $model */
        $model = new $this->modelClass();

        return $model->resolveRouteBinding($value) ?? throw new InvalidArgumentException('Organization not found.');
    }

    public function roleRelationshipColumn(): string
    {
        return $this->foreignKey;
    }
}
