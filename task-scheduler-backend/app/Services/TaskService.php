<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    /**
     * Create a new task
     */
    public function createTask(array $data): Task
    {
        $assignedUser = User::find($data['assigned_to']);
        if (!$assignedUser || !$assignedUser->is_available) {
            throw new \Exception('The selected user is not available for task assignment.');
        }

        return Task::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_date' => $data['due_date'],
            'assigned_to' => $data['assigned_to'],
            'created_by' => Auth::id(),
            'status_id' => $data['status_id'],
        ]);
    }

    /**
     * Update an existing task
     */
    public function updateTask(Task $task, array $data): Task
    {
        if (isset($data['assigned_to']) && $data['assigned_to'] != $task->assigned_to) {
            $assignedUser = User::find($data['assigned_to']);
            if (!$assignedUser || !$assignedUser->is_available) {
                throw new \Exception('The selected user is not available for task assignment.');
            }
        }

        $task->update($data);
        return $task;
    }

    /**
     * Get tasks with filters
     */
    public function getTasksWithFilters(array $filters = []): \Illuminate\Database\Eloquent\Builder
    {
        $query = Task::with(['assignedTo', 'createdBy', 'status']);

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (isset($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }

        if (isset($filters['assigned_to'])) {
            $query->where('assigned_to', $filters['assigned_to']);
        }

        if (isset($filters['due_date'])) {
            $query->whereDate('due_date', $filters['due_date']);
        }

        return $query->orderBy('created_at', 'desc');
    }

    /**
     * Get tasks assigned to current user
     */
    public function getMyTasks(): \Illuminate\Database\Eloquent\Collection
    {
        return Task::with(['assignedTo', 'createdBy', 'status'])
            ->where('assigned_to', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get recent tasks
     */
    public function getRecentTasks(int $limit = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Task::with(['assignedTo', 'createdBy', 'status'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
