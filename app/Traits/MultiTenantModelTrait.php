<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait MultiTenantModelTrait
{
    public static function bootMultiTenantModelTrait()
    {
        if (!app()->runningInConsole() && auth()->check()) {
            $isAdmin = auth()->user()->hasRole('Super Admin');
            static::creating(function ($model) use ($isAdmin) {
                // Prevent admin from setting his own id - admin entries are global.
                // If required, remove the surrounding IF condition and admins will act as users
//                if (!$isAdmin) {
                    $model->client_id = auth()->user()->client_id;
//                }
            });
            if (!$isAdmin) {
                static::addGlobalScope('client_id', function (Builder $builder) {
                    $field = sprintf('%s.%s', $builder->getQuery()->from, 'client_id');

                    $builder->where($field, auth()->user()->client_id)->orWhereNull($field);
                });
            }
        }
    }
}
