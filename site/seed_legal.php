<?php

/*
 * Creates the legal pages and the navbar that points at them.
 *
 * Operator details are the ones the user supplied: name, country and contact
 * address. Everything that was not supplied (registered address, company
 * number, VAT number, hosting provider) has been removed rather than left as a
 * placeholder, because a legal page with brackets in it is worse than none.
 *
 * Safe to re-run; pages are matched on slug.
 */

use Azuriom\Models\NavbarElement;
use Azuriom\Models\Page;

$operator = 'Matija Colic';
$country = 'Serbia';
$email = 'matijacolic2011@gmail.com';
$updated = '24 August 2026';

$pages = [];

/* ------------------------------------------------------------------- terms */

$pages['terms'] = [
    'title' => 'Terms of Service',
    'description' => 'The terms you agree to when you use SkullClub or buy anything from its store.',
    'content' => <<<HTML
<p class="lead">Last updated: {$updated}. These terms govern your use of the SkullClub server,
this website and its store. By playing on the server, creating an account or buying anything, you
accept them. If you do not accept them, do not use the service.</p>

<h2>1. Who you are contracting with</h2>
<p>The service is operated by {$operator}, based in {$country} ("we", "us", "the operator").
"You" means the person using the service. You can reach us at
<a href="mailto:{$email}">{$email}</a>.</p>

<h2>2. Age and parental consent</h2>
<p>You must be at least 16 years old to hold an account. If you are under the age of majority
where you live, you may only make a purchase with the prior consent of a parent or legal
guardian, and that parent or guardian accepts these terms on your behalf and is responsible for
the payment.</p>
<p>If a purchase is made on your payment method by a minor in your household without your
permission, contact us before contacting your bank. We will normally refund it. See
<a href="/refunds">our refund policy</a>.</p>

<h2>3. Your account</h2>
<p>You are responsible for everything done through your account and for keeping your credentials
secure. You must buy using the exact Minecraft username you play on: ranks are applied to the
name you give at checkout, and we cannot recover a purchase delivered to a name you mistyped.</p>
<p>You may not sell, rent, share or transfer your account.</p>

<h2>4. What you are buying</h2>
<p>Everything sold in our store is <strong>virtual content on our server</strong>. When you buy a
rank you receive a <strong>limited, personal, non-exclusive, non-transferable and revocable
licence</strong> to use that content on our server for as long as we operate it and for as long
as your account is in good standing. You do not acquire ownership of anything.</p>
<p>Virtual content:</p>
<ul>
<li>has no monetary value and cannot be exchanged for money, goods or services outside the game;</li>
<li>may not be sold, traded or transferred to another player, on our server or anywhere else;</li>
<li>may be modified, rebalanced, renamed or discontinued as the server changes.</li>
</ul>
<p>Packages may include cosmetic content, such as hats, wings, backpacks, armour trims and name
colour, and gameplay content, such as additional kits. What a given package includes is stated on
its store page at the time you buy it. Kits and game balance may be changed at any time as
described in clause 10.</p>

<h2>5. Prices and payment</h2>
<p>Prices are shown in the currency displayed at checkout and include applicable taxes unless
stated otherwise. Payments are processed by third-party payment providers; we never see or store
your card details. We may change prices at any time, but a change never affects a purchase
already completed.</p>

<h2>6. Delivery</h2>
<p>Delivery is automatic and normally immediate. If you are offline, the purchase is applied the
next time you connect. Delivery depends on the server being reachable; a delay caused by
downtime or by a fault at your payment provider is not a failure to deliver.</p>
<p>If a purchase has not been delivered within 48 hours, contact us at
<a href="mailto:{$email}">{$email}</a> with your transaction reference and we will deliver it
manually or refund it.</p>

<h2>7. Right of withdrawal</h2>
<p>Where consumer law gives you a right to withdraw from a distance contract, commonly 14 days,
that right does not apply to digital content supplied immediately once you have given your
express prior consent to immediate performance and acknowledged that you thereby lose the right
of withdrawal. You give that consent and that acknowledgement at checkout.</p>
<p>Until delivery has begun, you may withdraw and receive a full refund.</p>

<h2>8. Refunds and chargebacks</h2>
<p>Our refund policy is set out separately at <a href="/refunds">Refund Policy</a> and forms part
of these terms.</p>
<p>If you initiate a chargeback instead of contacting us, the purchased content is removed
automatically and your account may be suspended until the matter is resolved. This does not
affect any statutory right you have to dispute a payment you did not authorise.</p>

<h2>9. Conduct</h2>
<p>You must not: cheat, use unauthorised clients or modifications that give an advantage, exploit
bugs, harass other players, post unlawful or hateful content, attempt to disrupt or gain
unauthorised access to the service, or use the service for anything unlawful.</p>
<p>We may issue warnings, remove content, suspend or permanently ban an account for breach of
these rules. <strong>A ban or suspension for breach of these terms does not entitle you to a
refund</strong> of purchases already delivered, to the extent permitted by law.</p>

<h2>10. Availability and changes to the service</h2>
<p>The service is provided on an "as is" and "as available" basis. We do not guarantee that it
will be uninterrupted, error-free, or preserved indefinitely. We may, at any time and without
compensation, change game mechanics, reset worlds or statistics, alter or withdraw cosmetics,
kits and ranks, or discontinue the server entirely.</p>
<p>Where we permanently discontinue the whole service, we will give reasonable notice on this
site where it is practical to do so.</p>

<h2>11. Limitation of liability</h2>
<p>To the fullest extent permitted by applicable law:</p>
<ul>
<li>our total aggregate liability to you arising out of or in connection with the service is
limited to the total amount you paid us in the twelve months before the event giving rise to the
claim;</li>
<li>we are not liable for indirect or consequential loss, loss of profit, loss of data, loss of
progress, loss of virtual content, or loss arising from downtime, world resets or account
suspension.</li>
</ul>
<p><strong>Nothing in these terms excludes or limits liability that cannot lawfully be excluded
or limited</strong>, including liability for death or personal injury caused by negligence, for
fraud or fraudulent misrepresentation, or for any liability that mandatory consumer protection
law reserves to you. If you are a consumer, your statutory rights are unaffected by these terms.</p>

<h2>12. Indemnity</h2>
<p>You agree to hold us harmless from any claim, loss or expense arising from your breach of
these terms or your unlawful use of the service, to the extent permitted by law.</p>

<h2>13. Not affiliated with Mojang or Microsoft</h2>
<p>SkullClub is not affiliated with, endorsed by, sponsored by or associated with Mojang AB,
Microsoft Corporation or any of their affiliates. "Minecraft" is a trademark of Mojang AB. Your
use of the Minecraft client is governed by your own agreement with Mojang, which is separate from
these terms.</p>

<h2>14. Changes to these terms</h2>
<p>We may update these terms. The version in force is the one published on this page, and the
date at the top tells you when it last changed. A material change will be announced on the site.
Continuing to use the service after a change means you accept the updated terms.</p>

<h2>15. Governing law and disputes</h2>
<p>These terms are governed by the law of the Republic of {$country}, and the courts of the
Republic of {$country} have jurisdiction. If you are a consumer resident elsewhere, you keep the
protection of the mandatory consumer rules of the country where you live, and you may be able to
bring proceedings in your local courts.</p>
<p>Before starting proceedings, please contact us at <a href="mailto:{$email}">{$email}</a> so we
can try to resolve the matter.</p>

<h2>16. Severability</h2>
<p>If any provision of these terms is found unenforceable, the rest remains in force and the
unenforceable provision is replaced by the enforceable provision closest to its intent.</p>

<h2>17. Contact</h2>
<p>{$operator}, {$country}. Email: <a href="mailto:{$email}">{$email}</a>.</p>
HTML,
];

