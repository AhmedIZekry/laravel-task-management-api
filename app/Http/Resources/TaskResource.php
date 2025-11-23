<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource representation of a Task model.
 *
 * @mixin Task
 */
class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'status'      => $this->status,
            'due_date'    => $this->when(
                $this->due_date,
                fn () => $this->due_date->toDateString()
            ),
            'assignee'    => $this->whenLoaded('assignee', function () {
                return [
                    'id'    => $this->assignee->id,
                    'name'  => $this->assignee->name,
                    'email' => $this->assignee->email,
                ];
            }),
            'dependencies' => $this->whenLoaded('dependencies', function () {
                return $this->dependencies
                    ->map(function (Task $task) {
                        return [
                            'id'     => $task->id,
                            'title'  => $task->title,
                            'status' => $task->status,
                        ];
                    })
                    ->all();
            }),
            'created_at'  => $this->created_at?->toISOString(),
            'updated_at'  => $this->updated_at?->toISOString(),
        ];
    }
}
