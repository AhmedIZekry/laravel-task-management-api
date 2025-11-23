<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating task details (not status).
 *
 * Used by PUT/PATCH /api/tasks/{task}.
 */
class UpdateTaskRequest extends FormRequest
{
    /**
     * Determine if the authenticated user is authorized to make this request.
     *
     * Authorization is handled by TaskPolicy::update() in the controller,
     * so this method returns true.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the "update task" request.
     *
     * All fields are optional ("sometimes"):
     * - title       : optional, string, max 255 chars
     * - description : optional, string
     * - assignee_id : optional, must be an existing user id
     * - due_date    : optional, valid date
     *
     * The task status is intentionally not updated here, and has its own
     * dedicated request (UpdateTaskStatusRequest).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'assignee_id' => ['sometimes', 'exists:users,id'],
            'due_date'    => ['sometimes', 'date'],
        ];
    }
}
