<?php
// ---- Change this secret. Admin lives at: /admin.php?key=YOUR_SECRET ----
const ADMIN_KEY = 'nanasssh';

const DATA = __DIR__ . '/data/';
const UPLOADS = __DIR__ . '/uploads/';
@mkdir(DATA, 0775, true);
@mkdir(UPLOADS, 0775, true);

const THEMES = [
    'maroon' => ['name' => 'Maroon line-art (maroon + cream)', 'primary' => '#7a2f3c', 'bg' => '#faf5f0', 'surface' => '#ffffff', 'ink' => '#4a2a30', 'accent' => '#e6c7c7',
                 'head' => 'Cormorant Garamond', 'script' => 'La Belle Aurore', 'body' => 'Jost'],
    'forest' => ['name' => 'Forest & sage (dark green, sage, cream, white)', 'primary' => '#1f3d2f', 'bg' => '#f6f1e4', 'surface' => '#ffffff', 'ink' => '#1f3d2f', 'accent' => '#a9bfa0',
                 'head' => 'Cormorant Garamond', 'script' => 'Allura', 'body' => 'Jost'],
];

// key => [label, type, default, group]
const FIELDS = [
    'cover_title'    => ['Cover heading', 'text', 'With love', 'Cover'],
    'groom_nick'     => ['Groom nickname', 'text', 'Budi', 'Cover'],
    'bride_nick'     => ['Bride nickname', 'text', 'Ana', 'Cover'],
    'date'           => ['Event date & time', 'datetime-local', '2026-01-28T12:30', 'Cover'],
    'tz'             => ['Time zone offset (e.g. +07:00)', 'text', '+07:00', 'Cover'],
    'cover_note'     => ['Cover note', 'text', 'We hope you can join us', 'Cover'],
    'cd_labels'      => ['Countdown labels (4, comma separated)', 'text', 'Days, Hours, Min, Sec', 'Cover'],
    'btn_open'       => ['"Open invitation" button', 'text', 'Open invitation', 'Cover'],
    'dear'           => ['Guest greeting', 'text', 'Dear', 'Cover'],
    'opening_text'   => ['Opening text', 'area', "With the blessing of God Almighty, we joyfully invite you to celebrate the wedding of our children.", 'Opening & verse'],
    'verse'          => ['Holy verse', 'area', "And among His signs is that He created for you mates from among yourselves, that you may find tranquility in them; and He placed between you affection and mercy.", 'Opening & verse'],
    'verse_source'   => ['Verse source', 'text', 'Ar-Rum 21', 'Opening & verse'],
    'h_couple'       => ['Couple heading', 'text', 'The Couple', 'Couple'],
    'groom_full'     => ['Groom full name', 'text', 'Budi Saputra', 'Couple'],
    'groom_parents'  => ['Groom parents', 'text', 'Son of Mr. Ahmad & Mrs. Iyah', 'Couple'],
    'bride_full'     => ['Bride full name', 'text', 'Ana Annisa', 'Couple'],
    'bride_parents'  => ['Bride parents', 'text', 'Daughter of Mr. Joko & Mrs. Siti', 'Couple'],
    'h_event'        => ['Time & location heading', 'text', 'Save the Date', 'Time & location'],
    'akad_label'     => ['Ceremony label', 'text', 'Ceremony', 'Time & location'],
    'akad_time'      => ['Ceremony time', 'text', '08:30 – finish', 'Time & location'],
    'recep_label'    => ['Reception label', 'text', 'Reception', 'Time & location'],
    'recep_time'     => ['Reception time', 'text', '12:30 – finish', 'Time & location'],
    'venue'          => ['Venue name', 'text', 'Hotel Pangeran', 'Time & location'],
    'address'        => ['Address', 'area', 'Jl. Jend. Sudirman, Pekanbaru', 'Time & location'],
    'maps_url'       => ['Google Maps link', 'url', 'https://maps.google.com/', 'Time & location'],
    'btn_maps'       => ['Maps button label', 'text', 'Open Google Maps', 'Time & location'],
    'h_story'        => ['Love story heading', 'text', 'Love Story', 'Love story'],
    'story'          => ['Story milestones — one per line: Title | Text', 'area', "Introduction | A friend introduced us over coffee.\nProposal | He asked, and she said yes.\nEngagement | Two families, one happy evening.", 'Love story'],
    'h_etiquette'    => ['Etiquette heading', 'text', 'Guest Etiquette', 'Guest etiquette'],
    'etiquette'      => ['Etiquette items — one per line', 'area', "Arrive on time\nDress modestly and neatly\nPlease keep your phone on silent\nNo photos during the vows\nEnjoy food and drinks in moderation\nPray for the couple", 'Guest etiquette'],
    'h_gift'         => ['Gift heading', 'text', 'Wedding Gift', 'Wedding gift'],
    'gift_note'      => ['Gift note', 'area', 'Your presence is the greatest gift. If you wish to send a gift, you may use the details below.', 'Wedding gift'],
    'banks'          => ['Bank accounts — one per line: Bank | Number | Account holder', 'area', "BCA | 1234567890 | Budi Saputra\nMandiri | 0987654321 | Ana Annisa", 'Wedding gift'],
    'gift_address'   => ['Gift shipping address', 'area', 'Ana Annisa, Jl. Melati No. 5, Pekanbaru 28282, +62 812-0000-0000', 'Wedding gift'],
    'btn_copy'       => ['Copy button label', 'text', 'Copy', 'Wedding gift'],
    'h_wishes'       => ['RSVP & wishes heading', 'text', 'Wishes & RSVP', 'Wishes & RSVP'],
    'lbl_yes'        => ['Attending label', 'text', 'Attending', 'Wishes & RSVP'],
    'lbl_no'         => ['Not attending label', 'text', 'Not attending', 'Wishes & RSVP'],
    'lbl_name'       => ['Name label', 'text', 'Your name', 'Wishes & RSVP'],
    'lbl_guests'     => ['Number of guests label', 'text', 'Number of guests', 'Wishes & RSVP'],
    'lbl_msg'        => ['Wishes label', 'text', 'Your wishes & prayers', 'Wishes & RSVP'],
    'btn_send'       => ['Send button label', 'text', 'Send', 'Wishes & RSVP'],
    'msg_thanks'     => ['Thank-you message', 'text', 'Thank you! Your response has been sent.', 'Wishes & RSVP'],
    'closing_text'   => ['Closing text', 'area', "It is an honour and a joy if you can attend and bless us. Thank you for your prayers and kindness.", 'Closing'],
    'closing_sign'   => ['Closing sign-off', 'text', 'With love, Budi & Ana', 'Closing'],
];

