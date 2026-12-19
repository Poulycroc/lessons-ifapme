<?php
// Markdown slideshow. Slides are separated by a line containing only "---".
// Run:  php -S localhost:8000 -t lessons-ifapme
// Open: http://localhost:8000/tools/slides.php?f=private/00__presentation.md
// Answers: wrap them in <!-- corrige --> ... <!-- /corrige -->. Hidden by default, shown with &c=1 (key "c" toggles).
// Trainer notes: <!-- formateur --> ... <!-- /formateur -->, never shown here.
// Side-screen notes: add &n=1. Smaller text, next card title in the footer, no click to advance (arrows only).
// ponytail: handles headings, lists, tables, quotes, bold, inline code, code blocks, paragraphs. Use Marp if images are needed.

$root = realpath(__DIR__ . '/..');
$file = realpath($root . '/' . ($_GET['f'] ?? ''));
if (!$file || !str_starts_with($file, $root . '/') || !str_ends_with($file, '.md')) {
    http_response_code(404);
    exit('Usage: ?f=path/to/file.md');
}

function inline(string $text): string
{
    $text = htmlspecialchars($text);
    $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
    return preg_replace('/`(.+?)`/', '<code>$1</code>', $text);
}

function render(string $markdown): string
{
    $html = '';
    $inList = false;
    $inCode = false;
    $inTable = false;
    foreach (explode("\n", trim($markdown)) as $line) {
        if (str_starts_with($line, '```')) {
            $html .= $inCode ? '</pre>' : '<pre>';
            $inCode = !$inCode;
            continue;
        }
        if ($inCode) {
            $html .= htmlspecialchars($line) . "\n";
            continue;
        }
        $isItem = str_starts_with($line, '- ');
        if ($inList && !$isItem) {
            $html .= '</ul>';
            $inList = false;
        }
        $isRow = str_starts_with($line, '|');
        if ($inTable && !$isRow) {
            $html .= '</table>';
            $inTable = false;
        }
        if ($isRow) {
            if (!str_starts_with($line, '|-')) {
                $cells = array_map('inline', explode('|', trim($line, '| ')));
                $html .= ($inTable ? '' : '<table>') . '<tr><td>' . implode('<td>', $cells);
                $inTable = true;
            }
        } elseif (str_starts_with($line, '> ')) {
            $html .= '<blockquote>' . inline(substr($line, 2)) . '</blockquote>';
        } elseif (str_starts_with($line, '### ')) {
            $html .= '<h3>' . inline(substr($line, 4)) . '</h3>';
        } elseif ($isItem) {
            $html .= ($inList ? '' : '<ul>') . '<li>' . inline(substr($line, 2));
            $inList = true;
        } elseif (str_starts_with($line, '## ')) {
            $html .= '<h2>' . inline(substr($line, 3)) . '</h2>';
        } elseif (str_starts_with($line, '# ')) {
            $html .= '<h1>' . inline(substr($line, 2)) . '</h1>';
        } elseif (trim($line) !== '') {
            $html .= '<p>' . inline($line) . '</p>';
        }
    }
    return $html . ($inList ? '</ul>' : '') . ($inCode ? '</pre>' : '') . ($inTable ? '</table>' : '');
}