/* ----------------------------------------------------------------- refunds */

$pages['refunds'] = [
    'title' => 'Refund Policy',
    'description' => 'When we refund a purchase, how to ask, and what a chargeback does.',
    'content' => <<<HTML
<p class="lead">Last updated: {$updated}. This policy forms part of our
<a href="/terms">Terms of Service</a>.</p>

<h2>Digital content, delivered immediately</h2>
<p>Everything we sell is virtual content delivered to your account automatically, usually within
seconds. At checkout you consent to that immediate delivery and acknowledge that you lose the
statutory right of withdrawal once delivery has begun. Until delivery has begun you may cancel
for a full refund.</p>

<h2>When we will refund you</h2>
<p>We refund, without argument, when:</p>
<ul>
<li>the purchase was never delivered and we cannot deliver it;</li>
<li>you were charged twice for the same thing;</li>
<li>a payment was made on your card by a minor in your household without your permission;</li>
<li>a payment was made fraudulently by someone who is not you;</li>
<li>we permanently discontinue the server shortly after your purchase.</li>
</ul>

<h2>When we normally will not</h2>
<ul>
<li>You changed your mind after the content was delivered.</li>
<li>You bought the wrong tier, or bought on a mistyped username you have since corrected.</li>
<li>You were banned or suspended for breaking the rules.</li>
<li>You stopped playing.</li>
<li>A cosmetic, kit, rank or game mechanic was changed, rebalanced or retired as the server
evolved.</li>
</ul>
<p>These are our normal decisions, not a removal of your rights. If mandatory consumer law in
your country gives you a refund we have refused, that law wins.</p>

<h2>How to ask</h2>
<p>Email <a href="mailto:{$email}">{$email}</a> from the address you paid with, including your
Minecraft username, the date, the amount and the transaction reference. We answer as quickly as
we can, and always within a reasonable time.</p>

<h2>What a refund does to your account</h2>
<p>A refunded purchase is removed from your account automatically. If a rank is refunded, the
rank is revoked.</p>

<h2>Chargebacks</h2>
<p>If you raise a chargeback with your bank instead of contacting us, the purchased content is
removed automatically and your account may be suspended while the dispute runs. Please contact us
first: we can usually resolve it faster than your bank can, and a chargeback costs us a fee on
top of the refund.</p>
<p>This does not affect your right to dispute a payment you genuinely did not authorise.</p>
HTML,
];

