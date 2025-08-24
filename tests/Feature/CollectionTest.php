<?php

namespace Tests\Feature;

use App\Data\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CollectionTest extends TestCase
{
    public function testCollection()
    {
        $collection = collect([1, 2, 3, 4]);
        $this->assertEqualsCanonicalizing([1, 2, 3, 4], $collection->all());
    }

    public function testForeach()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        foreach ($collection as $index => $value) {
            $this->assertEquals($index + 1, $value);
        }
    }

    public function testCrud()
    {
        $collection = collect([]);
        $collection->push(1, 2, 3, 4, 5);
        $this->assertEqualsCanonicalizing([1, 2, 3, 4, 5], $collection->all());

        $collection->pop();
        $this->assertEqualsCanonicalizing([1, 2, 3, 4], $collection->all());
    }

    public function testMap()
    {
        $collection = collect([1, 2, 3, 4]);
        $result = $collection->map(function ($item) {
            return $item * 2;
        });

        $this->assertEqualsCanonicalizing([2, 4, 6, 8], $result->all());
    }

    public function testMapInto()
    {
        $collection = collect(['Dony']);
        $result = $collection->mapInto(Person::class);
        self::assertEqualsCanonicalizing([new Person('Dony')], $result->all());
    }

    public function testMapSpread()
    {
        $collection = collect([
            ['Dony', 'Yuli'],
            ['Andika', 'Pratama']
        ]);

        $result = $collection->mapSpread(function (string $firstName, string $lastName) {
            $fullName = $firstName . ' ' . $lastName;
            return new Person($fullName);
        });

        self::assertEqualsCanonicalizing([
            new Person('Dony Yuli'),
            new Person('Andika Pratama')
        ], $result->all());
    }

    public function testMapToGroups()
    {
        $collection = collect([
            [
                'name' => 'Dony',
                'departement' => 'IT'
            ],
            [
                'name' => 'Andi',
                'departement' => 'IT'
            ],
            [
                'name' => 'Dika',
                'departement' => 'IT'
            ],
            [
                'name' => 'Eko',
                'departement' => 'HR'
            ],
            [
                'name' => 'Budi',
                'departement' => 'HR'
            ]
        ]);

        $result = $collection->mapToGroups(function ($person) {
            return [
                $person['departement'] => $person['name']
            ];
        });

        self::assertEqualsCanonicalizing([
            'IT' => collect(['Dony', 'Andi', 'Dika']),
            'HR' => collect(['Eko', 'Budi'])
        ], $result->all());
    }

    public function testZip()
    {
        $collection1 = collect([1, 2, 3, 4]);
        $collection2 = collect([2, 4, 6, 8]);

        $result = $collection1->zip($collection2);

        self::assertEquals([
            collect([1, 2]),
            collect([2, 4]),
            collect([3, 6]),
            collect([4, 8]),
        ], $result->all());
    }


    public function testConcat()
    {
        $collection1 = collect([1, 2, 3, 4]);
        $collection2 = collect([5, 6, 7, 8]);

        $result = $collection1->concat($collection2);

        self::assertEqualsCanonicalizing([1, 2, 3, 4, 5, 6, 7, 8], $result->all());
    }

    public function testCombine()
    {
        $key = collect(['name', 'address']);
        $value = collect(['Dony', 'Tangerang']);
        $result = $key->combine($value);

        self::assertEqualsCanonicalizing([
            'name' => 'Dony',
            'address' => 'Tangerang'
        ], $result->all());
    }

    public function testColapse()
    {
        $collection = collect(
            [
                [1, 2, 3],
                [4, 5, 6],
                [7, 8, 9]
            ]
        );
        $result = $collection->collapse();

        self::assertEqualsCanonicalizing([1, 2, 3, 4, 5, 6, 7, 8, 9], $result->all());
    }

    public function testFlatMap()
    {
        $collection = collect([
            [
                'name' => 'Dony',
                'hobbies' => ['Coding', 'Reading']
            ],

            [
                'name' => 'Budi',
                'hobbies' => ['Shooping', 'Traveling']
            ],
        ]);

        $result = $collection->flatMap(function ($item) {
            return $item['hobbies'];
        });

        self::assertEqualsCanonicalizing(['Coding', 'Reading', 'Shooping', 'Traveling'], $result->all());
    }

    public function testJoin()
    {
        $collection = collect(['Dony', 'Yuli', 'Handoko']);
        self::assertEquals('Dony Yuli Handoko', $collection->join(' '));
        self::assertEquals('Dony-Yuli-Handoko', $collection->join('-'));
        self::assertEquals('Dony-Yuli_Handoko', $collection->join('-', '_'));
    }

    public function testFilter()
    {
        $collection = collect([
            'eko' => 90,
            'dony' => 100,
            'dika' => 50,
            'rama' => 60
        ]);

        $result = $collection->filter(function ($item) {
            return $item >= 90;
        });

        self::assertEquals([
            'eko' => 90,
            'dony' => 100
        ], $result->all());
    }

    public function testFilterIndex()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9, 10]);
        $result = $collection->filter(function ($value) {
            return $value % 2 == 0;
        });

        self::assertEqualsCanonicalizing([2, 4, 6, 8, 10], $result->all());
    }

    public function testPartition()
    {
        $collection = collect([
            'eko' => 90,
            'dony' => 100,
            'dika' => 50,
            'rama' => 60,
            'sandika' => 90,
            'tyo' => 70,
            'andi' => 80
        ]);

        [$result1, $result2] = $collection->partition(function ($item) {
            return $item >= 80;
        });

        self::assertEquals([
            'eko' => 90,
            'dony' => 100,
            'sandika' => 90,
            'andi' => 80
        ], $result1->all());

        self::assertEquals([
            'dika' => 50,
            'rama' => 60,
            'tyo' => 70,

        ], $result2->all());
    }

    public function testTesting()
    {
        $collection = collect(['Dony', 'Yuli', 'Handoko']);
        self::assertTrue($collection->contains('Dony'));
        self::assertTrue($collection->contains(function ($item) {
            return $item == 'Dony';
        }));
    }
}
