<?php
require __DIR__ . '/lib.php';
$c = cfg();
$t = theme($c);
$guest = mb_substr(trim($_GET['to'] ?? ''), 0, 80);
$up = fn($f) => $f ? 'uploads/' . rawurlencode($f) : '';
$arch = function ($img, $alt) use ($up) {
    $src = $up($img);
    return '<div class="mx-auto w-full max-w-[9rem] aspect-[4/5] rounded-t-full border-2 border-p p-1.5"><div class="w-full h-full rounded-t-full overflow-hidden bg-ac/40 flex items-center justify-center">'
        . ($src ? '<img src="' . e($src) . '" alt="' . e($alt) . '" class="w-full h-full object-cover">' : '<span class="font-script text-3xl text-p">' . e(mb_substr($alt, 0, 1)) . '</span>')
        . '</div></div>';
};
$story = array_map(fn($l) => array_pad(array_map('trim', explode('|', $l, 2)), 2, ''), lines($c['story']));
$banks = array_map(fn($l) => array_pad(array_map('trim', explode('|', $l, 3)), 3, ''), lines($c['banks']));
$cdl = array_pad(array_map('trim', explode(',', $c['cd_labels'])), 4, '');
$art = $c['cover_art'] ? 'uploads/' . rawurlencode($c['cover_art']) : 'assets/cover-table.png';
$ts = strtotime($c['date']);
$target = $ts ? date('Y-m-d\TH:i:s', $ts) . $c['tz'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['groom_nick'] . ' & ' . $c['bride_nick']) ?> — Wedding Invitation</title>
<link rel="stylesheet" href="<?= e(font_url($t)) ?>">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = { theme: { extend: {
  colors: { p: 'rgb(var(--p) / <alpha-value>)', bg: 'rgb(var(--bg) / <alpha-value>)', s: 'rgb(var(--s) / <alpha-value>)', ink: 'rgb(var(--ink) / <alpha-value>)', ac: 'rgb(var(--ac) / <alpha-value>)' },
  fontFamily: { head: ['var(--f-head)', 'serif'], script: ['var(--f-script)', 'cursive'], body: ['var(--f-body)', 'sans-serif'] } } } };
