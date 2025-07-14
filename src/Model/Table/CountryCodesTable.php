<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CountryCodes Model
 *
 * @property \App\Model\Table\RidersTable&\Cake\ORM\Association\HasMany $Riders
 * @property \App\Model\Table\TeamsTable&\Cake\ORM\Association\HasMany $Teams
 *
 * @method \App\Model\Entity\CountryCode newEmptyEntity()
 * @method \App\Model\Entity\CountryCode newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CountryCode> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CountryCode get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CountryCode findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CountryCode patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CountryCode> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CountryCode|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CountryCode saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CountryCode>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CountryCode>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CountryCode>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CountryCode> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CountryCode>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CountryCode>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CountryCode>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CountryCode> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CountryCodesTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('country_codes');
        $this->setDisplayField('country_code');
        $this->setPrimaryKey('id');

        $this->hasMany('Riders', [
            'foreignKey' => 'country_code_id',
        ]);
        $this->hasMany('Teams', [
            'foreignKey' => 'country_code_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->scalar('country_code')
            ->maxLength('country_code', 3)
            ->requirePresence('country_code', 'create')
            ->notEmptyString('country_code');

        $validator
            ->scalar('country_name')
            ->maxLength('country_name', 255)
            ->requirePresence('country_name', 'create')
            ->notEmptyString('country_name');

        return $validator;
    }
}
