<?php
header('Content-Type: application/xml; charset=UTF-8');
$base = rtrim(s('site_url'), '/');
$urls = ['/', '/approach', '/offerings', '/secgrownomics', '/secgrownomics/tools', '/about', '/connect', '/faqs', '/investor-resources', '/sitemap'];
foreach (rows('SELECT slug FROM tools WHERE enabled = 1') as $r) $urls[] = '/secgrownomics/tools/' . $r['slug'];
foreach (rows("SELECT slug FROM articles WHERE status = 'published'") as $r) $urls[] = '/secgrownomics/' . $r['slug'];
foreach (rows('SELECT slug FROM pages WHERE visible = 1') as $r) $urls[] = '/' . $r['slug'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach ($urls as $u) echo '<url><loc>' . e($base . $u) . '</loc></url>';
echo '</urlset>';
