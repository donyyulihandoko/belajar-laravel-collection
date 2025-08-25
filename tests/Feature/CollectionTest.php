<?php

namespace Tests\Feature;

use App\Data\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\LazyCollection;

use function PHPUnit\Framework\isEmpty;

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

    public function testGrupBy()
    {
        $collection = collect([
            [
                'name' => 'dony',
                'departement' => 'IT'
            ],
            [
                'name' => 'dika',
                'departement' => 'IT'
            ],
            [
                'name' => 'rama',
                'departement' => 'IT'
            ],
            [
                'name' => 'duta',
                'departement' => 'HR'
            ],
            [
                'name' => 'satria',
                'departement' => 'HR'
            ],
            [
                'name' => 'rafa',
                'departement' => 'HR'
            ],
        ]);

        $result = $collection->groupBy('departement');

        self::assertEquals([
            'IT' => collect([
                [
                    'name' => 'dony',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'dika',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'rama',
                    'departement' => 'IT'
                ],
            ]),
            'HR' => collect([
                [
                    'name' => 'duta',
                    'departement' => 'HR'
                ],
                [
                    'name' => 'satria',
                    'departement' => 'HR'
                ],
                [
                    'name' => 'rafa',
                    'departement' => 'HR'
                ],
            ])
        ], $result->all());

        $result2 = $collection->groupBy(function ($value, $key) {
            return strtolower($value['departement']);
        });

        self::assertEquals([
            'it' => collect([
                [
                    'name' => 'dony',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'dika',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'rama',
                    'departement' => 'IT'
                ],
            ]),
            'hr' => collect([
                [
                    'name' => 'duta',
                    'departement' => 'HR'
                ],
                [
                    'name' => 'satria',
                    'departement' => 'HR'
                ],
                [
                    'name' => 'rafa',
                    'departement' => 'HR'
                ],
            ])
        ], $result2->all());
    }

    public function testSlice()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result = $collection->slice(3);

        self::assertEqualsCanonicalizing([4, 5, 6, 7, 8, 9], $result->all());

        $result2 = $collection->slice(3, 2);
        self::assertEqualsCanonicalizing([4, 5], $result2->all());
    }

    public function testTake()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result1 = $collection->take(3);
        self::assertEqualsCanonicalizing([1, 2, 3], $result1->all());

        $result2 = $collection->takeUntil(function ($value, $key) {
            return $value == 3;
        });
        self::assertEqualsCanonicalizing([1, 2], $result2->all());

        $result3 = $collection->takeWhile(function ($value, $key) {
            return $value < 3;
        });
        self::assertEqualsCanonicalizing([1, 2], $result3->all());
    }

    public function testChunk()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9, 10]);
        $result = $collection->chunk(3);
        self::assertEqualsCanonicalizing([1, 2, 3], $result->all()[0]->all());
        self::assertEqualsCanonicalizing([4, 5, 6], $result->all()[1]->all());
        self::assertEqualsCanonicalizing([7, 8, 9], $result->all()[2]->all());
        self::assertEqualsCanonicalizing([10], $result->all()[3]->all());
    }

    public function testFirst()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result = $collection->first();
        self::assertEqualsCanonicalizing(1, $result);

        $result2 = $collection->first(function ($value, $key) {
            return $value > 5;
        });
        self::assertEqualsCanonicalizing(6, $result2);

        $result3 = $collection->last();
        self::assertEqualsCanonicalizing(9, $result3);

        $result4 = $collection->last(function ($value, $key) {
            return $value < 5;
        });
        self::assertEqualsCanonicalizing(4, $result4);
    }

    public function testRandom()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result = $collection->random();
        self::assertTrue(in_array($result, [1, 2, 3, 4, 5, 6, 7, 8, 9]));

        // $result2 = $collection->random(5);
        // self::assertEquals([1, 2, 3, 4, 5], $result2->all());
    }

    public function testExistingValue()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        self::assertFalse($collection->isEmpty());
        self::assertTrue($collection->isNotEmpty());
        self::assertTrue($collection->contains(2));
        self::assertTrue($collection->contains(function ($value) {
            return $value == 5;
        }));
        self::assertFalse($collection->contains(10));
    }

    public function testOrdering()
    {
        $collection = collect([2, 4, 5, 6, 7, 1, 8, 9, 3]);
        $result = $collection->sort();
        self::assertEqualsCanonicalizing([1, 2, 3, 4, 5, 6, 7, 8, 9], $result->all());
        $result = $collection->sortDesc();
        self::assertEqualsCanonicalizing([9, 8, 7, 6, 5, 4, 3, 2, 1], $result->all());
    }

    public function testAgregate()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result1 = $collection->sum();
        self::assertEquals(45, $result1);

        $result2 = $collection->average();
        self::assertEquals(5, $result2);

        $result3 = $collection->min();
        self::assertEquals(1, $result3);

        $result4 = $collection->max();
        self::assertEquals(9, $result4);
    }

    public function testReduce()
    {
        $collection = collect([1, 2, 3, 4, 5, 6, 7, 8, 9]);
        $result = $collection->reduce(function ($carry, $item) {
            return $carry + $item;
        });
        self::assertEquals(45, $result);
    }

    public function testLazyCollection()
    {
        $collection = LazyCollection::make(function () {
            $value = 0;
            while (true) {
                yield $value;
                $value++;
            }
        });

        $result = $collection->take(10);
        self::assertEqualsCanonicalizing([0, 1, 2, 3, 4, 5, 6, 7, 8, 9,], $result->all());
    }
}
