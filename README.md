# ghostwriter

![JavaScript](https://img.shields.io/badge/JavaScript-ES6%2B-F7DF1E?logo=javascript)
![TypeScript](https://img.shields.io/badge/TypeScript-4.x%2B-3178C6?logo=typescript&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![No Dependencies](https://img.shields.io/badge/dependencies-none-brightgreen)
![License](https://img.shields.io/badge/license-MIT-blue)
![Cassidoo.co](https://img.shields.io/badge/Cassidoo.co-Newsletter-yellow)

## Cassidoo Newsletter Mon, 19 Oct 2026

There's a ghost in your keyboard! It keeps typing weird symbols in your words. `ghostwriter(s)` takes the string you typed (with the ghost's interference) and returns the final text.

Independent implementations in **JavaScript**, **TypeScript**, and **PHP**.

## Rules

Processed left to right:

| Symbol | Effect                                                        |
|--------|---------------------------------------------------------------|
| `#`    | Deletes the last character typed so far (if one exists).      |
| `~`    | Duplicates the last character typed so far (if one exists).   |
| other  | Appended as-is.                                               |

## Files

```
ghostwriter.js    JavaScript (CommonJS by default, ES module note included)
ghostwriter.ts    TypeScript
ghostwriter.php   PHP
```

## Examples

```
ghostwriter("ghost")    > "ghost"
ghostwriter("a#~b")     > "b"
ghostwriter("ab~c#")    > "abb"
ghostwriter("BBB##O~")  > "BOO"
```

Step by step for `"BBB##O~"`: `BBB` then `#` `#` remove two (`B`), `O` is added (`BO`), `~` duplicates `O` (`BOO`).

## JavaScript

**File:** `ghostwriter.js`

```javascript
function ghostwriter(s) {
  const out = [];

  for (const ch of s) {
    if (ch === "#") {
      out.pop();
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

module.exports = ghostwriter;
```

### Usage

**CommonJS / Node.js (default in this repo):**

```javascript
const ghostwriter = require("./ghostwriter");

ghostwriter("BBB##O~"); // "BOO"
```

**ES Modules:**

If your project uses `import`/`export` (`"type": "module"` in `package.json`, or a bundler like Vite, Webpack, Rollup), replace the last line of `ghostwriter.js`:

```diff
- module.exports = ghostwriter;
+ export default ghostwriter;
```

Then import it as:

```javascript
import ghostwriter from "./ghostwriter.js";

ghostwriter("ab~c#"); // "abb"
```

> **Note:** A file can only use one module system at a time. `module.exports` (CommonJS) and `export default` (ES Modules) are not interchangeable in the same file. Pick the one that matches your project setup.

## TypeScript

**File:** `ghostwriter.ts`

```typescript
function ghostwriter(s: string): string {
  const out: string[] = [];

  for (const ch of Array.from(s)) {
    if (ch === "#") {
      out.pop();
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

export default ghostwriter;
```

### Usage

TypeScript compiles to CommonJS or ES Modules depending on the `"module"` setting in your `tsconfig.json`. The source (`export default`) works for both, since `tsc` rewrites the output.

**If targeting ES Modules** (`"module": "esnext"`, `"es2020"`, etc.):

```typescript
import ghostwriter from "./ghostwriter";

ghostwriter("a#~b"); // "b"
```

**If targeting CommonJS** (`"module": "commonjs"`), consumers using plain `require` need `.default`:

```javascript
const ghostwriter = require("./ghostwriter").default;
```

> **Note:** `Array.from(s)` is used instead of iterating the string directly, so the file compiles with the default `ES2015+` targets without enabling `downlevelIteration`.

## PHP

**File:** `ghostwriter.php`

```php
<?php

function ghostwriter(string $s): string
{
    $out = [];
    $chars = preg_split('//u', $s, -1, PREG_SPLIT_NO_EMPTY);

    if ($chars === false) {
        throw new InvalidArgumentException('Input is not valid UTF-8.');
    }

    foreach ($chars as $ch) {
        if ($ch === '#') {
            array_pop($out);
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
```

### Usage

```php
<?php
require_once 'ghostwriter.php';

echo ghostwriter('BBB##O~'); // BOO
```

No Composer package or extension is required (the `/u` regex flag is part of core PCRE). To namespace it in a larger project, wrap the function in `namespace App\Util;` and import it with `use function App\Util\ghostwriter;`.

> **Note:** Invalid UTF-8 input throws an `InvalidArgumentException` instead of silently returning a wrong result.

## Notes

- Single pass, linear time: each character is processed once.
- `#` or `~` on an empty result does nothing, so `"#~a"` returns `"a"`.
- `~` duplicates whatever is currently last, so `"a~~"` returns `"aaa"` and `"ab#~"` returns `"aa"`.
- All three implementations are dependency-free and Unicode-safe (emoji, Arabic, and other multibyte characters are handled as single characters).

## License

MIT.
