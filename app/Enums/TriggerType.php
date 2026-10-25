<?php

declare(strict_types=1);

namespace App\Enums;

enum TriggerType: string
{
    case Comment = 'comment';
    case PostComment = 'post_comment';
    case ReelComment = 'reel_comment';
    case StoryReply = 'story_reply';
    case StoryMention = 'story_mention';
    case DmKeyword = 'dm_keyword';

    public function label(): string
    {
        return match ($this) {
            self::Comment => 'Comment on Post / Reel',
            self::PostComment => 'Comment on Post',
            self::ReelComment => 'Comment on Reel',
            self::StoryReply => 'Story Reply',
            self::StoryMention => 'Story Mention',
            self::DmKeyword => 'DM Keyword',
        };
    }
}
