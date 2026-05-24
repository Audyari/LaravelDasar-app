<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\Foo;
use App\Data\Bar;

class FooBarTest extends TestCase
{
    public function test_foo_can_hello()
    {
        $foo = new Foo();
        $result = $foo->hello();

        $this->assertEquals('Hello from Foo!', $result);
        $this->assertIsString($result);
    }

    public function test_bar_with_di_can_greet()
    {
        $foo = new Foo();
        $bar = new Bar($foo);
        $result = $bar->greet();

        $this->assertEquals('Hello from Foo!', $result);
    }


    public function test_bar_can_use_mock_foo_for_testing()
    {
        $mockFoo = $this->createMock(Foo::class);
        $mockFoo->expects($this->once())
            ->method('hello')
            ->willReturn('Mocked Hello from Test!');

        $bar = new Bar($mockFoo);
        $result = $bar->greet();

        $this->assertEquals('Mocked Hello from Test!', $result);
    }

    public function test_bar_can_use_different_mock_scenarios()
    {
        $mockFoo1 = $this->createMock(Foo::class);
        $mockFoo1->method('hello')->willReturn('Good Morning!');
        $bar1 = new Bar($mockFoo1);
        $this->assertEquals('Good Morning!', $bar1->greet());

        $mockFoo2 = $this->createMock(Foo::class);
        $mockFoo2->method('hello')->willReturn('Good Afternoon!');
        $bar2 = new Bar($mockFoo2);
        $this->assertEquals('Good Afternoon!', $bar2->greet());
    }

    public function test_without_di_is_hard_to_test()
    {
        $this->assertTrue(true);
    }

    public function test_di_performance()
    {
        $foo = new Foo();

        $start = microtime(true);
        for ($i = 0; $i < 1000; $i++) {
            $bar = new Bar($foo);
            $bar->greet();
        }
        $diTime = microtime(true) - $start;

        $this->assertIsFloat($diTime);
        $this->assertLessThan(1, $diTime);
    }

    public function test_bar_gets_its_own_foo_instance()
    {
        $foo1 = new Foo();
        $foo2 = new Foo();

        $bar1 = new Bar($foo1);
        $bar2 = new Bar($foo2);

        $this->assertNotSame($foo1, $foo2);
        $this->assertEquals('Hello from Foo!', $bar1->greet());
        $this->assertEquals('Hello from Foo!', $bar2->greet());
    }

    /**
     * 🚏 TEST 1: BIND() - object BARU setiap kali
     */
    public function test_bind_creates_new_bar_instance()
    {
        // 📦 Daftarkan Bar dengan bind()
        $this->app->bind(Bar::class, function ($app) {
            return new Bar($app->make(Foo::class));
        });

        // 🔧 Ambil object pertama
        $bar1 = app(Bar::class);

        // 🔧 Ambil object kedua
        $bar2 = app(Bar::class);

        // ✅ BIND: object BERBEDA!
        $this->assertNotSame($bar1, $bar2);

        // ✅ Tapi keduanya bisa greet
        $this->assertEquals('Hello from Foo!', $bar1->greet());
        $this->assertEquals('Hello from Foo!', $bar2->greet());
    }

    /**
     * 🚏 TEST 2: SINGLETON() - object SAMA setiap kali
     */
    public function test_singleton_returns_same_bar_instance()
    {
        // 📦 Daftarkan Bar dengan singleton()
        // $this->app->singleton(Bar::class, function ($app) {
        //     return new Bar($app->make(Foo::class));
        // });

        // 🔧 Ambil object pertama
        $bar1 = app(Bar::class);

        // 🔧 Ambil object kedua
        $bar2 = app(Bar::class);

        // ✅ SINGLETON: object SAMA!
        $this->assertSame($bar1, $bar2);

        // ✅ Keduanya bisa greet
        $this->assertEquals('Hello from Foo!', $bar1->greet());
        $this->assertEquals('Hello from Foo!', $bar2->greet());
    }

    /**
     * 🚏 TEST 3: INSTANCE() - object SUDAH JADI
     */
    public function test_instance_registers_existing_bar_object()
    {
        // 🔧 Buat object Bar dulu (lengkap dengan Foo)
        $existingBar = new Bar(new Foo());

        // 📦 Daftarkan object yang sudah jadi
        $this->app->instance(Bar::class, $existingBar);

        // 🔧 Ambil dari container
        $bar1 = app(Bar::class);
        $bar2 = app(Bar::class);

        // ✅ INSTANCE: object SAMA dengan yang didaftarkan!
        $this->assertSame($existingBar, $bar1);
        $this->assertSame($bar1, $bar2);

        // ✅ Bisa greet
        $this->assertEquals('Hello from Foo!', $bar1->greet());
    }

    public function testBarIsRegistered()
    {
        // ✅ Cek binding ada
        $isBound = app()->bound(Bar::class);
        $this->assertTrue($isBound, 'Bar harus terdaftar di container');
    }

    public function testBarCanBeCreated()
    {
        // ✅ Ambil Bar dari container
        $bar = app(Bar::class);

        $this->assertInstanceOf(Bar::class, $bar);
        $this->assertEquals('Hello from Foo!', $bar->greet());
    }

    public function testBarIsSingleton()
    {
        // ✅ Ambil dua kali
        $bar1 = app(Bar::class);
        $bar2 = app(Bar::class);

        // ✅ Singleton: object SAMA
        $this->assertSame($bar1, $bar2);
    }

    public function testFooAutoResolve()
    {
        // ✅ Foo juga bisa diambil langsung
        $foo = app(Foo::class);

        $this->assertInstanceOf(Foo::class, $foo);
        $this->assertEquals('Hello from Foo!', $foo->hello());
    }
}
