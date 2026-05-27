<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskAttachmentRequest;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class TaskAttachmentController extends Controller
{
    public function store(StoreTaskAttachmentRequest $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $file = $request->file('attachment');
        $path = $file->store('task-attachments', 'public');

        $task->attachments()->create([
            'user_id' => auth()->id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
        ]);

        ActivityLogger::log('attachment_uploaded', "Uploaded {$file->getClientOriginalName()} to {$task->title}.", $task->project, $task);

        return back()->with('success', 'Attachment uploaded successfully.');
    }

    public function destroy(TaskAttachment $attachment): RedirectResponse
    {
        $attachment->loadMissing('task.project');
        $this->authorizeTask($attachment->task);

        Storage::disk('public')->delete($attachment->file_path);
        ActivityLogger::log('attachment_deleted', "Deleted {$attachment->file_name} from {$attachment->task->title}.", $attachment->task->project, $attachment->task);
        $attachment->delete();

        return back()->with('success', 'Attachment deleted successfully.');
    }

    private function authorizeTask(Task $task): void
    {
        $task->loadMissing('project');
        $allowed = $task->project->user_id === auth()->id() || $task->project->members()->whereKey(auth()->id())->exists();

        abort_unless($allowed, 403);
    }
}
