<?php
$eyebrow ??= 'Admissions open';
$title ??= 'Begin your next chapter at Lorem Ipsum University.';
$text ??= 'Applications for the 2027 intake are now open. Talk to our admissions team, book a campus tour, or start your application online.';
$primaryLabel ??= 'Start your application';
$primaryUrl ??= $site->find('admissions')?->url() ?? $site->url();
$secondaryLabel ??= 'Contact admissions';
$secondaryUrl ??= $site->find('contact')?->url() ?? $site->url();
?>
<section class="container-page mt-20">
  <div class="relative overflow-hidden rounded-3xl bg-forest px-6 py-14 text-paper sm:px-12 sm:py-16">
    <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full border border-paper/10"></div>
    <div class="absolute -bottom-28 right-24 h-64 w-64 rounded-full border border-paper/10"></div>
    <div class="relative max-w-2xl">
      <p class="text-xs font-semibold uppercase tracking-[0.22em] text-gold-soft"><?= esc($eyebrow) ?></p>
      <h2 class="mt-4 font-serif text-4xl font-semibold leading-tight text-paper sm:text-5xl"><?= esc($title) ?></h2>
      <p class="mt-5 text-base leading-7 text-paper/75"><?= esc($text) ?></p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a class="btn-gold" href="<?= $primaryUrl ?>"><?= esc($primaryLabel) ?></a>
        <a class="btn border border-paper/30 text-paper hover:border-paper hover:bg-paper/10" href="<?= $secondaryUrl ?>"><?= esc($secondaryLabel) ?></a>
      </div>
    </div>
  </div>
</section>
