<?php

/**
 * Cleans up text typed on a "ghost keyboard" that injects control symbols.
 *
 * Rules, applied left to right:
 *   - "#" deletes the last character typed so far (does nothing if there is none)
 *   - "~" duplicates the last character typed so far (does nothing if there is none)
 *   - any other character is appended as-is
 *
 * The string is processed as UTF-8 characters, so multibyte characters
 * (Arabic, Turkish, emoji, ...) are never split in half.
 *
 * @param string $s The raw text typed with the ghost's interference.
 * @return string The final text after all "#" and "~" have been applied.
 *
 * @example
 * ghostwriter('ghost');     // 'ghost'
 * ghostwriter('a#~b');      // 'b'
 * ghostwriter('ab~c#');     // 'abb'
 * ghostwriter('BBB##O~');   // 'BOO'
 */
function ghostwriter(string $s): string
{
    $out = [];

    // The /u flag splits by UTF-8 character instead of by byte
    $chars = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);

    if ($chars === false) {
        throw new InvalidArgumentException('Input is not valid UTF-8.');
    }

    foreach ($chars as $ch) {
        if ($ch === '#') {
            array_pop($out); // no-op on an empty array
        } elseif ($ch === '~') {
            if ($out !== []) {
                $out[] = $out[count($out) - 1];
            }
        } else {
            $out[] = $ch;
        }
    }

    return implode('', $out);
}

echo ghostwriter('Cas~iii##do~');