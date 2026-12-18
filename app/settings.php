<?php
/**
 * Company details, regulatory lines, links and switches. Edited in Admin > Company and settings.
 * Types: text, textarea, html, url, email, date, checkbox, color.
 */
return [
  'company' => ['label' => 'Company details', 'fields' => [
    'company_name' => ['Legal name', 'text', 'Secgrow Wealth Private Limited'],
    'brand_name' => ['Brand name', 'text', 'SECGROW® Wealth'],
    'brand_tagline' => ['Brand line (footer)', 'text', 'SECGROW®  ·  Building Wealth. Securing Legacies.'],
    'address' => ['Registered office', 'textarea', 'G-504, Shrinandnagar-5, Vejalpur, Ahmedabad – 380051, Gujarat'],
    'cin' => ['CIN', 'text', 'U70200GJ2025PTC170517'],
    'gstin' => ['GSTIN', 'text', '24ABSCS0632C1ZK'],
    'email' => ['Contact email', 'email', 'contact@secgrow.com'],
    'phone' => ['Phone (as shown)', 'text', '+91 96381 88899'],
    'whatsapp' => ['WhatsApp number for click-to-chat (digits only, e.g. 919638188899; leave blank to hide)', 'text', ''],
    'website_main' => ['Main SECGROW® website', 'url', 'https://www.secgrow.com'],
    'credit_text' => ['Footer credit line, shown below "Explore SECGROW®" (leave blank to hide)', 'text', 'Designed & Developed by The Excelist'],
    'credit_url' => ['Footer credit: web address to link the line to (optional, https://...)', 'url', ''],
    'copyright' => ['Copyright line', 'text', '© {year} Secgrow Wealth Private Limited. SECGROW® is a registered trademark. All rights reserved.'],
  ]],

  'regulatory' => ['label' => 'Registrations and regulatory text (shown in header band and footer on every page)', 'fields' => [
    'reg_line_1' => ['Registration line 1', 'text', 'AMFI-registered Mutual Fund Distributor and SIF Distributor | ARN-351468'],
    'reg_line_2' => ['Registration line 2', 'text', 'APMI-registered PMS Distributor | APRN-10166'],
    'reg_line_3' => ['Registration line 3 (optional, e.g. NPS once registered)', 'text', ''],
    'arn' => ['ARN', 'text', 'ARN-351468'],
    'arn_initial_date' => ['ARN date of initial registration', 'text', 'To be updated'],
    'arn_valid_till' => ['ARN valid till', 'text', 'To be updated'],
    'euin' => ['EUIN(s) of employees (optional)', 'text', ''],
    'aprn' => ['APRN', 'text', 'APRN-10166'],
    'aprn_valid_till' => ['APRN valid till', 'text', 'To be updated'],
    'distributor_disclosure' => ['Distributor disclosure', 'textarea', 'Secgrow Wealth Private Limited is a distributor of investment products and is not registered with SEBI as an Investment Adviser. It receives commissions from product providers.'],
    'risk_lines' => ['Risk disclosures (one per line)', 'textarea', "Mutual Fund investments are subject to market risks, read all scheme related documents carefully.\nInvestments in the securities market are subject to market risks. Please read all related documents carefully before investing.\nPast performance may or may not be sustained in future and is not a guarantee of any future returns."],
    'min_asof' => ['Minimum investment figures: "As on" date (check every six months)', 'text', 'December 2026'],
  ]],

  'grievance' => ['label' => 'Grievance officer', 'fields' => [
    'griev_form' => ['Show the online grievance form on the Grievance Redressal page', 'checkbox', '1'],
    'griev_name' => ['Grievance officer', 'text', 'Sujith Nair, Director'],
    'griev_email' => ['Grievance email', 'email', 'grievance@secgrow.com'],
    'griev_phone' => ['Grievance phone', 'text', '+91 96381 88899'],
    'griev_ack_days' => ['Acknowledge complaints within (working days)', 'text', '2'],
    'griev_resolve_days' => ['Aim to resolve within (calendar days)', 'text', '21'],
    'griev_escalation_name' => ['Second level: escalate to', 'text', 'Indu Nair, Director'],
    'griev_escalation_email' => ['Second level: email', 'email', 'contact@secgrow.com'],
    'griev_hours' => ['Working hours for complaints', 'text', 'Monday to Friday, 10 am to 6 pm (except public holidays)'],
  ]],

  'links' => ['label' => 'Client Login and social media links', 'fields' => [
    'login_url' => ['Client Login address (Wylth platform). It opens in the same tab. Leave blank to show "coming soon".', 'url', 'https://secgrow.wylth.com/Home/Login'],
    'onboarding_url' => ['Online onboarding address (Wylth sign-up). It opens in the same tab. Leave blank to hide the onboarding buttons.', 'url', 'https://secgrow.wylth.com/NewOnBoarding/SignUp'],
    'onboarding_label' => ['Words on the onboarding button', 'text', 'Onboard with us'],
    'onboarding_text' => ['Line shown with the onboarding button', 'textarea', 'New to SECGROW® Wealth? You can complete your onboarding online. It opens our secure client platform.'],
    'legacy_url' => ['SECGROW® Legacy website', 'url', 'https://legacy.secgrow.com'],
    'legacy_live' => ['SECGROW® Legacy website is live (shows links to it)', 'checkbox', '0'],
    'social_linkedin' => ['LinkedIn page address (blank hides the icon)', 'url', ''],
    'social_instagram' => ['Instagram profile address (blank hides the icon)', 'url', ''],
    'social_youtube' => ['YouTube channel address (blank hides the icon)', 'url', ''],
    'social_x' => ['X profile address (blank hides the icon)', 'url', ''],
    'social_facebook' => ['Facebook page address (blank hides the icon)', 'url', ''],
    'social_whatsapp' => ['WhatsApp channel or chat link, e.g. https://wa.me/919638188899 (blank hides the icon)', 'url', ''],
    'social_telegram' => ['Telegram channel address (blank hides the icon)', 'url', ''],
  ]],

  'booking' => ['label' => 'Call slots (preferred day and time)', 'fields' => [
    'book_enabled' => ['Ask for a preferred day and time on the enquiry form', 'checkbox', '1'],
    'book_days' => ['Working days (Mon, Tue, Wed, Thu, Fri, Sat, Sun; separated by commas)', 'text', 'Mon, Tue, Wed, Thu, Fri, Sat'],
    'book_start' => ['First slot starts at (24-hour time, e.g. 10:00)', 'text', '10:00'],
    'book_end' => ['Last slot ends at (24-hour time, e.g. 18:00)', 'text', '18:00'],
    'book_slot_minutes' => ['Length of each slot (minutes)', 'number', '60'],
    'book_closed_times' => ['Slots closed every day, e.g. lunch (start times, separated by commas)', 'text', '13:00'],
    'book_days_ahead' => ['Show slots for the next how many days (1 to 366; enter 365 for a whole year)', 'number', '30'],
    'book_notice_hours' => ['Earliest slot a visitor can pick: hours from now', 'number', '3'],
    'book_capacity' => ['Enquiries allowed per slot (then it shows as booked)', 'number', '1'],
  ]],

  'email' => ['label' => 'Email sending (Google Workspace)', 'fields' => [
    'smtp_enabled' => ['Send all website emails through the Google Workspace mailbox below', 'checkbox', '0'],
    'smtp_user' => ['Google Workspace email address (the mailbox that sends)', 'email', ''],
    'smtp_pass' => ['App password (16 letters from Google; leave blank to keep the saved one)', 'password', ''],
    'smtp_from' => ['"From" address (normally the same mailbox, or an alias of it)', 'email', ''],
    'smtp_from_name' => ['"From" name', 'text', 'SECGROW® Wealth'],
    'smtp_host' => ['Mail server', 'text', 'smtp.gmail.com'],
    'smtp_port' => ['Port (465 for SSL, 587 for TLS)', 'number', '465'],
    'smtp_secure' => ['Encryption: ssl, tls or none', 'text', 'ssl'],
    'form_to' => ['Send enquiry notifications to', 'email', 'contact@secgrow.com'],
    'send_autoreply' => ['Send the confirmation email to the client', 'checkbox', '1'],
    'form_from' => ['Fallback "From" address when Google Workspace sending is off (a mailbox on your domain)', 'email', 'no-reply@secgrow.com'],
  ]],

  'site' => ['label' => 'Site switches', 'fields' => [
    'visitor_count' => ['Count visitors to the website (each person once a day; no cookie, no personal data kept)', 'checkbox', '1'],
    'visitor_show' => ['Show the visitor count in the footer, below the copyright line', 'checkbox', '1'],
    'visitor_label' => ['Words before the visitor count', 'text', 'Visitors'],
    'site_url' => ['Site address (used in emails and sharing links)', 'url', 'https://wealth.secgrow.com'],
    'force_https' => ['Redirect all visitors to HTTPS (turn on once SSL is installed)', 'checkbox', '0'],
    'show_directors' => ['Show the Directors section with photos on About', 'checkbox', '1'],
    'show_team' => ['Show "Our team" section (keep off until team members join)', 'checkbox', '0'],
    'pdf_enabled' => ['Allow visitors to download calculator results as a branded PDF (asks for the client name)', 'checkbox', '1'],
    'maintenance' => ['Maintenance mode (public sees a holding page; admins can still browse)', 'checkbox', '0'],
  ]],

  'theme' => ['label' => 'Theme colours', 'fields' => [
    'color_teal' => ['Deep Teal: headings, dark bands, header and footer', 'color', '#063938'],
    'color_gold' => ['Soft Gold: text and lines on Deep Teal', 'color', '#F0DEA3'],
    'color_button' => ['Gold: buttons, with dark text', 'color', '#E1CA6D'],
    'color_terra' => ['Terracotta: small accents only (never for figures or returns)', 'color', '#865749'],
    'color_ivory' => ['Ivory: page background', 'color', '#FEFDF9'],
    'color_ink' => ['Body text', 'color', '#1F2A27'],
  ]],
];
