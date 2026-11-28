<?php
require __DIR__ . '/lib.php';
$key = $_REQUEST['key'] ?? '';
if (!hash_equals(ADMIN_KEY, (string)$key)) { http_response_code(404); exit('Not found'); }
$c = cfg();
$rf = DATA . 'responses.json';
function load_resp($rf) { return is_file($rf) ? (json_decode(file_get_contents($rf), true) ?: []) : []; }

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="rsvp-wishes.csv"');
    echo "\xEF\xBB\xBF";
    $o = fopen('php://output', 'w');
    fputcsv($o, ['Time', 'Name', 'Attending', 'Guests', 'Wishes']);
    $safe = fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v;
    foreach (load_resp($rf) as $r) fputcsv($o, [$r['time'], $safe($r['name']), $r['attendance'], $r['guests'], $safe($r['message'])]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['del', 'clear'], true)) {
    $cur = load_resp($rf);
    if ($_POST['action'] === 'del') { array_splice($cur, (int)($_POST['i'] ?? -1), 1); } else { $cur = []; }
    file_put_contents($rf, json_encode(array_values($cur), JSON_UNESCAPED_UNICODE), LOCK_EX);
    header('Location: admin.php?key=' . urlencode($key) . '#responses');
    exit;
}
$saved = false;
$err = '';

function upload($name, $exts, $old) {
    if (empty($_FILES[$name]['name']) || $_FILES[$name]['error'] !== UPLOAD_ERR_OK) return $old;
    $ext = strtolower(pathinfo($_FILES[$name]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $exts, true)) return $old;
    $fn = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$name]['tmp_name'], UPLOADS . $fn)) return $old;
    remove_file($old); // replaced file is deleted
    return $fn;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (FIELDS as $k => $f) $c[$k] = trim($_POST[$k] ?? '');
    $c['theme'] = isset(THEMES[$_POST['theme'] ?? '']) ? $_POST['theme'] : 'maroon';
    foreach (['custom_primary', 'custom_bg'] as $k) $c[$k] = preg_match('/^#[0-9a-f]{6}$/i', $_POST[$k] ?? '') && !empty($_POST[$k . '_on']) ? $_POST[$k] : '';
    foreach (['font_head', 'font_script', 'font_body'] as $k) $c[$k] = preg_replace('/[^A-Za-z0-9 ]/', '', $_POST[$k] ?? '');
    $c['sheet_url'] = preg_match('#^https://#', $_POST['sheet_url'] ?? '') ? trim($_POST['sheet_url']) : '';
    $img = ['jpg', 'jpeg', 'png', 'webp'];
    $c['music'] = upload('music', ['mp3', 'm4a', 'ogg', 'wav'], $c['music']);
    foreach (['cover_img', 'groom_img', 'bride_img'] as $k) $c[$k] = upload($k, $img, $c[$k]);
    $c['cover_art'] = upload('cover_art', ['png', 'webp'], $c['cover_art']);
    $c['show_cover_art'] = !empty($_POST['show_cover_art']) ? '1' : '0';
    foreach (['music', 'cover_img', 'groom_img', 'bride_img', 'cover_art'] as $k)
        if (!empty($_POST['rm_' . $k])) { remove_file($c[$k]); $c[$k] = ''; }
    foreach (SECTIONS as $id => $l) $c['show_' . $id] = !empty($_POST['show_' . $id]) ? '1' : '0';
    save_cfg($c);
    $saved = true;
}

$base = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/index.php';
$groups = [];
foreach (FIELDS as $k => $f) $groups[$f[3]][$k] = $f;
$responses = load_resp($rf);
$yes = array_filter($responses, fn($r) => $r['attendance'] === 'yes');
$guests = isset($_GET['guests']) ? guest_list($c) : [];
$in = 'mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Invitation admin</title>
<script src="https://cdn.tailwindcss.com/3.4.17"></script></head>
<body class="bg-slate-100 text-slate-800">
<div class="mx-auto max-w-3xl p-4 sm:p-8">
<header class="flex flex-wrap items-center justify-between gap-3 mb-6">
  <h1 class="text-2xl font-semibold">Invitation admin</h1>
  <a href="index.php" target="_blank" class="rounded-lg bg-slate-800 text-white px-4 py-2 text-sm">View invitation</a>
</header>
<?php if ($saved): ?><p class="mb-4 rounded-lg bg-green-100 text-green-900 px-4 py-2" role="status">Saved. The invitation is updated.</p><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="space-y-6">
<input type="hidden" name="key" value="<?= e($key) ?>">

