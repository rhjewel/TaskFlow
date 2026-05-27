<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskCommentRequest;
use App\Models\Task;
use App\Models\TaskComment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class TaskCommentController extends Controller
{
    public function store(StoreTaskCommentRequest $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $task->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->string('comment')->toString(),
        ]);

        ActivityLogger::log('comment_added', "Added a comment to {$task->title}.", $task->project, $task);

        return back()->with('success', 'Comment added successfully.');
    }

    public function destroy(TaskComment $comment): RedirectResponse
    {
        $comment->loadMissing('task.project');
        $this->authorizeTask($comment->task);

        $canDelete = $comment->user_id === auth()->id() || $comment->task->project->user_id === auth()->id();
        abort_unless($canDelete, 403);

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }

    private function authorizeTask(Task $task): void
    {
        $task->loadMissing('project');
        $allowed = $task->project->user_id === auth()->id() || $task->project->members()->whereKey(auth()->id())->exists();

        abort_unless($allowed, 403);
    }
}
