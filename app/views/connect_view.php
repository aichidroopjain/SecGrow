<?php hero(c('connect.eyebrow'), c('connect.title'), c('connect.intro'), image('hero_connect', '/assets/img/band.jpg')); ?>
<section class="section">
  <div class="wrap connect-grid">
    <div class="card form-card">
      <?php if (!empty($sent)): ?>
        <div class="thanks" role="status"><h2>Thank you</h2><p><?= e(c('connect.thanks')) ?></p><?php if (!empty($booked)): ?><p><strong>Your preferred time for a call:</strong><br><?= e($booked) ?> (India time)</p><?php endif ?></div>
      <?php else: ?>
      <h2><?= e(c('connect.form_title')) ?></h2>
      <p class="small-note">* Required field</p>
      <?php if (!empty($errors)): ?><div class="errors" role="alert"><p>Please check the following:</p><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach ?></ul></div><?php endif ?>
      <form method="post" action="/connect" class="enquiry">
        <?= csrf_field() ?>
        <input type="hidden" name="ts" value="<?= time() ?>">
        <div class="hp" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label>Name *<input type="text" name="name" required maxlength="100" placeholder="Enter your name" value="<?= e($old['name'] ?? '') ?>"></label>
        <label>Enquiry about *<select name="topic" required><option value="">Select an option</option><?php foreach (lines(c('connect.topics')) as $t): ?><option<?= ($old['topic'] ?? '') === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?></select></label>
        <div class="two-fields">
          <div class="phone-field"><span class="lbl" id="lbl-phone"><?= e(c('connect.phone_label')) ?> *</span>
            <div class="phone-group">
              <select name="isd" aria-label="<?= e(c('connect.isd_label')) ?>" autocomplete="tel-country-code"><?php $isdOld = $old['isd'] ?? 'India:91'; foreach (isd_codes() as [$cn, $cc]): ?><option value="<?= e($cn . ':' . $cc) ?>"<?= $isdOld === $cn . ':' . $cc ? ' selected' : '' ?>>+<?= e($cc) ?> <?= e($cn) ?></option><?php endforeach ?></select>
              <input type="text" name="phone" required maxlength="20" inputmode="tel" autocomplete="tel-national" aria-labelledby="lbl-phone" placeholder="Mobile number" value="<?= e($old['phone_raw'] ?? '') ?>">
            </div></div>
          <label><?= e(c('connect.email_label')) ?> *<input type="text" name="email" required maxlength="120" inputmode="email" autocomplete="email" placeholder="name@example.com" value="<?= e($old['email'] ?? '') ?>"></label>
        </div>
        <?php if (booking_on()): $none = ($old['pref'] ?? 'none') !== 'pick'; ?>
        <fieldset class="slots" id="slot-picker" data-open="<?= e(json_encode($open)) ?>" data-minutes="<?= (int)(s('book_slot_minutes') ?: 60) ?>" data-empty="<?= e(c('connect.slot_empty')) ?>">
          <legend><?= e(c('connect.slot_title')) ?></legend>
          <div class="pref-choice">
            <label class="pref-btn"><input type="radio" name="pref" value="none" id="enq-pref"<?= $none ? ' checked' : '' ?>><span><?= e(c('connect.slot_none')) ?></span></label>
            <label class="pref-btn"><input type="radio" name="pref" value="pick" id="enq-pref-pick"<?= $none ? '' : ' checked' ?>><span><?= e(c('connect.slot_pick')) ?></span></label>
          </div>
          <input type="hidden" name="pref_date" id="enq-pref_date" value="<?= e($old['pref_date'] ?? '') ?>">
          <input type="hidden" name="pref_time" id="enq-pref_time" value="<?= e($old['pref_time'] ?? '') ?>">
          <div class="slot-panel" hidden>
          <p class="small-note"><?= e(c('connect.slot_help')) ?></p>
          <div class="slot-ui">
            <div class="cal" aria-label="Choose a day"></div>
            <div class="times"><p class="times-head" aria-live="polite"></p><div class="time-list"></div></div>
          </div>
          <p class="slot-chosen" aria-live="polite"></p>
          </div>
          <noscript><p class="small-note">Picking a date and time needs JavaScript. Without it, please keep the first option selected.</p></noscript>
        </fieldset>
        <?php endif ?>
        <label>Message (optional)<textarea name="message" rows="4" maxlength="2000" placeholder="Type your message here…"><?= e($old['message'] ?? '') ?></textarea></label>
        <label class="check"><input type="checkbox" name="consent" value="1" required> <span><?= e(c('connect.consent')) ?> *</span></label>
        <label class="check"><input type="checkbox" name="marketing" value="1"> <span><?= e(c('connect.marketing')) ?> (optional)</span></label>
        <button class="btn btn-teal" type="submit"><?= e(c('connect.button')) ?></button>
        <p class="small-note"><?= e(c('connect.privacy_note')) ?> Read our <a href="/privacy">Privacy Policy</a>.</p>
      </form>
      <?php endif ?>
    </div>
    <div>
      <?php if (onboarding_url() !== ''): ?><div class="card onboard-card"><h2 class="h3"><?= e(s('onboarding_label')) ?></h2><p><?= e(s('onboarding_text')) ?></p><a class="btn btn-gold" href="<?= e(onboarding_url()) ?>" rel="noopener"><?= e(s('onboarding_label')) ?> →</a></div><?php endif ?>
      <h2 class="h3"><?= e(c('connect.direct')) ?></h2>
      <p><strong>Email</strong><br><a href="mailto:<?= e(s('email')) ?>"><?= e(s('email')) ?></a></p>
      <p><strong>Phone</strong><br><a href="tel:<?= e(preg_replace('/[^0-9+]/', '', s('phone'))) ?>"><?= e(s('phone')) ?></a></p>
      <?php if (s('whatsapp') !== ''): ?><p><strong>WhatsApp</strong><br><a href="https://wa.me/<?= e(preg_replace('/\D/', '', s('whatsapp'))) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p><?php endif ?>
      <?php if ($icons = social_icons('dark')): ?><p><strong>Follow SECGROW®</strong></p><?= $icons ?><?php endif ?>
    </div>
  </div>
</section>
<section class="section alt" id="grievances">
  <div class="wrap narrow">
    <p class="eyebrow"><?= e(c('connect.griev_label')) ?></p>
    <h2><?= e(c('connect.griev_title')) ?></h2>
    <p><?= e(c('connect.griev_text')) ?></p>
    <p><strong>Grievance contact:</strong> <?= e(s('griev_name')) ?><br>Email: <a href="mailto:<?= e(s('griev_email')) ?>"><?= e(s('griev_email')) ?></a> · Phone: <a href="tel:<?= e(preg_replace('/[^0-9+]/', '', s('griev_phone'))) ?>"><?= e(s('griev_phone')) ?></a></p>
    <p>We confirm receipt within <?= e(s('griev_ack_days')) ?> working days and aim to answer within <?= e(s('griev_resolve_days')) ?> calendar days.</p>
    <div class="prose"><?= clean_html(c('connect.griev_escalation')) ?></div>
    <p><a class="text-link" href="/grievance-redressal">Read our grievance redressal process →</a></p>
  </div>
</section>
