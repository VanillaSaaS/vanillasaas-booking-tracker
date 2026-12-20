<?php
/**
 * app/views/partials/pager.php — "back" and "forward" links under a long list.
 * Prints nothing when the whole list fits on one page.
 *
 * Variables: $label (names the links for screen readers), $back and $forward
 *            (each [address, link text], or null when there's no such page)
 */
if (!$back && !$forward) {
    return;
}
?>
<nav class="pager" aria-label="<?= e($label) ?>">
    <?php foreach (array_filter([$back, $forward]) as [$href, $text]): ?>
        <a class="btn btn-secondary btn-small" href="<?= e($href) ?>"><?= e($text) ?></a>
    <?php endforeach; ?>
</nav>
