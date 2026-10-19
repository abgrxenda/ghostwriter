/**
 * Cleans up text typed on a "ghost keyboard" that injects control symbols.
 *
 * Rules, applied left to right:
 *   - "#" deletes the last character typed so far (does nothing if there is none)
 *   - "~" duplicates the last character typed so far (does nothing if there is none)
 *   - any other character is appended as-is
 *
 * Characters are processed as Unicode code points, so emoji and other
 * non-BMP characters are never split in half.
 *
 * @param s - The raw text typed with the ghost's interference.
 * @returns The final text after all "#" and "~" have been applied.
 *
 * @example
 * ```ts
 * ghostwriter("ghost");     // "ghost"
 * ghostwriter("a#~b");      // "b"
 * ghostwriter("ab~c#");     // "abb"
 * ghostwriter("BBB##O~");   // "BOO"
 * ```
 */
function ghostwriter(s: string): string {
  const out: string[] = [];

  // Array.from splits by code point and works without "downlevelIteration"
  for (const ch of Array.from(s)) {
    if (ch === "#") {
      out.pop(); // no-op on an empty array
    } else if (ch === "~") {
      if (out.length > 0) {
        out.push(out[out.length - 1]);
      }
    } else {
      out.push(ch);
    }
  }

  return out.join("");
}
