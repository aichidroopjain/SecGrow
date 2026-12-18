<?php
/**
 * Lists of items editable in admin. Field types: text, textarea, html, lines, image, checkbox, number, date, select, url.
 * 'readonly' fields can be seen but not changed in admin.
 */
return [
  'products' => [
    'label' => 'Offerings', 'singular' => 'product category', 'order' => 'sort ASC, id ASC', 'list' => ['name', 'regulator_tag', 'visible'],
    'help' => 'Product categories on Home and Offerings. Add a new line of business (for example NPS, once registered) here without a rebuild. Minimum figures share the single "As on" date in Company and settings.',
    'fields' => [
      'name' => ['Name', 'text'],
      'slug' => ['Anchor (used in the page address, e.g. mutual-funds)', 'text'],
      'eyebrow' => ['Small heading', 'text'],
      'short' => ['Card text', 'textarea'],
      'regulator_tag' => ['Registration tag on card (e.g. AMFI · ARN-351468)', 'text'],
      'description' => ['Description', 'textarea'],
      'min_investment' => ['Minimum investment', 'textarea'],
      'points' => ['Points to consider (one per line)', 'lines'],
      'footnote' => ['Distribution and risk line', 'textarea'],
      'visible' => ['Show on the site', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'articles' => [
    'label' => 'SECGROWnomics articles', 'singular' => 'article', 'order' => 'number DESC, id DESC', 'list' => ['number', 'title', 'topic', 'status'],
    'help' => 'Newest first. The disclaimer is added automatically. Content rules: scheme-neutral; no fund names, returns, projections or "invest now" prompts; label examples as illustrative; cite official sources.',
    'fields' => [
      'number' => ['Number (e.g. 12 shows as #012)', 'number'],
      'title' => ['Title', 'text'],
      'slug' => ['Address (e.g. 012-loss-aversion; leave blank to create from the title)', 'text'],
      'topic' => ['Topic', 'select', 'topics'],
      'summary' => ['Summary (also the meta description)', 'textarea'],
      'image' => ['Image', 'image'],
      'body' => ['Body', 'html'],
      'pull_quote' => ['Pull quote (optional)', 'textarea'],
      'related_tool' => ['"Try it yourself" tool (optional)', 'select', 'tools'],
      'read_time' => ['Reading time (minutes)', 'number'],
      'published' => ['Published date', 'date'],
      'reviewed' => ['Reviewed date', 'date'],
      'status' => ['Status', 'select', ['draft' => 'Draft (hidden)', 'published' => 'Published']],
    ]],
  'tools' => [
    'label' => 'Calculators (Time and Value tools)', 'singular' => 'tool', 'order' => 'sort ASC, id ASC', 'list' => ['name', 'default_rate', 'max_rate', 'enabled'], 'no_add' => true, 'no_delete' => true,
    'help' => 'Default and maximum assumed rates are set here after compliance review. Visitors cannot enter a rate above the maximum. Turn off any tool that is not approved.',
    'fields' => [
      'name' => ['Tool name (heading)', 'text'],
      'common_name' => ['Line under the name', 'text'],
      'question' => ['Short question (on the tools list)', 'text'],
      'icon' => ['Icon shown with this tool', 'select', ['' => 'Standard icon for this tool'] + array_map(fn($i) => $i[0], tool_icon_set())],
      'intro' => ['Opening sentence explaining the common term', 'textarea'],
      'slug' => ['Address', 'text', null, 'readonly'],
      'default_rate' => ['Default assumed annual rate (%)', 'number'],
      'max_rate' => ['Maximum rate a visitor may enter (%)', 'number'],
      'default_inflation' => ['Default inflation (%), where used', 'number'],
      'page_title' => ['Page title (browser tab and Google)', 'text'],
      'meta_desc' => ['Meta description', 'textarea'],
      'enabled' => ['Show this tool', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'people' => [
    'label' => 'People (Founder and Directors)', 'singular' => 'person', 'order' => 'sort ASC, id ASC', 'list' => ['name', 'role', 'visible'],
    'help' => 'Upload a real, professional photograph (never AI-generated or heavily retouched). The person marked as founder signs the Founder message on About.',
    'fields' => [
      'name' => ['Name', 'text'],
      'role' => ['Designation', 'text'],
      'credentials' => ['Qualifications (e.g. MBA, CFP®, CTEP®)', 'text'],
      'photo' => ['Photograph', 'image'],
      'bio' => ['Short profile (optional)', 'textarea'],
      'din' => ['DIN (optional)', 'text'],
      'is_founder' => ['Founder (signs the founder message)', 'checkbox'],
      'visible' => ['Show on the site', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'sops' => [
    'label' => 'Client Life Cycle SOP sections', 'singular' => 'SOP section', 'order' => 'sort ASC, id ASC', 'list' => ['number', 'title', 'visible'],
    'help' => 'Each row is one section of the Client Life Cycle SOP page. A number with a dot, such as 2.1, is shown as a sub-section of section 2. The opening text and the "Last updated" date of the page are under Policies and other pages. Timelines and roles here are drafts: please confirm them against your own practice.',
    'fields' => [
      'number' => ['Number (for example 2 or 2.1)', 'text'],
      'title' => ['Section heading', 'text'],
      'summary' => ['One-line summary shown under the heading', 'textarea'],
      'body' => ['Detailed procedure', 'html'],
      'visible' => ['Show on the site', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'faqs' => [
    'label' => 'FAQs', 'singular' => 'question', 'order' => 'sort ASC, id ASC', 'list' => ['question', 'visible'],
    'fields' => [
      'question' => ['Question', 'text'],
      'answer' => ['Answer', 'html'],
      'visible' => ['Show on the site', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'resources' => [
    'label' => 'Investor Resources', 'singular' => 'link', 'order' => 'sort ASC, id ASC', 'list' => ['title', 'url', 'visible'],
    'help' => 'Only official regulator, industry-body and registrar websites. Check every address before launch and periodically after.',
    'fields' => [
      'title' => ['Name', 'text'],
      'description' => ['Description', 'text'],
      'link_label' => ['Link text', 'text'],
      'url' => ['Address', 'url'],
      'visible' => ['Show on the site', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
  'pages' => [
    'label' => 'Policies and other pages', 'singular' => 'page', 'order' => 'sort ASC, id ASC', 'list' => ['title', 'slug', 'in_footer', 'visible'],
    'help' => 'Privacy Policy, Terms of Use, Commission Disclosure, Disclaimer, Regulatory Disclosures and Grievance Redressal. You can add new pages; each is published at /its-address.',
    'fields' => [
      'title' => ['Title', 'text'],
      'slug' => ['Address (e.g. privacy)', 'text'],
      'eyebrow' => ['Small heading (optional)', 'text'],
      'intro' => ['Introduction (optional)', 'textarea'],
      'body' => ['Body', 'html'],
      'updated_label' => ['"Last updated" date (blank hides it)', 'text'],
      'meta_desc' => ['Meta description', 'textarea'],
      'in_footer' => ['Link in footer', 'checkbox'],
      'footer_group' => ['Footer column', 'select', ['legal' => 'Help and legal', 'learn' => 'Learn', 'explore' => 'Explore']],
      'visible' => ['Published', 'checkbox'],
      'sort' => ['Order', 'number'],
    ]],
];
