<?php

/*
 * Seeds the SkullClub store: one server bridge, a Ranks category, and the four
 * rank packages. Commands use the FFA-Core plugin's real /rank command and the
 * shop's {player} placeholder.
 *
 * Safe to run more than once - everything is matched on a stable key first.
 */

use Azuriom\Models\Server;
use Azuriom\Models\Setting;
use Azuriom\Plugin\Shop\Models\Category;
use Azuriom\Plugin\Shop\Models\Package;
use Illuminate\Support\Str;

/* ------------------------------------------------------------------ server */

$server = Server::firstOrNew(['name' => 'SkullClub']);
$server->address = 'play.skullclub.net';
$server->port = 25565;
$server->type = 'mc-azlink';
$server->token = $server->token ?: Str::random(32);
$server->home_display = true;
$server->save();

echo "server #{$server->id} ({$server->type})\n";
echo "azlink token: {$server->token}\n";

/* ---------------------------------------------------------------- settings */

Setting::updateSettings([
    'shop.currency' => 'USD',
    'shop.home_message' => 'Ranks stack. Each tier keeps everything the tier below it unlocks.',
]);

/* -------------------------------------------------------------- categories */

$ranks = Category::firstOrNew(['slug' => 'ranks']);
$ranks->name = 'Ranks';
$ranks->icon = 'bi bi-bar-chart-steps';
$ranks->position = 0;
$ranks->is_enabled = true;
$ranks->save();

echo "category #{$ranks->id} ranks\n";

/* ---------------------------------------------------------------- packages */

$tiers = [
    [
        'rank' => 'skull-guard',
        'name' => 'Skull Guard',
        'price' => 4.99,
        'position' => 0,
        'short' => 'Every hat, plus this tier\'s FFA kits.',
        'description' => "<p>The first rung. Unlocks every hat in <code>/cosmetics</code>, worn at spawn.</p>"
            ."<p>Your name picks up a steel tint in chat, tab and above your head.</p>"
            ."<p>Comes with the FFA kits attached to this rank.</p>",
    ],
    [
        'rank' => 'skull-vanguard',
        'name' => 'Skull Vanguard',
        'price' => 9.99,
        'position' => 1,
        'short' => 'Hats, hands and this tier\'s FFA kits.',
        'description' => "<p>Everything Skull Guard unlocks, plus the full hand set - held models that "
            ."animate properly through the walk cycle.</p>"
            ."<p>Name colour moves to cyan.</p>"
            ."<p>Comes with the FFA kits attached to this rank.</p>",
    ],
    [
        'rank' => 'skull-premium',
        'name' => 'Skull Premium',
        'price' => 19.99,
        'position' => 2,
        'short' => 'Backpacks, trims and this tier\'s FFA kits.',
        'description' => "<p>Everything Skull Vanguard unlocks, plus every backpack and armour trims "
            ."in the kit editor.</p>"
            ."<p>Carries a gold <code>PREMIUM</code> prefix in chat.</p>"
            ."<p>Comes with the FFA kits attached to this rank. Trims themselves are cosmetic: they "
            ."change how armour looks, not how it performs.</p>",
    ],
    [
        'rank' => 'skull-p2w',
        'name' => 'Skull P2W',
        'price' => 39.99,
        'position' => 3,
        'short' => 'The whole catalogue and the top FFA kits.',
        'description' => "<p>Everything Skull Premium unlocks, plus all thirteen pairs of wings.</p>"
            ."<p>Red <code>P2W</code> prefix in chat.</p>"
            ."<p>The top of the ladder: the full cosmetic catalogue and the FFA kits attached to "
            ."this rank.</p>",
    ],
];

foreach ($tiers as $tier) {
    $package = Package::firstOrNew([
        'category_id' => $ranks->id,
        'name' => $tier['name'],
    ]);

    $package->category_id = $ranks->id;
    $package->short_description = $tier['short'];
    $package->description = $tier['description'];
    $package->price = $tier['price'];
    $package->position = $tier['position'];
    $package->has_quantity = false;
    $package->is_enabled = true;
    $package->user_limit = 1;

    $package->commands = [
        [
            'trigger' => 'purchase',
            'require_online' => 0,
            'server' => $server->id,
            'ignore_quantity' => 1,
            'commands' => ['rank set {player} '.$tier['rank']],
        ],
        // A chargeback or refund takes the rank straight back off.
        [
            'trigger' => 'chargeback',
            'require_online' => 0,
            'server' => $server->id,
            'ignore_quantity' => 1,
            'commands' => ['rank unset {player}'],
        ],
        [
            'trigger' => 'refund',
            'require_online' => 0,
            'server' => $server->id,
            'ignore_quantity' => 1,
            'commands' => ['rank unset {player}'],
        ],
    ];

    $package->save();

    echo "package #{$package->id} {$package->name} \${$package->price}\n";
}

echo "done\n";
