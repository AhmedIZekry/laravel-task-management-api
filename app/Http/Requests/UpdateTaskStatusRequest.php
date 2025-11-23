<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating only the status of a task.
 *
 * Used by PATCH /api/tasks/{task}/status.
 */
class UpdateTaskStatusRequest extends FormRequest
{
    /**
     * Determine if the authenticated user is authorized to make this request.
     *
     * Authorization is handled by TaskPolicy::updateStatus() in the controller,
     * so this method returns true.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the "update task status" request.
     *
     * - status: required, must be one of [pending, complete, canceled].
     *   This should match the allowed values in your Status enum / DB column.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,complete,canceled'],
        ];
    }
}
