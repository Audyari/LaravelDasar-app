<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\Person;

class PersonTest extends TestCase
{
    /**
     * 🚏 TEST: Membuat object Person via Service Container
     */
    public function test_person_via_service_container()
    {
        // ✅ PAKAI SERVICE CONTAINER!
        $person = app()->make(Person::class, [
            'firstName' => 'Audyari',
            'lastName' => 'Wiyono'
        ]);

        // ✅ Cek hasilnya
        $this->assertEquals('Audyari Wiyono', $person->getFullName());
        $this->assertEquals('Audyari', $person->firstName);
        $this->assertEquals('Wiyono', $person->lastName);
    }

    /**
     * 🚏 TEST: Dengan nama berbeda
     */
    public function test_person_different_names_via_container()
    {
        $person = app()->make(Person::class, [
            'firstName' => 'Budi',
            'lastName' => 'Santoso'
        ]);

        $this->assertEquals('Budi Santoso', $person->getFullName());
    }

    /**
     * 🚏 TEST 3: Bind Person di dalam test
     */
    public function test_bind_person_in_test()
    {
        // 🔧 BIND LANGSUNG DI TEST!
        $this->app->bind(Person::class, function ($app) {
            return new Person('Default', 'Name');
        });

        // 🚀 PANGGIL DENGAN app()
        $person = app(Person::class);

        // ✅ VERIFIKASI
        $this->assertEquals('Default Name', $person->getFullName());
        $this->assertInstanceOf(Person::class, $person);
    }


    /**
     * 🚏 TEST: Singleton menghasilkan object yang SAMA setiap kali
     */
    public function test_singleton_returns_same_instance()
    {
        // 🔧 Daftarkan Person sebagai SINGLETON
        $this->app->singleton(Person::class, function ($app) {
            return new Person('Singleton', 'Person');
        });

        // 🚀 Ambil object pertama
        $person1 = app(Person::class);

        // 🚀 Ambil object kedua
        $person2 = app(Person::class);

        // ✅ HARUS object yang SAMA!
        $this->assertSame($person1, $person2);

        // ✅ Nilai juga sama
        $this->assertEquals('Singleton Person', $person1->getFullName());
        $this->assertEquals('Singleton Person', $person2->getFullName());
    }

    /**
     * 🚏 TEST: Instance mendaftarkan object yang sudah jadi ke container
     */
    public function test_instance_registers_existing_object()
    {
        // 🔧 Buat object Person terlebih dahulu
        $existingPerson = new Person('Existing', 'Object');

        // 📦 Daftarkan object yang sudah jadi ke container pake instance()
        $this->app->instance(Person::class, $existingPerson);

        // 🚀 Ambil dari container
        $personFromContainer = app(Person::class);

        // ✅ Harus object yang SAMA (bukan copy)
        $this->assertSame($existingPerson, $personFromContainer);

        // ✅ Nilai juga sama
        $this->assertEquals('Existing Object', $personFromContainer->getFullName());
    }
}
