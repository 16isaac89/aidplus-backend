<?php

namespace App\Services\ServiceProviders;

use App\Models\ServiceProvider;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ServiceProviderManagementService
{
    public function create(array $attributes, ?UploadedFile $licenseFile = null): ServiceProvider
    {
        $provider = new ServiceProvider();

        return $this->persist($provider, $attributes, $licenseFile);
    }

    public function update(ServiceProvider $provider, array $attributes, ?UploadedFile $licenseFile = null): ServiceProvider
    {
        return $this->persist($provider, $attributes, $licenseFile);
    }

    protected function persist(ServiceProvider $provider, array $attributes, ?UploadedFile $licenseFile = null): ServiceProvider
    {
        $attributes['owner_qualifications'] = $this->normalizeOwners($attributes['owner_qualifications'] ?? []);

        if (($attributes['ownership_type'] ?? $provider->ownership_type) !== 'private') {
            $this->deleteLicenseIfPresent($provider);

            $attributes['license_issuing_authority'] = null;
            $attributes['practicing_license_path'] = null;
            $attributes['practicing_license_original_name'] = null;
            $attributes['owner_qualifications'] = [];
        } elseif ($licenseFile) {
            $storedPath = $this->storeLicenseFile($licenseFile);
            $this->deleteLicenseIfPresent($provider);

            $attributes['practicing_license_path'] = $storedPath;
            $attributes['practicing_license_original_name'] = $licenseFile->getClientOriginalName();
        }

        $provider->fill($attributes);
        $provider->save();

        return $provider->fresh();
    }

    protected function normalizeOwners(array $owners): array
    {
        return collect($owners)
            ->map(fn ($owner) => [
                'name' => trim((string) data_get($owner, 'name')),
                'qualification_level' => trim((string) data_get($owner, 'qualification_level')),
            ])
            ->filter(fn (array $owner) => $owner['name'] !== '' || $owner['qualification_level'] !== '')
            ->values()
            ->all();
    }

    protected function storeLicenseFile(UploadedFile $licenseFile): string
    {
        $extension = $licenseFile->getClientOriginalExtension() ?: $licenseFile->extension() ?: 'bin';
        $fileName = Str::uuid().'.'.$extension;

        return $licenseFile->storeAs('private/service-providers/licenses', $fileName, 'local');
    }

    protected function deleteLicenseIfPresent(ServiceProvider $provider): void
    {
        if ($provider->practicing_license_path && Storage::disk('local')->exists($provider->practicing_license_path)) {
            Storage::disk('local')->delete($provider->practicing_license_path);
        }
    }
}
