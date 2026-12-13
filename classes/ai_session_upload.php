<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Reads the text submitted for an AI conversation.
 *
 * @package    local_io_example_builder
 * @copyright  2026 Nguyen Quoc Thinh
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_io_example_builder;

/**
 * Validates and reads a single uploaded conversation file.
 */
final class ai_session_upload {
    /** @var int Maximum number of characters in the conversation. */
    public const MAX_CHARACTERS = 12000;

    /** @var int Four bytes per UTF-8 character, plus an optional byte-order mark. */
    public const MAX_BYTES = self::MAX_CHARACTERS * 4 + 3;

    /**
     * Read a UTF-8 conversation from the current user's draft file area.
     *
     * @param int $draftitemid The submitted draft area ID.
     * @return string UTF-8 conversation text.
     */
    public static function read(int $draftitemid): string {
        global $USER;

        if ($draftitemid <= 0) {
            throw new \moodle_exception('mvp_ai_file_required', 'local_io_example_builder');
        }
        $contextid = \context_user::instance($USER->id)->id;
        $files = get_file_storage()->get_area_files($contextid, 'user', 'draft', $draftitemid, 'id', false);
        if (!$files) {
            throw new \moodle_exception('mvp_ai_file_required', 'local_io_example_builder');
        }

        $file = reset($files);
        if (
            count($files) !== 1 || $file->get_filepath() !== '/' || $file->is_external_file() ||
                !preg_match('/\.(txt|md)$/iD', $file->get_filename())
        ) {
            throw new \moodle_exception('mvp_ai_file_invalid', 'local_io_example_builder');
        }
        if ($file->get_filesize() > self::MAX_BYTES) {
            throw new \moodle_exception('mvp_ai_file_too_long', 'local_io_example_builder');
        }

        $text = $file->get_content();
        if (preg_match('//u', $text) !== 1 || str_contains($text, "\0")) {
            throw new \moodle_exception('mvp_ai_file_invalid', 'local_io_example_builder');
        }
        return str_starts_with($text, "\xEF\xBB\xBF") ? substr($text, 3) : $text;
    }
}
