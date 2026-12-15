<?php

namespace App\Scopes;

use App\Support\ClientContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ClientScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        $context = app(ClientContext::class);
        $clientId = $context->clientId();

        if ($clientId === null) {
            $builder->whereRaw('1 = 0');
            return;
        }

        $builder->where(
            $model->qualifyColumn('client_id'),
            $clientId
        );
    }
}
