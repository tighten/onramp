<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Slack\BlockKit\Blocks\ContextBlock;
use Illuminate\Notifications\Slack\BlockKit\Blocks\SectionBlock;
use Illuminate\Notifications\Slack\SlackMessage;

class UserSignedUp extends Notification
{
    use Queueable;

    public $user;

    public $ip;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($user, $ip)
    {
        $this->user = $user;
        $this->ip = $ip;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     */
    public function via($notifiable): array
    {
        return ['slack'];
    }

    public function toSlack($notifiable): SlackMessage
    {
        return (new SlackMessage)
            ->text('New user signup')
            ->headerBlock('New user signup')
            ->sectionBlock(function (SectionBlock $block) {
                $block->field("*Name:*\n{$this->user->name}")->markdown();
                $block->field("*Email:*\n{$this->user->email}")->markdown();
                $block->field("*IP:*\n{$this->ip}")->markdown();
            })
            ->contextBlock(function (ContextBlock $block) {
                $block->text(now()->toDayDateTimeString());
            });
    }
}
