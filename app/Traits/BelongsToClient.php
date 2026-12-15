<?php

namespace App\Traits;

use App\Scopes\ClientScope;
use App\Support\ClientContext;
use Illuminate\Database\Eloquent\Model;

trait BelongsToClient
{
    protected static function bootBelongsToClient(): void
    {
        static::addGlobalScope(new ClientScope());

        static::creating(function (Model $model): void {
            $context = app(ClientContext::class);

            if ($model->getAttribute('client_id') === null) {
                $model->setAttribute('client_id', $context->clientId());
            }
        });
    }

    public function client()
    {
        return $this->belongsTo(
            \App\Models\Client::class,
            'client_id'
        );
    }
}