<fieldset class="rounded-xl bg-white p-5 shadow-sm space-y-4"><legend class="px-2 font-semibold">Theme</legend>
  <div class="grid sm:grid-cols-2 gap-3">
    <?php foreach (THEMES as $id => $th): ?>
    <label class="cursor-pointer"><input type="radio" name="theme" value="<?= $id ?>" class="peer sr-only" <?= $c['theme'] === $id ? 'checked' : '' ?>>
      <span class="block rounded-xl border-2 border-slate-200 p-3 peer-checked:border-slate-800 peer-focus-visible:ring-4">
        <span class="flex h-8 rounded overflow-hidden mb-2"><?php foreach (['primary', 'accent', 'bg', 'surface'] as $s) echo '<span class="flex-1 border-r border-slate-200" style="background:' . $th[$s] . '"></span>'; ?></span>
        <span class="text-sm"><?= e($th['name']) ?></span></span></label>
    <?php endforeach; ?>
  </div>
  <div class="grid sm:grid-cols-2 gap-3 text-sm">
    <div><label><input type="checkbox" name="custom_primary_on" value="1" <?= $c['custom_primary'] ? 'checked' : '' ?>> Custom primary color</label>
      <input type="color" name="custom_primary" value="<?= e($c['custom_primary'] ?: THEMES[$c['theme']]['primary']) ?>" class="block mt-1 h-10 w-full"></div>
    <div><label><input type="checkbox" name="custom_bg_on" value="1" <?= $c['custom_bg'] ? 'checked' : '' ?>> Custom background color</label>
      <input type="color" name="custom_bg" value="<?= e($c['custom_bg'] ?: THEMES[$c['theme']]['bg']) ?>" class="block mt-1 h-10 w-full"></div>
  </div>
  <p class="text-sm text-slate-500">Fonts: any <a class="underline" href="https://fonts.google.com" target="_blank">Google Fonts</a> name. Leave blank to use the theme's fonts.</p>
  <div class="grid sm:grid-cols-3 gap-3 text-sm">
    <label>Heading font<input name="font_head" value="<?= e($c['font_head']) ?>" placeholder="Cormorant Garamond" class="<?= $in ?>"></label>
    <label>Script font<input name="font_script" value="<?= e($c['font_script']) ?>" placeholder="Allura" class="<?= $in ?>"></label>
    <label>Body font<input name="font_body" value="<?= e($c['font_body']) ?>" placeholder="Jost" class="<?= $in ?>"></label>
  </div>
</fieldset>

<fieldset class="rounded-xl bg-white p-5 shadow-sm space-y-2"><legend class="px-2 font-semibold">Sections on / off</legend>
  <p class="text-sm text-slate-500">The cover is always shown. Untick a section to hide it from guests (its content is kept).</p>
  <div class="grid sm:grid-cols-2 gap-2 text-sm">
    <?php foreach (SECTIONS as $id => $l): ?>
    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2"><input type="checkbox" name="show_<?= $id ?>" value="1" <?= on($id) ? 'checked' : '' ?>> <?= e($l) ?></label>
    <?php endforeach; ?>
  </div>
</fieldset>

<fieldset class="rounded-xl bg-white p-5 shadow-sm space-y-4"><legend class="px-2 font-semibold">Media</legend>
  <div class="grid sm:grid-cols-2 gap-4 text-sm">
    <?php foreach (['cover_img' => 'Cover background photo (jpg, png, webp)', 'cover_art' => 'Cover illustration (PNG with transparent background, tinted in the theme color; delete to go back to the default table drawing)', 'groom_img' => 'Groom photo (jpg, png, webp)', 'bride_img' => 'Bride photo (jpg, png, webp)'] as $k => $l): ?>
    <label><?= $l ?><input type="file" name="<?= $k ?>" accept="image/*" class="<?= $in ?>">
      <?php if ($c[$k]): ?><img src="uploads/<?= e($c[$k]) ?>" alt="" class="mt-2 h-20 rounded">
      <span class="block mt-1 text-red-700"><input type="checkbox" name="rm_<?= $k ?>" value="1"> Delete this image</span><?php endif; ?></label>
    <?php endforeach; ?>
    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 self-start"><input type="checkbox" name="show_cover_art" value="1" <?= $c['show_cover_art'] !== '0' ? 'checked' : '' ?>> Show cover illustration</label>
    <label>Background music (mp3, m4a, ogg, wav)<input type="file" name="music" accept="audio/*" class="<?= $in ?>">
      <?php if ($c['music']): ?><audio controls src="uploads/<?= e($c['music']) ?>" class="mt-2 w-full"></audio>
      <span class="block mt-1 text-red-700"><input type="checkbox" name="rm_music" value="1"> Delete this music</span><?php endif; ?></label>
  </div>