/* ----------------------------------------------------------------- privacy */

$pages['privacy'] = [
    'title' => 'Privacy Policy',
    'description' => 'What personal data we collect, why we hold it, and the rights you have over it.',
    'content' => <<<HTML
<p class="lead">Last updated: {$updated}. This policy explains what we do with your personal
data.</p>

<h2>Who is responsible</h2>
<p>The data controller is {$operator}, {$country}. For any question about your data, or to
exercise a right below, write to <a href="mailto:{$email}">{$email}</a>.</p>

<h2>What we collect and why</h2>
<table class="table">
<thead><tr><th>Data</th><th>Why</th><th>Lawful basis</th></tr></thead>
<tbody>
<tr><td>Minecraft username and UUID</td><td>To run the game service and deliver purchases</td><td>Performance of a contract</td></tr>
<tr><td>Email address</td><td>Account, receipts, support</td><td>Performance of a contract</td></tr>
<tr><td>Password (hashed)</td><td>To secure your account</td><td>Performance of a contract</td></tr>
<tr><td>IP address and connection logs</td><td>Security, anti-cheat, ban enforcement, fraud prevention</td><td>Legitimate interest</td></tr>
<tr><td>Purchase records (amount, date, package, reference)</td><td>To deliver purchases, handle refunds and meet accounting obligations</td><td>Contract and legal obligation</td></tr>
<tr><td>In-game chat and moderation records</td><td>Moderation and dispute handling</td><td>Legitimate interest</td></tr>
</tbody>
</table>
<p><strong>We never receive or store your card number.</strong> Payments are handled entirely by
our payment providers.</p>

<h2>Who we share it with</h2>
<p>Only with processors who need it to run the service: our payment providers, our hosting
provider, and any anti-cheat or moderation service we use. We do not sell your data and we do not
share it for advertising.</p>

<h2>How long we keep it</h2>
<ul>
<li>Account data: for as long as your account exists, and a short period afterwards.</li>
<li>Connection and moderation logs: no longer than we need them for security and moderation.</li>
<li>Ban records: as long as the ban is in force, and afterwards where needed to enforce it.</li>
<li>Purchase and invoice records: as long as tax and accounting law requires.</li>
</ul>

<h2>Your rights</h2>
<p>Subject to the conditions in applicable data protection law, you may ask us to give you a copy
of your data, correct it, delete it, restrict or object to our processing of it, or provide it in
a portable format. You may withdraw consent where processing is based on consent, and you may
complain to your national supervisory authority.</p>
<p>Deleting your account does not delete records we must keep by law, such as invoices, or records
needed to enforce a ban.</p>

<h2>Cookies</h2>
<p>We use cookies that are strictly necessary to keep you logged in and to secure forms. We do not
use advertising cookies. If we ever add analytics, we will ask for your consent first.</p>

<h2>Children</h2>
<p>The service is not directed at children under 16. If you believe a child has given us personal
data, contact <a href="mailto:{$email}">{$email}</a> and we will delete it.</p>

<h2>Transfers outside your country</h2>
<p>Our providers may process data outside your country. Where that happens we rely on the transfer
safeguards permitted by applicable law.</p>
HTML,
];