</script>
<style>
:root{--p:<?= hex_rgb($t['primary']) ?>;--bg:<?= hex_rgb($t['bg']) ?>;--s:<?= hex_rgb($t['surface']) ?>;--ink:<?= hex_rgb($t['ink']) ?>;--ac:<?= hex_rgb($t['accent']) ?>;
--f-head:'<?= e($t['head']) ?>';--f-script:'<?= e($t['script']) ?>';--f-body:'<?= e($t['body']) ?>'}
body{background:rgb(var(--ac)/.35)}
body.locked main>section:not(#cover){display:none}
.wave{--m:radial-gradient(circle 10px at 10px 0,#0000 98%,#000) -10px 0/20px 100%;-webkit-mask:var(--m);mask:var(--m)}
@media (prefers-reduced-motion:reduce){*{scroll-behavior:auto!important}}
</style>
</head>
<body class="locked font-body text-ink">
<main class="mx-auto max-w-md bg-bg min-h-screen shadow-xl">

<section id="cover" class="min-h-screen flex flex-col text-center overflow-hidden"
  <?php if ($c['cover_img']): ?>style="background:linear-gradient(rgb(var(--bg)/.82),rgb(var(--bg)/.92)),url('<?= e($up($c['cover_img'])) ?>') center/cover"<?php endif; ?>>
  <div class="px-6 pt-14 pb-6">
    <p class="text-xs tracking-[0.3em] uppercase"><?= e($c['cover_title']) ?></p>
    <h1 class="font-script text-p leading-[1.05] mt-3 text-[clamp(2.75rem,15vw,4.5rem)] break-words">
      <span class="block"><?= e($c['groom_nick']) ?></span>
      <span class="block"><span class="text-[0.6em]">&amp;</span> <?= e($c['bride_nick']) ?></span>
    </h1>
    <div id="cd" class="inline-flex gap-4 mt-8 rounded-xl bg-ac/50 px-5 py-3" data-target="<?= e($target) ?>">
      <?php foreach (['d', 'h', 'm', 's'] as $i => $k): ?>
      <div><div class="font-head text-3xl font-semibold text-p tabular-nums" data-u="<?= $k ?>">00</div><div class="text-[11px]"><?= e($cdl[$i]) ?></div></div>
      <?php endforeach; ?>
    </div>
    <p class="mt-6 font-head text-lg italic"><?= e($c['cover_note']) ?></p>
    <?php if ($guest): ?><p class="mt-4 text-sm"><?= e($c['dear']) ?></p><p class="font-head text-2xl font-semibold"><?= e($guest) ?></p><?php endif; ?>
    <button id="open" class="mt-6 rounded-full bg-p text-bg px-8 py-3 font-medium focus:outline-none focus-visible:ring-4 ring-ac"><?= e($c['btn_open']) ?></button>
  </div>
  <?php if ($c['show_cover_art'] !== '0'): ?>
  <div role="img" aria-label="" class="mt-auto mx-auto w-[92%] h-52 bg-p"
    style="-webkit-mask:url('<?= e($art) ?>') center bottom/contain no-repeat;mask:url('<?= e($art) ?>') center bottom/contain no-repeat"></div>
  <?php endif; ?>
</section>

<?php if (on('opening')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 text-center">
  <p class="leading-relaxed"><?= nl2br(e($c['opening_text'])) ?></p>
  <blockquote class="mt-10 rounded-2xl border border-p/40 p-6 font-head text-lg italic leading-relaxed">
    <?= nl2br(e($c['verse'])) ?>
    <footer class="mt-3 text-sm not-italic font-body text-p"><?= e($c['verse_source']) ?></footer>
  </blockquote>
</section>
<?php endif; ?>

<?php if (on('couple')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 text-center bg-s">
  <h2 class="font-script text-5xl text-p mb-8"><?= e($c['h_couple']) ?></h2>
  <div class="grid grid-cols-2 gap-4">
    <div><?= $arch($c['groom_img'], $c['groom_full']) ?>
      <h3 class="font-script text-3xl text-p mt-4 break-words"><?= e($c['groom_full']) ?></h3>
      <p class="mt-1 text-xs"><?= e($c['groom_parents']) ?></p></div>
    <div><?= $arch($c['bride_img'], $c['bride_full']) ?>
      <h3 class="font-script text-3xl text-p mt-4 break-words"><?= e($c['bride_full']) ?></h3>
      <p class="mt-1 text-xs"><?= e($c['bride_parents']) ?></p></div>
  </div>
</section>
<?php endif; ?>

<?php if (on('event')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 text-center">
  <h2 class="font-script text-5xl text-p"><?= e($c['h_event']) ?></h2>
  <p class="mt-4 font-head text-2xl"><?= $ts ? e(date('l, j F Y', $ts)) : '' ?></p>
  <div class="grid grid-cols-2 gap-3 mt-8">
    <div class="rounded-xl bg-s border border-p/30 p-4"><div class="font-head text-lg font-semibold text-p"><?= e($c['akad_label']) ?></div><div class="text-sm mt-1"><?= e($c['akad_time']) ?></div></div>
    <div class="rounded-xl bg-s border border-p/30 p-4"><div class="font-head text-lg font-semibold text-p"><?= e($c['recep_label']) ?></div><div class="text-sm mt-1"><?= e($c['recep_time']) ?></div></div>
  </div>
  <p class="mt-8 font-head text-xl font-semibold"><?= e($c['venue']) ?></p>
  <p class="text-sm mt-1"><?= nl2br(e($c['address'])) ?></p>
  <?php if (preg_match('#^https?://#', $c['maps_url'])): ?>
  <a href="<?= e($c['maps_url']) ?>" target="_blank" rel="noopener" class="inline-block self-center mt-6 rounded-full bg-p text-bg px-6 py-2.5 text-sm font-medium"><?= e($c['btn_maps']) ?></a>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php if ($story): ?>
<?php if (on('story')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 bg-s">
  <h2 class="font-script text-5xl text-p text-center mb-10"><?= e($c['h_story']) ?></h2>
  <ol class="relative border-l-2 border-p/40 ml-3 space-y-8">
    <?php foreach ($story as [$ti, $tx]): ?>
    <li class="pl-6 relative"><span class="absolute -left-[9px] top-1.5 w-4 h-4 rounded-full bg-p"></span>
      <h3 class="font-head text-xl font-semibold text-p"><?= e($ti) ?></h3><p class="text-sm mt-1 leading-relaxed"><?= e($tx) ?></p></li>
    <?php endforeach; ?>
  </ol>
</section>
<?php endif; ?>
<?php endif; ?>

<?php if (on('etiquette')): ?>
<section class="min-h-screen flex flex-col justify-center bg-p text-bg px-8 pt-20 pb-16 wave">
  <h2 class="font-script text-5xl text-center mb-10"><?= e($c['h_etiquette']) ?></h2>
  <ul class="grid grid-cols-2 gap-6 text-center text-sm">
    <?php foreach (lines($c['etiquette']) as $i): ?>
    <li class="flex flex-col items-center gap-2"><span class="w-14 h-14 rounded-full bg-bg text-p flex items-center justify-center">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg></span><?= e($i) ?></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<?php if (on('gift')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 text-center">
  <h2 class="font-script text-5xl text-p"><?= e($c['h_gift']) ?></h2>
  <p class="mt-4 text-sm leading-relaxed"><?= e($c['gift_note']) ?></p>
  <?php foreach ($banks as [$b, $n, $h]): ?>
  <div class="mt-5 rounded-xl bg-s border border-p/30 p-4">
    <div class="font-head text-lg font-semibold text-p"><?= e($b) ?></div>
    <div class="text-xl tracking-wider mt-1"><?= e($n) ?></div><div class="text-sm"><?= e($h) ?></div>
    <button type="button" data-copy="<?= e($n) ?>" class="mt-2 text-sm rounded-full border border-p text-p px-4 py-1"><?= e($c['btn_copy']) ?></button>
  </div>
  <?php endforeach; ?>
  <?php if (trim($c['gift_address'])): ?>
  <div class="mt-5 rounded-xl bg-s border border-p/30 p-4 text-sm"><?= nl2br(e($c['gift_address'])) ?>
    <div><button type="button" data-copy="<?= e($c['gift_address']) ?>" class="mt-2 rounded-full border border-p text-p px-4 py-1"><?= e($c['btn_copy']) ?></button></div></div>
  <?php endif; ?>
</section>
<?php endif; ?>

<?php if (on('wishes')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-16 bg-s">
  <h2 class="font-script text-5xl text-p text-center mb-8"><?= e($c['h_wishes']) ?></h2>
  <form id="rsvp" class="space-y-4">
    <label class="block text-sm"><?= e($c['lbl_name']) ?>
      <input name="name" required maxlength="80" value="<?= e($guest) ?>" class="mt-1 w-full rounded-lg border border-p/40 bg-bg px-3 py-2"></label>
    <div class="grid grid-cols-2 gap-3">
      <label class="cursor-pointer"><input type="radio" name="attendance" value="yes" class="peer sr-only" checked>
        <span class="block text-center rounded-lg border border-p px-3 py-2 peer-checked:bg-p peer-checked:text-bg peer-focus-visible:ring-4 ring-ac"><?= e($c['lbl_yes']) ?></span></label>
      <label class="cursor-pointer"><input type="radio" name="attendance" value="no" class="peer sr-only">
        <span class="block text-center rounded-lg border border-p px-3 py-2 peer-checked:bg-p peer-checked:text-bg peer-focus-visible:ring-4 ring-ac"><?= e($c['lbl_no']) ?></span></label>
    </div>
    <label class="block text-sm"><?= e($c['lbl_guests']) ?>
      <select name="guests" class="mt-1 w-full rounded-lg border border-p/40 bg-bg px-3 py-2"><?php for ($i = 1; $i <= 10; $i++) echo "<option>$i</option>"; ?></select></label>
    <label class="block text-sm"><?= e($c['lbl_msg']) ?>
      <textarea name="message" rows="3" maxlength="500" class="mt-1 w-full rounded-lg border border-p/40 bg-bg px-3 py-2"></textarea></label>
    <button class="w-full rounded-full bg-p text-bg py-3 font-medium"><?= e($c['btn_send']) ?></button>
    <p id="status" class="text-sm text-center" role="status"></p>
  </form>
  <div id="wishes" class="mt-10 space-y-3 max-h-96 overflow-y-auto"></div>
</section>
<?php endif; ?>

<?php if (on('closing')): ?>
<section class="min-h-screen flex flex-col justify-center px-8 py-20 text-center">
  <p class="leading-relaxed"><?= nl2br(e($c['closing_text'])) ?></p>
  <p class="font-script text-4xl text-p mt-8"><?= e($c['closing_sign']) ?></p>
</section>
<?php endif; ?>
</main>

<?php if ($c['music']): ?>
<audio id="bgm" src="<?= e($up($c['music'])) ?>" loop preload="auto"></audio>
<button id="mute" aria-label="Toggle music" class="hidden fixed bottom-5 right-5 z-50 w-12 h-12 rounded-full bg-p text-bg shadow-lg">♪</button>
<?php endif; ?>

<script>
const $ = s => document.querySelector(s);
const tgt = new Date($('#cd').dataset.target).getTime();
function tick() {
  let d = Math.max(0, tgt - Date.now()) / 1000;
  const v = { d: Math.floor(d / 86400), h: Math.floor(d % 86400 / 3600), m: Math.floor(d % 3600 / 60), s: Math.floor(d % 60) };
  for (const k in v) $(`[data-u=${k}]`).textContent = String(isNaN(v[k]) ? 0 : v[k]).padStart(2, '0');
}
tick(); setInterval(tick, 1000);
$('#open').onclick = () => {
  document.body.classList.remove('locked');
  const a = $('#bgm'); if (a) { a.play().catch(() => {}); $('#mute').classList.remove('hidden'); }
  $('#cover').nextElementSibling.scrollIntoView({ behavior: 'smooth' });
};
if ($('#mute')) $('#mute').onclick = () => { const a = $('#bgm'); a.paused ? a.play() : a.pause(); };
document.querySelectorAll('[data-copy]').forEach(b => b.onclick = () => navigator.clipboard.writeText(b.dataset.copy).then(() => { const o = b.textContent; b.textContent = '✓'; setTimeout(() => b.textContent = o, 1200); }));
const esc = s => s.replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
async function loadWishes() {
  const r = await (await fetch('api.php')).json();
  $('#wishes').innerHTML = r.map(w => `<div class="rounded-xl bg-bg border border-p/20 p-3"><div class="font-head font-semibold text-p">${esc(w.name)}</div><p class="text-sm">${esc(w.message)}</p></div>`).join('');
}
loadWishes();
$('#rsvp').onsubmit = async ev => {
  ev.preventDefault();
  const f = ev.target, btn = f.querySelector('button');
  btn.disabled = true;
  const r = await fetch('api.php', { method: 'POST', body: new FormData(f) });
  btn.disabled = false;
  $('#status').textContent = r.ok ? <?= json_encode($c['msg_thanks']) ?> : 'Please enter your name and try again.';
  if (r.ok) { f.message.value = ''; loadWishes(); }
};
</script>
</body>
</html>