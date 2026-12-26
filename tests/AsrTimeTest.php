<?php

namespace Mawaqit\PrayerTimes {
    // Replaces date() inside the library, to calculate at another time of the day.
    function date(string $format, ?int $timestamp = null): string
    {
        return \date($format, $timestamp ?? $GLOBALS['asrTestNow'] ?? \time());
    }
}

namespace {
    require_once realpath(__DIR__ . '/../vendor/autoload.php');

    use Mawaqit\PrayerTimes\PrayerTimes;

    class AsrTimeTest extends PHPUnit\Framework\TestCase
    {
        protected function tearDown(): void
        {
            unset($GLOBALS['asrTestNow']);
        }

        public function testAsrDoesNotDependOnTheTimeOfTheCalculation()
        {
            $asr = [];
            foreach (range(0, 23) as $hour) {
                $GLOBALS['asrTestNow'] = mktime($hour, 0, 0, 1, 15, 2026);
                $pt = new PrayerTimes('MWL');
                $date = new DateTime('2026-03-20', new DateTimeZone('Europe/Brussels'));
                $asr[] = $pt->getTimes($date, 50.85, 4.35)['Asr'];
            }
            $this->assertEquals(['16:08'], array_values(array_unique($asr)));
        }
    }
}
