<?php

namespace Tests\Unit;

use App\Services\CommentCategorizer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CommentCategorizerTest extends TestCase
{
    #[DataProvider('commentsWithCategories')]
    public function test_it_categorizes_comments(string $comment, string $expectedCategory): void
    {
        $category = (new CommentCategorizer)->categorize($comment);

        $this->assertSame($expectedCategory, $category);
    }

    public static function commentsWithCategories(): array
    {
        return [
            'candy' => ['I love smarties', 'candy'],
            'call me' => ['Please call me before delivery', 'calls'],
            'do not call me' => ['Do not call me', 'calls'],
            'call me in Spanish' => ['Llámame por favor', 'calls'],
            'referral' => ['My friend told me about you', 'referrals'],
            'signature' => ['No signature required', 'signature'],
            'miscellaneous' => ['Have a great labor day', 'misc'],
            'empty comment' => ['', 'misc'],
            'upper case' => ['MORE CANDY PLEASE', 'candy'],
            'part of a longer word' => ['I like the design', 'misc'],
            'first matching category wins' => ['Send candy and call me', 'candy'],
        ];
    }
}