$hidden = isset($_GET['c']) ? 'formateur' : 'formateur|corrige';
$markdown = preg_replace('/<!-- (' . $hidden . ') -->.*?<!-- \/\1 -->/s', '', file_get_contents($file));
$markdown = preg_replace('/<!--.*?-->/s', '', $markdown);
$slides = preg_split('/^---\s*$/m', $markdown);
?>
<!doctype html>
<html lang="fr">
<meta charset="utf-8">
<title><?= htmlspecialchars(basename($file)) ?></title>
<style>
  /* Catppuccin Latte, editor look */
  body { margin: 0; font: 2.6vw/1.4 ui-monospace, monospace; background: #eff1f5; color: #4c4f69; }
  section { display: none; min-height: 100vh; box-sizing: border-box; padding: 8vh 5vw 8vh 13vw; flex-direction: column; justify-content: center; counter-reset: line; background: linear-gradient(90deg, #e6e9ef 10vw, #eff1f5 10vw); }
  section.on { display: flex; }
  h1, h2, h3, p, li { position: relative; counter-increment: line; }
  :is(h1, h2, h3, p, li)::before { content: counter(line); position: absolute; right: calc(100% + 4vw); font-size: 2vw; line-height: 3.64vw; font-weight: 400; color: #6c6f85; }
  h1, h2 { font-size: 1.7em; line-height: 1.15; margin: 0 0 .7em; color: #8839ef; }
  :is(h1, h2)::before { line-height: 5.08vw; }
  h3 { margin: .5em 0; color: #8839ef; }
  p { margin: .2em 0; }
  ul { list-style: none; margin: 0; padding: 0; }
  li { margin: .55em 0; }
  strong { color: #1e66f5; }
  code, pre { font-family: inherit; background: #dce0e8; border-radius: .2em; }
  code { padding: 0 .2em; }
  pre { padding: 1em; margin: .5em 0; font-size: .7em; line-height: 1.3; overflow: auto; }
  blockquote { margin: .5em 0; padding: .5em 1em; background: #dce0e8; border-radius: .2em; }
  table { font-size: .75em; border-collapse: collapse; }
  td { padding: .2em .8em; border-bottom: 1px solid #bcc0cc; }
  tr:first-child { font-weight: bold; }
  footer { position: fixed; right: 2vw; bottom: 2vh; font-size: .6em; color: #6c6f85; }
  .notes { font: clamp(15px, 1.35vw, 24px)/1.4 system-ui, sans-serif; }
  .notes section { padding: 3vh 4vw 8vh; justify-content: flex-start; background: none; }
  .notes :is(h1, h2, h3, p, li)::before { content: none; }
  .notes h3 { margin: .9em 0 .2em; }
  .notes li { margin: .2em 0; padding-left: 1em; text-indent: -1em; }
  .notes li::before { content: "\203A  "; position: static; font-size: 1em; line-height: inherit; }
  .notes :is(code, pre) { font-family: ui-monospace, monospace; }
  .notes pre { font-size: .95em; padding: .6em .8em; margin: .2em 0; }
  .notes footer { left: 0; right: 0; bottom: 0; padding: .5em 4vw; font-size: .9em; background: #e6e9ef; }
</style>
<body<?= isset($_GET['n']) ? ' class="notes"' : '' ?>>
<?php foreach ($slides as $slide): ?>
<section><?= render($slide) ?></section>
<?php endforeach ?>
<footer></footer>
<script>
  const slides = document.querySelectorAll('section');
  const notes = document.body.classList.contains('notes');
  let current = Number(location.hash.slice(1)) || 0;
  function show(index) {
    current = Math.max(0, Math.min(slides.length - 1, index));
    slides.forEach((slide, i) => slide.classList.toggle('on', i === current));
    document.querySelector('footer').textContent = `${current + 1} / ${slides.length}`
      + (notes && slides[current + 1] ? ` · Ensuite : ${slides[current + 1].querySelector('h1, h2').textContent}` : '');
    location.hash = current;
    scrollTo(0, 0);
  }
  addEventListener('keydown', (event) => {
    if (['ArrowRight', ' ', 'PageDown'].includes(event.key)) show(current + 1);
    if (['ArrowLeft', 'PageUp'].includes(event.key)) show(current - 1);
    if (event.key === 'c') {
      const url = new URL(location);
      url.searchParams.has('c') ? url.searchParams.delete('c') : url.searchParams.set('c', 1);
      location = url;
    }
  });
  if (!notes) addEventListener('click', () => show(current + 1));
  show(current);
</script>
