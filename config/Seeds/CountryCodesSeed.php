<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * CountryCodes seed.
 */
class CountryCodesSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/4/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            ['country_code'=> 'PHL', 'country_name'=> 'Philippines'],
            ['country_code'=> 'USA', 'country_name'=> 'United States'],
            ['country_code'=> 'JPN', 'country_name'=> 'Japan'],
            ['country_code'=> 'FRA', 'country_name'=> 'France'],
            ['country_code'=> 'DEU', 'country_name'=> 'Germany'],
            ['country_code'=> 'CAN', 'country_name'=> 'Canada'],
            ['country_code'=> 'AUS', 'country_name'=> 'Australia'],
            ['country_code'=> 'GBR', 'country_name'=> 'United Kingdom'],
            ['country_code'=> 'BRA', 'country_name'=> 'Brazil'],
            ['country_code'=> 'IND', 'country_name'=> 'India'],
            ['country_code'=> 'CHN', 'country_name'=> 'China'],
            ['country_code'=> 'RUS', 'country_name'=> 'Russia'],
            ['country_code'=> 'ZAF', 'country_name'=> 'South Africa'],
            ['country_code'=> 'ITA', 'country_name'=> 'Italy'],
            ['country_code'=> 'ESP', 'country_name'=> 'Spain'],
            ['country_code'=> 'KOR', 'country_name'=> 'South Korea'],
            ['country_code'=> 'IDN', 'country_name'=> 'Indonesia'],
            ['country_code'=> 'MEX', 'country_name'=> 'Mexico'],
            ['country_code'=> 'SAU', 'country_name'=> 'Saudi Arabia'],
            ['country_code'=> 'TUR', 'country_name'=> 'Turkey'],
        ];


        $table = $this->table('country_codes');
        $table->insert($data)->save();
    }
}
