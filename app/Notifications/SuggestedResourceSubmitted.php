<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Slack\BlockKit\Blocks\ContextBlock;
use Illuminate\Notifications\Slack\BlockKit\Blocks\SectionBlock;
use Illuminate\Notifications\Slack\SlackMessage;

class SuggestedResourceSubmitted extends Notification
{
    use Queueable;

    protected $suggestedResource;

    protected $fields;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($suggestedResource)
    {
        $this->suggestedResource = $suggestedResource;

        $this->fields = [
            'Name' => $this->suggestedResource->name,
            'Type' => ucwords($this->suggestedResource->type),
            'URL' => $this->suggestedResource->url,
        ];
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
            ->text('New resource suggested!')
            ->headerBlock('New resource suggested!')
            ->sectionBlock(function (SectionBlock $block) {
                foreach ($this->fields as $label => $value) {
                    $block->field("*{$label}:*\n{$value}")->markdown();
                }
            })
            ->sectionBlock(function (SectionBlock $block) {
                $block->text(sprintf('*<%s|View in Nova>*', url('/nova')))->markdown();
            })
            ->contextBlock(function (ContextBlock $block) {
                $block->text(now()->toDayDateTimeString());
            });
    }
}
