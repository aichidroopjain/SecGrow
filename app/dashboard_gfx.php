<?php
/** Graphics for the admin Dashboard: icon tiles, step-by-step flows, a bar chart and a progress ring. Plain HTML, CSS and SVG. */

function dash_icon(string $name): string
{
    $p = [
        'articles' => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 12h7M9 16h7"/>',
        'products' => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 12l9 5 9-5M3 16l9 5 9-5"/>',
        'faqs' => '<circle cx="12" cy="12" r="9"/><path d="M9.5 9.5a2.500 2.500 0 1 1 3.500 2.300c-.7.400-1 .900-1 1.700M12 17h.01"/>',
        'pages' => '<path d="M12 3l8 3v6c0 4.500-3.200 7.800-8 9-4.800-1.200-8-4.500-8-9V6z"/><path d="M9 12l2 2 4-4"/>',
        'people' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.600-6.500 8-6.500s8 2.500 8 6.500"/>',
        'social_posts' => '<circle cx="6" cy="12" r="2.500"/><circle cx="18" cy="6" r="2.500"/><circle cx="18" cy="18" r="2.500"/><path d="M8.200 10.900l7.600-3.800M8.200 13.100l7.600 3.800"/>',
        'tools' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8.500 7h7M8.500 12h.01M12 12h.01M15.500 12h.01M8.500 16h.01M12 16h.01M15.500 16h.01"/>',
        'amcs' => '<path d="M3 10l9-6 9 6M4 10h16M6 10v8M10 10v8M14 10v8M18 10v8M3 21h18"/>',
    ][$name] ?? '<circle cx="12" cy="12" r="9"/>';
    $p = preg_replace('/(\d\.\d)00\b/', '$1', $p);
    return '<span class="dg-ic" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">' . $p . '</svg></span>';
}

/** Icon tiles: [[icon, number, label, link], ...] */
function dash_tiles(array $tiles): void
{
    echo '<div class="dg-tiles">';
    foreach ($tiles as [$icon, $n, $label, $href])
        echo '<a class="dg-tile" href="' . e($href) . '">' . dash_icon($icon) . '<span><strong>' . e((string)$n) . '</strong><span>' . e($label) . '</span></span></a>';
    echo '</div>';
}

/** A row of arrow-shaped steps, each with its count: the path an enquiry or a grievance takes */
function dash_flow(array $steps, string $label): void
{
    $total = array_sum($steps);
    echo '<ol class="dg-flow" aria-label="' . e($label) . '">';
    $i = 0;
    foreach ($steps as $name => $n) {
        $i++;
        echo '<li class="dg-step' . ($n ? '' : ' zero') . '"><span class="dg-n">' . fmt_in((int)$n) . '</span><span class="dg-l">' . e($name) . '</span>'
           . '<span class="dg-share">' . ($n ? round($n * 100 / $total) . '% of all' : 'None') . '</span></li>';
    }
    echo '</ol>';
}

/** Bar chart of visitors for the latest days. $rows: [[day => 'Y-m-d', n => int], ...] in any order */
function dash_bars(array $rows, int $days = 14): void
{
    $by = array_column($rows, 'n', 'day');
    $series = [];
    for ($i = $days - 1; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $series[$d] = (int)($by[$d] ?? 0); }
    $max = max(1, max($series));
    $top = $max <= 5 ? 5 : (int)(ceil($max / (10 ** (strlen((string)$max) - 1))) * (10 ** (strlen((string)$max) - 1)));
    echo '<figure class="dg-chart"><figcaption>Visitors a day, latest ' . $days . ' days</figcaption><div class="dg-plot" role="img" aria-label="Bar chart of visitors a day for the latest ' . $days . ' days. The same numbers are in the day-by-day list below.">';
    echo '<div class="dg-grid" aria-hidden="true"><span>' . fmt_in($top) . '</span><span>' . fmt_in((int)round($top / 2)) . '</span><span>0</span></div><div class="dg-cols">';
    $prev = '';
    foreach ($series as $d => $n) {
        $t = strtotime($d);
        $mon = date('M', $t);
        $tip = date('D, j M', $t) . ': ' . fmt_in($n) . ($n === 1 ? ' visitor' : ' visitors');
        echo '<div class="dg-col' . ($d === date('Y-m-d') ? ' today' : '') . '" title="' . e($tip) . '" tabindex="0"><span class="dg-tip">' . e($tip) . '</span><span class="dg-val">' . ($n === $max && $n > 0 ? fmt_in($n) : '') . '</span>'
           . '<span class="dg-bar" style="height:' . round($n * 100 / $top, 2) . '%"></span><span class="dg-day">' . date('j', $t) . '<small>' . ($mon !== $prev ? $mon : '&nbsp;') . '</small></span></div>';
        $prev = $mon;
    }
    echo '</div></div></figure>';
}

/** Progress ring: how much of a checklist is done */
function dash_ring(int $done, int $total, string $label): void
{
    $pct = $total ? (int)round($done * 100 / $total) : 0;
    $c = 2 * M_PI * 42;
    echo '<div class="dg-ring"><svg viewBox="0 0 100 100" width="104" height="104" role="img" aria-label="' . e("$done of $total done") . '"><circle cx="50" cy="50" r="42" fill="none" stroke="#E8DFCB" stroke-width="9"/>'
       . ($pct === 0 ? '' : '<circle cx="50" cy="50" r="42" fill="none" stroke="#063938" stroke-width="9" stroke-linecap="round" stroke-dasharray="' . round($c * $pct / 100, 2) . ' ' . round($c, 2) . '" transform="rotate(-90 50 50)"/>')
       . '<text x="50" y="56" text-anchor="middle" font-size="22" font-weight="600" fill="#063938">' . $pct . '%</text></svg>'
       . '<p><strong>' . $done . ' of ' . $total . '</strong> ' . e($label) . '</p></div>';
}
