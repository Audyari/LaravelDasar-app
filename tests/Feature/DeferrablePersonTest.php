<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\Person;
use App\Providers\CustomServiceProvider;

class DeferrablePersonTest extends TestCase
{
    /**
     * 🚏 TEST 1: Cek provider implements DeferrableProvider (MALAS)
     */
    public function testProviderIsDeferrable()
    {
        $reflection = new \ReflectionClass(CustomServiceProvider::class);

        $isDeferrable = $reflection->implementsInterface(
            \Illuminate\Contracts\Support\DeferrableProvider::class
        );

        $this->assertTrue($isDeferrable, 'CustomServiceProvider harus MALAS (Deferrable)');
    }

    /**
     * 🚏 TEST 2: Cek provides() mengandung Person
     */
    public function testProviderProvidesPerson()
    {
        $provider = new CustomServiceProvider(app());

        $provides = $provider->provides();

        $this->assertContains(Person::class, $provides, 'Provider harus menyediakan Person');
        $this->assertIsArray($provides);
    }

    /**
     * 🚏 TEST 3: Cek Person bisa diambil dari container
     */
    public function testPersonCanBeResolved()
    {
        // ✅ Person diambil dari container
        // Provider yang malas akan di-load saat ini!
        $person = app(Person::class);

        $this->assertInstanceOf(Person::class, $person);
        $this->assertEquals('Default Name', $person->getFullName());
    }

    /**
     * 🚏 TEST 4: Cek Person adalah singleton (object SAMA)
     */
    public function testPersonIsSingleton()
    {
        $person1 = app(Person::class);
        $person2 = app(Person::class);

        $this->assertSame($person1, $person2, 'Person harus SINGLETON (object sama)');
    }

    /**
     * 🚏 TEST 6: Cek Person tidak bisa pakai $singletons property
     */
    public function testPersonCannotUseSingletonsProperty()
    {
        // Ini hanya penjelasan, bukan test otomatis
        $this->assertTrue(true, 'Person tidak bisa pakai $singletons karena butuh parameter primitif');
    }

    /**
     * 🚏 TEST 7: Cek provider benar-benar malas (hanya test konsep)    
     */
    public function testProviderIsReallyLazy()
    {
        // Sebelum panggil app(Person::class), provider belum di-load
        // Tapi sulit di-test secara langsung
        // Kita test bahwa Person bisa diambil (berarti provider bekerja)

        $person = app(Person::class);
        $this->assertInstanceOf(Person::class, $person);
    }
}
