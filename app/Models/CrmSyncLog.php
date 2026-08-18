<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrmSyncLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'entity_type',
        'entity_id',
        'action',
        'direction',
        'status',
        'request_payload',
        'response_payload',
        'error_message',
        'http_status',
    ];

    public static function record(
        string $entityType,
        ?string $entityId,
        string $action,
        string $direction,
        string $status,
        mixed $requestPayload = null,
        mixed $responsePayload = null,
        ?string $errorMessage = null,
        ?int $httpStatus = 200
    ): self {
        return static::create([
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action,
            'direction' => $direction,
            'status' => $status,
            'request_payload' => is_string($requestPayload) ? $requestPayload : json_encode($requestPayload),
            'response_payload' => is_string($responsePayload) ? $responsePayload : json_encode($responsePayload),
            'error_message' => $errorMessage,
            'http_status' => $httpStatus,
        ]);
    }
}