/* ------------------------------------------------------------ legal notice */

$pages['legal'] = [
    'title' => 'Legal Notice',
    'description' => 'Who publishes SkullClub and how to reach them.',
    'content' => <<<HTML
<h2>Publisher</h2>
<p>
{$operator}<br>
{$country}<br>
Email: <a href="mailto:{$email}">{$email}</a>
</p>

<h2>Intellectual property</h2>
<p>The name SkullClub, the site design, its texts and its images are the property of the publisher
unless stated otherwise, and may not be reproduced without written permission. Minecraft is a
trademark of Mojang AB. SkullClub is not affiliated with, endorsed by or associated with Mojang AB
or Microsoft Corporation.</p>

<h2>Credits</h2>
<p>The rank icons on this site are by Lorc and Delapouite, from
<a href="https://game-icons.net" target="_blank" rel="noopener noreferrer">game-icons.net</a>,
used under the
<a href="https://creativecommons.org/licenses/by/3.0/" target="_blank" rel="noopener noreferrer">Creative
Commons Attribution 3.0</a> licence. They have been recoloured and their background removed.</p>

<h2>Reporting unlawful content</h2>
<p>To report unlawful content published on this site or on the server, write to
<a href="mailto:{$email}">{$email}</a> describing the content and where it appears. We will act
promptly.</p>
HTML,
];

foreach ($pages as $slug => $data) {
    $page = Page::firstOrNew(['slug' => $slug]);
    $page->title = $data['title'];
    $page->description = $data['description'];
    $page->content = $data['content'];
    $page->is_enabled = true;
    $page->save();

    echo "page /{$slug} - {$data['title']}\n";
}

/* --------------------------------------------------------------- the navbar */

NavbarElement::query()->delete();

NavbarElement::forceCreate([
    'name' => 'Home', 'value' => '#', 'type' => 'home', 'position' => 0, 'new_tab' => false,
]);

NavbarElement::forceCreate([
    'name' => 'Store', 'value' => '/shop', 'type' => 'link', 'position' => 1, 'new_tab' => false,
]);

NavbarElement::forceCreate([
    'name' => 'Wiki', 'value' => '/wiki', 'type' => 'link', 'position' => 2, 'new_tab' => false,
]);

$legal = NavbarElement::forceCreate([
    'name' => 'Legal', 'value' => '#', 'type' => 'dropdown', 'position' => 3, 'new_tab' => false,
]);

$children = [
    ['Terms of Service', '/terms'],
    ['Refund Policy', '/refunds'],
    ['Privacy Policy', '/privacy'],
    ['Legal Notice', '/legal'],
];

foreach ($children as $i => [$name, $value]) {
    NavbarElement::forceCreate([
        'name' => $name, 'value' => $value, 'type' => 'link',
        'position' => $i, 'parent_id' => $legal->id, 'new_tab' => false,
    ]);
}

echo "navbar rebuilt: ".NavbarElement::count()." elements\n";
echo "done\n";
