<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskDependenciesRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Requests\UpdateTaskStatusRequest;
use App\Http\Resources\TaskCollection;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API controller for managing tasks.
 */
class TaskController extends Controller
{
    /**
     * Display a paginated listing of tasks visible to the authenticated user.
     *
     * Supports optional filtering by:
     *  - status
     *  - assignee_id
     *  - due_date
     *
     * @param  Request  $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Task::class);

        $filters = $request->only(['status', 'assignee_id', 'due_date']);
        $user    = $request->user();

        $tasks = Task::withRelations()
            ->visibleFor($user)
            ->filter($filters)
            ->paginate(10);

        return (new TaskCollection($tasks))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Store a newly created task.
     *
     * The authenticated user is set as the creator (user_id).
     *
     * @param  StoreTaskRequest  $request
     * @return JsonResponse
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $task = Task::create($data);

        return (new TaskResource($task->load(['assignee', 'dependencies'])))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified task with its main relationships.
     *
     * @param  Task  $task
     * @return JsonResponse
     */
    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load(['assignee', 'dependencies']);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Update the specified task.
     *
     * @param  UpdateTaskRequest  $request
     * @param  Task               $task
     * @return JsonResponse
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $task->update($request->validated());
        $task->load(['assignee', 'dependencies']);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Update only the status of the given task.
     *
     * Business rules:
     * - Managers can update the status of any task.
     * - Regular users can update the status only for tasks assigned to them
     *   (enforced by TaskPolicy::updateStatus()).
     * - A task cannot be marked as "complete" while any of its dependencies
     *   are still not completed (enforced by Task::canBeCompleted()).
     *
     * Validation:
     * - Delegated to UpdateTaskStatusRequest, which validates the "status" field
     *   as a string (e.g. one of: pending, complete, canceled).
     *
     * Responses:
     * - 200 OK on successful status update.
     * - 400 Bad Request if attempting to mark the task as complete while
     *   it still has incomplete dependencies.
     *
     * @param  \App\Http\Requests\UpdateTaskStatusRequest  $request
     * @param  \App\Models\Task                            $task
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(UpdateTaskStatusRequest $request, Task $task): JsonResponse
    {

        $this->authorize('updateStatus', $task);

        $newStatus = $request->validated('status');

        if ($newStatus === 'complete' && ! $task->canBeCompleted()) {
            return response()->json(
                [
                    'error'   => 'Task cannot be completed',
                    'message' => 'This task still has dependencies that are not complete.',
                ],
                Response::HTTP_BAD_REQUEST
            );
        }

        $task->update(['status' => $newStatus]);

        $task->load(['assignee', 'dependencies']);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Deletion of tasks is not supported by this API.
     *
     * @param  Task  $task
     * @return JsonResponse
     */
    public function destroy(Task $task): JsonResponse
    {
        return response()->json(
            ['message' => 'Deleting tasks is not supported.'],
            Response::HTTP_METHOD_NOT_ALLOWED
        );
    }

    /**
     * Get the list of dependencies for the given task.
     *
     * @param  Request  $request
     * @param  Task     $task
     * @return JsonResponse
     */
    public function dependencies(Request $request, Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load('dependencies');

        return TaskResource::collection($task->dependencies)
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Replace the dependencies for the given task with the provided list.
     *
     * The list must contain valid task IDs and must not include
     * the task itself.
     *
     * @param  UpdateTaskDependenciesRequest  $request
     * @param  Task                           $task
     * @return JsonResponse
     */
    public function syncDependencies(UpdateTaskDependenciesRequest $request, Task $task): JsonResponse
    {
        $this->authorize('manageDependencies', $task);

        $validatedIds = collect($request->validated('dependencies', []))
            ->unique()
            ->values();

        if ($validatedIds->contains($task->id)) {
            return response()->json(
                [
                    'error'   => 'INVALID_DEPENDENCY',
                    'message' => 'A task cannot depend on itself.',
                ],
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $task->dependencies()->sync($validatedIds->all());
        $task->load('dependencies');

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Detach a single dependency from the given task.
     *
     * @param  Request  $request
     * @param  Task     $task
     * @param  Task     $dependsOn
     * @return JsonResponse
     */
    public function detachDependency(Request $request, Task $task, Task $dependsOn): JsonResponse
    {
        $this->authorize('manageDependencies', $task);

        $task->dependencies()->detach($dependsOn->id);
        $task->load('dependencies');

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
