<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TaskReminderNotification extends Notification
{
    use Queueable;

    public function __construct(public Task $task) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Task Reminder: {$this->task->title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("This is a reminder for your task: **{$this->task->title}**")
            ->line("Due: {$this->task->due_date->format('M d, Y h:i A')}")
            ->line("Priority: {$this->task->priority}")
            ->action('View Task', url("/tasks/{$this->task->id}"))
            ->line('Please complete this task before the deadline.');
    }

    public function toArray($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'title' => $this->task->title,
            'due_date' => $this->task->due_date->toDateTimeString(),
            'priority' => $this->task->priority,
        ];
    }
}