</fieldset>

<fieldset class="rounded-xl bg-white p-5 shadow-sm space-y-3"><legend class="px-2 font-semibold">Guest list &amp; RSVP sheet</legend>
  <label class="block text-sm">Apps Script web app URL (see apps-script.gs)
    <input type="url" name="sheet_url" value="<?= e($c['sheet_url']) ?>" placeholder="https://script.google.com/macros/s/…/exec" class="<?= $in ?>"></label>
  <p class="text-sm text-slate-500">GET reads the guest list; POST writes RSVPs and wishes to the sheet. Leave blank to store responses only on this server.</p>
</fieldset>

<?php foreach ($groups as $g => $fs): ?>
<fieldset class="rounded-xl bg-white p-5 shadow-sm space-y-3"><legend class="px-2 font-semibold"><?= e($g) ?></legend>
  <?php foreach ($fs as $k => [$label, $type]): ?>
  <label class="block text-sm"><?= e($label) ?>
    <?php if ($type === 'area'): ?><textarea name="<?= $k ?>" rows="<?= in_array($k, ['story', 'etiquette', 'banks']) ? 5 : 3 ?>" class="<?= $in ?>"><?= e($c[$k]) ?></textarea>
    <?php else: ?><input type="<?= $type ?>" name="<?= $k ?>" value="<?= e($c[$k]) ?>" class="<?= $in ?>"><?php endif; ?></label>
  <?php endforeach; ?>
</fieldset>
<?php endforeach; ?>

<button class="w-full rounded-lg bg-slate-800 text-white py-3 font-medium">Save changes</button>
</form>

<section class="rounded-xl bg-white p-5 shadow-sm mt-6">
  <h2 class="font-semibold mb-2">Guest links</h2>
  <p class="text-sm text-slate-500 mb-3">Share <code>index.php?to=Guest+Name</code> to greet a guest by name.
    <?php if ($c['sheet_url']): ?><a class="underline" href="?key=<?= urlencode($key) ?>&guests=1">Load guest list from sheet</a><?php endif; ?></p>
  <?php foreach ($guests as $g): $n = is_array($g) ? ($g['name'] ?? '') : $g; if ($n === '') continue; ?>
  <div class="flex gap-2 mb-1 text-sm"><span class="w-1/3 truncate"><?= e($n) ?></span>
    <input readonly value="<?= e($base . '?to=' . urlencode($n)) ?>" class="flex-1 rounded border border-slate-300 px-2 py-1" onfocus="this.select()"></div>
  <?php endforeach; ?>
</section>

<section id="responses" class="rounded-xl bg-white p-5 shadow-sm mt-6 text-sm">
  <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
    <h2 class="font-semibold">Wishes &amp; RSVP (<?= count($responses) ?>)</h2>
    <a href="?key=<?= urlencode($key) ?>&export=1" class="rounded-lg border border-slate-300 px-3 py-1.5">Download CSV</a>
  </div>
  <p class="mb-3 text-slate-600">Attending: <?= count($yes) ?> replies, <?= array_sum(array_column($yes, 'guests')) ?> guests. Not attending: <?= count($responses) - count($yes) ?>.</p>
  <div class="overflow-x-auto"><table class="w-full text-left"><tr class="text-slate-500"><th>Name</th><th>Attending</th><th>Guests</th><th>Wishes</th><th></th></tr>
  <?php foreach (array_reverse($responses, true) as $i => $r): ?>
    <tr class="border-t align-top"><td class="py-1 pr-2"><?= e($r['name']) ?></td><td><?= $r['attendance'] === 'yes' ? 'Yes' : 'No' ?></td><td><?= (int)$r['guests'] ?></td><td class="pr-2"><?= e($r['message']) ?></td>
      <td><form method="post" onsubmit="return confirm('Delete this entry?')"><input type="hidden" name="key" value="<?= e($key) ?>"><input type="hidden" name="action" value="del"><input type="hidden" name="i" value="<?= $i ?>"><button class="text-red-700 underline">Delete</button></form></td></tr>
  <?php endforeach; ?></table></div>
  <?php if ($responses): ?>
  <form method="post" class="mt-4" onsubmit="return confirm('Delete ALL responses? This cannot be undone.')"><input type="hidden" name="key" value="<?= e($key) ?>"><input type="hidden" name="action" value="clear"><button class="rounded-lg border border-red-300 text-red-700 px-3 py-1.5">Delete all responses</button></form>
  <p class="mt-2 text-xs text-slate-500">Deleting here removes entries from this website only, not from your Google Sheet.</p>
  <?php endif; ?>
</section>
</div></body></html>