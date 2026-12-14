<?php

declare(strict_types=1);

namespace Dotclear\Plugin\AboutTheAuthor2;

use ArrayObject;
use Dotclear\App;
use Dotclear\Plugin\commentsWikibar\My as Wikibar;

/**
 * @brief       AboutTheAuthor2 module frontend behaviors.
 * @ingroup     AboutTheAuthor2
 *
 * @author      Jean-Christian Paul Denis
 * @copyright   AGPL-3.0
 */
class PluginCommentsWikibar
{
    /**
     * Add signature field of session page to wiki bar (commentsWikibar 9.3+).
     *
     * @param   ArrayObject<int, string>    $fields
     */
    public static function commentsWikibarFields(ArrayObject $fields): void
    {
        if (self::hasWikiSyntax() && App::url()->isType('FrontendSession')) {
            $fields->append(My::id() . '_signature');
        }
    }

    /**
     * Get comments syntax mode.
     */
    public static function getWikiMode(): string
    {
        return App::blog()->settings()->get('system')->getBool('markdown_comments', false) ? 'markdown' : 'wiki';
    }

    /**
     * Check requirements.
     */
    public static function hasWikiSyntax(): bool
    {
        return App::plugins()->moduleExists('commentsWikibar') && Wikibar::settings()->get('active');
    }
}