const SECTIONS = [
    'opening' => 'Opening & holy verse', 'couple' => "Couple's identity", 'event' => 'Time & location',
    'story' => 'Love story', 'etiquette' => 'Guest etiquette', 'gift' => 'Wedding gift',
    'wishes' => 'Wishes & RSVP', 'closing' => 'Closing',
];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function defaults() {
    $d = ['theme' => 'maroon', 'custom_primary' => '', 'custom_bg' => '', 'font_head' => '', 'font_script' => '', 'font_body' => '',
          'sheet_url' => '', 'music' => '', 'cover_art' => '', 'show_cover_art' => '1', 'cover_img' => '', 'groom_img' => '', 'bride_img' => ''];
    foreach (FIELDS as $k => $f) $d[$k] = $f[2];
    foreach (SECTIONS as $id => $l) $d['show_' . $id] = '1';
    return $d;
}

function cfg() {
    $f = DATA . 'config.json';
    $s = is_file($f) ? json_decode(file_get_contents($f), true) : [];
    return array_merge(defaults(), is_array($s) ? $s : []);
}

function on($id) { static $c; $c = $c ?: cfg(); return ($c['show_' . $id] ?? '1') !== '0'; }

function remove_file($fn) {
    $fn = basename((string)$fn);
    if ($fn !== '' && is_file(UPLOADS . $fn)) @unlink(UPLOADS . $fn);
}

function save_cfg($c) {
    file_put_contents(DATA . 'config.json', json_encode($c, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function hex_rgb($h) {
    $h = ltrim($h, '#');
    if (!preg_match('/^[0-9a-f]{6}$/i', $h)) return '0 0 0';
    return hexdec(substr($h, 0, 2)) . ' ' . hexdec(substr($h, 2, 2)) . ' ' . hexdec(substr($h, 4, 2));
}

// Resolve theme + custom overrides
function theme($c) {
    $t = THEMES[$c['theme']] ?? THEMES['maroon'];
    if (preg_match('/^#[0-9a-f]{6}$/i', $c['custom_primary'])) $t['primary'] = $c['custom_primary'];
    if (preg_match('/^#[0-9a-f]{6}$/i', $c['custom_bg'])) $t['bg'] = $c['custom_bg'];
    foreach (['head', 'script', 'body'] as $k) if (trim($c["font_$k"]) !== '') $t[$k] = trim($c["font_$k"]);
    return $t;
}

function font_url($t) {
    $fam = array_unique([$t['head'], $t['script'], $t['body']]);
    $q = array_map(fn($f) => 'family=' . urlencode($f) . (in_array($f, [$t['head'], $t['body']]) ? ':wght@300;400;500;600' : ''), $fam);
    return 'https://fonts.googleapis.com/css2?' . implode('&', $q) . '&display=swap';
}

function lines($s) { return array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$s)), 'strlen')); }

function fetch_url($url, $post = null) {
    if (!preg_match('#^https://#', $url)) return null;
    $ch = curl_init($url);
    $o = [CURLOPT_RETURNTRANSFER => 1, CURLOPT_FOLLOWLOCATION => 1, CURLOPT_TIMEOUT => 8];
    if ($post !== null) $o += [CURLOPT_POST => 1, CURLOPT_POSTFIELDS => $post, CURLOPT_HTTPHEADER => ['Content-Type: text/plain']];
    curl_setopt_array($ch, $o);
    $r = curl_exec($ch);
    curl_close($ch);
    return $r === false ? null : $r;
}

function guest_list($c) {
    if (!$c['sheet_url']) return [];
    $r = fetch_url($c['sheet_url'] . (str_contains($c['sheet_url'], '?') ? '&' : '?') . 'action=guests');
    $j = $r ? json_decode($r, true) : null;
    return is_array($j) ? $j : [];
}