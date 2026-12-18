<?php

namespace App\Services;

class CommentCategorizer
{
    public const MISC = 'misc';


    public const LABELS = [
        'candy' => 'Candy',
        'calls' => "Call Me / Don't Call Me",
        'referrals' => 'Referrals',
        'signature' => 'Signature Requirements',
        self::MISC => 'Miscellaneous',
    ];


    private const PATTERNS = [
        'candy' => '/\b(candy|smarties|taffys?|tootsie|bit o honey)\b/iu',
        'referrals' => '/\b(refer(red|ral)|heard (about|of)|told me about|recommendation|sold me on|googled?|googling|internet|you ?tube(?! channel))\b/iu',
        'signature' => '/\b(signature|sign)\b/iu',
        'calls' => '/\b(call me|(please|plz|not) call|call (if|or)|no (phone )?calls?|any calls|llámame|comunicarse)\b/iu',
    ];

    public function categorize(string $comment): string
    {
        foreach (self::PATTERNS as $category => $pattern) {
            if (preg_match($pattern, $comment)) {
                return $category;
            }
        }

        return self::MISC;
    }
}
