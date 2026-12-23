<?php

declare(strict_types=1);

namespace Tests\Unit\Supports;

use App\Supports\Services\Products\Traits\NormalizesProductServiceInput;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class HelpersTest extends TestCase
{
    public function test_string_to_array_splits_trims_and_drops_empty_values(): void
    {
        self::assertSame(['uk', 'en'], string_to_array(' uk , ,en '));
        self::assertSame(['a', 'b'], string_to_array('a|b', '|'));
        self::assertSame([], string_to_array(null));
        self::assertSame([], string_to_array('  '));
    }

    #[DataProvider('telephones')]
    public function test_parse_telephone_fills_the_mask(string $telephone, string $expected): void
    {
        self::assertSame($expected, parse_telephone($telephone));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function telephones(): array
    {
        return [
            'with country code'  => ['+38 (067) 123-45-67', '+38 (067) 123-45-67'],
            'without code'       => ['0671234567', '+38 (067) 123-45-67'],
            'too short'          => ['067', '+38 (067) ___-__-__'],
            'longer than a mask' => ['067123456789', '+38 (067) 123-45-67'],
        ];
    }

    public function test_trim_strs_in_arr_keeps_keys_and_other_types(): void
    {
        self::assertSame(
            ['name' => 'a', 3 => 5, 'list' => [' b ']],
            trim_strs_in_arr(['name' => ' a ', 3 => 5, 'list' => [' b ']]),
        );
    }

    public function test_get_now_date_uses_the_given_or_the_configured_time_zone(): void
    {
        config(['app.timezone' => 'Europe/Kyiv']);

        self::assertSame('Europe/Kyiv', get_now_date()->getTimezone()->getName());
        self::assertSame('Asia/Tokyo', get_now_date('Asia/Tokyo')->getTimezone()->getName());

        config(['app.timezone' => null]);

        self::assertSame(Carbon::now()->getTimezone()->getName(), get_now_date()->getTimezone()->getName());
    }

    public function test_positive_int_list_is_the_same_in_the_helper_and_in_the_trait(): void
    {
        $service = new class () {
            use NormalizesProductServiceInput;

            /**
             * @param  array<mixed>  $values
             * @return list<int>
             */
            public function run(array $values, bool $is_sort): array
            {
                return $this->normalizePositiveIntList($values, $is_sort);
            }
        };
        $values = ['x' => '7', 3, '7', 0, -1, null, 'abc', '12abc', 2.9, true];

        foreach ([normalize_positive_int_list(...), $service->run(...)] as $normalize) {
            self::assertSame([7, 3, 12, 2, 1], $normalize($values, false));
            self::assertSame([1, 2, 3, 7, 12], $normalize($values, true));
            self::assertSame([], $normalize([], false));
            // A nested array is not an ID; an integer cast would turn it into ID 1.
            self::assertSame([5], $normalize([[9], 5], false));
        }
    }

    public function test_normalize_array_payload_keeps_arrays_as_they_are(): void
    {
        self::assertSame(['a' => 1, 5 => 'b'], normalize_array_payload(['a' => 1, 5 => 'b']));
        self::assertSame([], normalize_array_payload('text'));
        self::assertSame([], normalize_array_payload(null));
    }
}
