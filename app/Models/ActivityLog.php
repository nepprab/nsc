<?php

namespace App\Models;

class ActivityLog extends BaseModel
{
    protected string $table = 'activity_logs';

    public function log(array $data): int
    {
        return $this->create($data);
    }
}
