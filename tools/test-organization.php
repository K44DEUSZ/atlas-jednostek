<?php

declare(strict_types=1);

define('ABSPATH', __DIR__);
require dirname(__DIR__).'/includes/organization.php';

use function Kaadeusz\AtlasJednostek\sanitize_organization;
use function Kaadeusz\AtlasJednostek\unit_filter_keys;
use function Kaadeusz\AtlasJednostek\unit_input_errors;
use function Kaadeusz\AtlasJednostek\unit_type_label;

$cases = 0;
function verify(bool $condition, string $message): void
{
    global $cases;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    $cases++;
}

$troop = sanitize_organization(['unit_type' => 'troop', 'methodologies' => ['scout', 'rover']]);
verify(unit_type_label($troop) === 'Drużyna Wielopoziomowa', 'Multiple methodologies must produce a multilevel troop.');
verify(unit_filter_keys($troop) === ['harcerze', 'wedrownicy', 'wielopoziomowe'], 'All selected methodologies must be available to filters.');
verify(unit_input_errors($troop, $troop, true) === [], 'A complete troop must be publishable.');

$emptyTroop = sanitize_organization(['unit_type' => 'troop']);
verify(count(unit_input_errors($emptyTroop, $emptyTroop, true)) === 1, 'Publishing a troop must require a methodology.');
verify(unit_input_errors($emptyTroop, $emptyTroop, false) === [], 'An incomplete troop must be saveable as a draft.');
verify(unit_type_label($emptyTroop) === 'Drużyna', 'A missing methodology must not imply a multilevel troop.');

$pack = sanitize_organization(['unit_type' => 'troop', 'methodologies' => ['cub']]);
verify($pack['unit_type'] === 'pack' && $pack['methodologies'] === ['cub'], 'The cub methodology alone must produce a pack.');
$group = sanitize_organization(['unit_type' => 'group', 'methodologies' => ['scout']]);
verify($group['methodologies'] === [], 'A group must not retain troop methodologies.');

$club = sanitize_organization(['unit_type' => 'club', 'club_type' => 'rescue_group']);
verify($club['specialty'] === 'rescue' && unit_input_errors($club, $club, true) === [], 'A rescue group must receive the rescue specialty.');
$circle = sanitize_organization(['unit_type' => 'circle']);
verify(count(unit_input_errors($circle, $circle, true)) === 1, 'Publishing a circle must require its type.');
$point = sanitize_organization(['unit_type' => 'group', 'latitude' => '0', 'longitude' => '0']);
verify($point['latitude'] === '0' && $point['longitude'] === '0', 'Zero coordinates must remain valid.');
verify(count(unit_input_errors(['latitude' => '52'], $group, false)) === 1, 'A partial point must be rejected even in a draft.');

echo 'Organization rules OK ('.$cases.' cases).'.PHP_EOL;
