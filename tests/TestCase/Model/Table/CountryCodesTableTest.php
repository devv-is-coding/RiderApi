<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CountryCodesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CountryCodesTable Test Case
 */
class CountryCodesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CountryCodesTable
     */
    protected $CountryCodes;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.CountryCodes',
        'app.Riders',
        'app.Teams',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('CountryCodes') ? [] : ['className' => CountryCodesTable::class];
        $this->CountryCodes = $this->getTableLocator()->get('CountryCodes', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CountryCodes);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\CountryCodesTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
