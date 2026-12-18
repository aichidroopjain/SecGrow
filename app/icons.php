<?php
/** Line icons for the Time and Value tools. One drawing style throughout: 24 px grid, 1.6 px rounded stroke, colour taken from the text around it. */
function tool_icon_set(): array
{
    return [
        'calendar'  => ['Calendar (regular investing)', '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4M12 13v5M9.5 15.5h5"/>'],
        'growth'    => ['Rising line (growth)', '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>'],
        'rewind'    => ['Clock turning back (value today)', '<path d="M3.5 12a8.5 8.5 0 1 0 2.6-6.1"/><path d="M3.5 4v4.5H8M12 8v4l3 2"/>'],
        'flag'      => ['Flag (goal)', '<path d="M5 21V4"/><path d="M5 4h12l-2.5 4 2.5 4H5"/>'],
        'tag'       => ['Price tag (prices and inflation)', '<path d="M3 3h8l10 10-8 8L3 11z"/><circle cx="7.5" cy="7.5" r="1.4"/>'],
        'hourglass' => ['Hourglass (waiting)', '<path d="M6 3h12M6 21h12"/><path d="M7 3v3a5 5 0 0 0 5 6 5 5 0 0 0 5-6V3M7 21v-3a5 5 0 0 1 5-6 5 5 0 0 1 5 6v3"/>'],
        'steps'     => ['Steps (rising amounts)', '<path d="M3 20h5v-5h5v-5h5V5h3"/>'],
        'target'    => ['Target (amount for a goal)', '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/>'],
        'withdraw'  => ['Arrow out of a tray (withdrawals)', '<path d="M4 14v5a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-5"/><path d="M12 15V4M8 8l4-4 4 4"/>'],
        'coins'     => ['Stack of coins (corpus)', '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6"/><path d="M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>'],
        'percent'   => ['Percent sign (yearly rate)', '<path d="M19 5L5 19"/><circle cx="7" cy="7" r="2.6"/><circle cx="17" cy="17" r="2.6"/>'],
        'double'    => ['Two circles (doubling)', '<circle cx="9" cy="12" r="6"/><circle cx="15" cy="12" r="6"/>'],
        'bank'      => ['Bank building (loan)', '<path d="M3 10l9-6 9 6M4 10h16M6 10v8M10 10v8M14 10v8M18 10v8M4 18h16M3 21h18"/>'],
        'calculator' => ['Calculator (general)', '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8.5 7h7M8.5 12h.01M12 12h.01M15.5 12h.01M8.5 16h.01M12 16h.01M15.5 16h.01"/>'],
    ];
}

/** The icon each tool gets when none is chosen in admin. */
function tool_icon_default(string $slug): string
{
    return [
        'future-value-regular-investments' => 'calendar', 'future-value' => 'growth', 'present-value' => 'rewind',
        'future-cost-of-a-goal' => 'flag', 'purchasing-power' => 'tag', 'cost-of-waiting' => 'hourglass',
        'increasing-regular-investments' => 'steps', 'monthly-amount-for-a-goal' => 'target', 'regular-withdrawals' => 'withdraw',
        'corpus-for-regular-expenses' => 'coins', 'annualised-growth-rate' => 'percent', 'time-to-double' => 'double', 'loan-emi' => 'bank',
    ][$slug] ?? 'calculator';
}

/** Ready-to-print icon for a row of the tools table. Decorative, so hidden from screen readers. */
function tool_icon(array $tool, string $class = ''): string
{
    $set = tool_icon_set();
    $key = (string)($tool['icon'] ?? '');
    if (!isset($set[$key])) $key = tool_icon_default((string)($tool['slug'] ?? ''));
    return '<span class="t-icon' . ($class ? ' ' . $class : '') . '" aria-hidden="true"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" focusable="false">' . $set[$key][1] . '</svg></span>';
}
