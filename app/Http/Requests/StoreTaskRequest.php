<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for creating a new task.
 *
 * Validates the payload of POST /api/tasks.
 */
class StoreTaskRequest extends FormRequest
{
    /**
     * Determine if the authenticated user is authorized to make this request.
     *
     * We rely on TaskPolicy::create() in the controller
     * (`$this->authorize('create', Task::class);`), so this
     * method simply returns true.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the "create task" request.
     *
     * Fields:
     * - title       : required, string, max 255 chars
     * - description : required, string
     * - status      : required, must be one of [pending, complete, canceled]
     * - assignee_id : required, must be an existing user id
     * - user_id     : required, must be an existing user id (creator/owner)
     * - due_date    : required, valid date
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:pending,complete,canceled'],
            'assignee_id' => ['required', 'exists:users,id'],
            'user_id'     => ['required', 'exists:users,id'],
            'due_date'    => ['required', 'date'],
        ];
    }
}
