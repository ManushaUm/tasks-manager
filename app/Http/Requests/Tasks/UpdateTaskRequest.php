<?php

namespace App\Http\Requests\Tasks;

class UpdateTaskRequest extends StoreTaskRequest
{
    /**
     * Determine if the user is authorized to update the target task.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('task')) ?? false;
    }
}
