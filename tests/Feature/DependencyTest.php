<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\Foo;
use App\Data\Bar;

// Buat interface & implementasi
interface GreetingInterface
{
    public function say();
}

class EnglishGreeting implements GreetingInterface
{
    public function say()
    {
        return 'Hello!';
    }
}

class DependencyTest extends TestCase
{
    /**
     * 🚏 TEST 1: Container bisa bikin Foo
     */
    public function test_container_can_create_foo()
    {
        // ✅ Container bikin Foo
        $foo = app(Foo::class);

        // ✅ Pastikan object Foo
        $this->assertInstanceOf(Foo::class, $foo);

        // ✅ Pastikan method hello() bisa dipanggil
        $this->assertEquals('Hello from Foo!', $foo->hello());
    }

    /**
     * 🚏 TEST 2: Container bisa bikin Bar dengan auto inject Foo
     */
    public function test_container_can_create_bar_with_auto_injection()
    {
        // ✅ Container bikin Bar (otomatis inject Foo!)
        $bar = app(Bar::class);

        // ✅ Pastikan object Bar
        $this->assertInstanceOf(Bar::class, $bar);

        // ✅ Pastikan method greet() bisa dipanggil
        $this->assertEquals('Hello from Foo!', $bar->greet());
    }

    /**
     * 🚏 TEST 3: Setiap panggil app() menghasilkan object yang berbeda (bind)
     */
    public function test_app_returns_new_instance_each_time()
    {
        $foo1 = app(Foo::class);
        $foo2 = app(Foo::class);

        // ✅ Karena bind, harus beda object
        $this->assertNotSame($foo1, $foo2);
    }

    /**
     * 🚏 TEST 4: Singleton menghasilkan object yang sama
     */
    public function test_singleton_returns_same_instance()
    {
        // Daftarkan Foo sebagai singleton di provider
        $this->app->singleton(Foo::class, function () {
            return new Foo();
        });

        $foo1 = app(Foo::class);
        $foo2 = app(Foo::class);

        // ✅ Singleton harus object yang SAMA
        $this->assertSame($foo1, $foo2);
    }

    /**
     * 🚏 TEST 5: bind() vs singleton() perbandingan
     */
    public function test_bind_vs_singleton()
    {
        // ✅ bind() - beda object setiap kali
        $this->app->bind(Foo::class, function () {
            return new Foo();
        });

        $bindFoo1 = app(Foo::class);
        $bindFoo2 = app(Foo::class);
        $this->assertNotSame($bindFoo1, $bindFoo2);

        // ✅ singleton() - object sama
        $this->app->singleton(Bar::class, function ($app) {
            return new Bar($app->make(Foo::class));
        });

        $singletonBar1 = app(Bar::class);
        $singletonBar2 = app(Bar::class);
        $this->assertSame($singletonBar1, $singletonBar2);
    }

    /**
     * 🚏 TEST 6: Container bisa inject dependency manual
     */
    public function test_container_can_inject_manual_dependency()
    {
        // Bikin Foo manual
        $foo = new Foo();

        // Inject manual ke Bar
        $bar = app()->make(Bar::class, ['foo' => $foo]);

        $this->assertEquals('Hello from Foo!', $bar->greet());
    }

    /**
     * 🚏 TEST 7: Container bisa resolve class dengan parameter array
     */
    public function test_container_resolve_with_parameters()
    {
        // Buat class yang butuh parameter tambahan
        $this->app->bind('Calculator', function ($app, $params) {
            return new class($params['value']) {
                private int $value;  // ← TAMBAHKAN int

                public function __construct(int $value)  // ← TAMBAHKAN int
                {
                    $this->value = $value;
                }

                public function getValue(): int  // ← TAMBAHKAN : int
                {
                    return $this->value;
                }
            };
        });

        $calculator = app()->make('Calculator', ['value' => 100]);
        $this->assertEquals(100, $calculator->getValue());
    }

    /**
     * 🚏 TEST 8: Container bisa cek apakah binding ada
     */
    public function test_container_can_check_binding_exists()
    {
        // 🔧 FIX: Daftarkan dulu binding-nya
        $this->app->bind('MyCustomService', function () {
            return new Foo();
        });

        // Cek binding yang sudah didaftarkan
        $this->assertTrue(app()->bound('MyCustomService'));

        // Cek binding yang tidak ada (default Foo tidak terdaftar sebagai string)
        $this->assertFalse(app()->bound('NonExistentClass'));

        // Cek class Foo (container bisa resolve tapi tidak terdaftar explicit)
        // Catatan: bound() hanya untuk binding EXPLICIT, bukan auto-resolve
    }

    /**
     * 🚏 TEST 9: Container bisa hapus binding
     */
    public function test_container_can_forget_binding()
    {
        $this->app->instance('temp', new Foo());
        $this->assertTrue($this->app->bound('temp'));

        $this->app->forgetInstance('temp');  // ✅ Bisa karena $this->app
        $this->assertFalse($this->app->bound('temp'));
    }

    /**
     * 🚏 TEST 10: Container bisa tag multiple services
     */
    public function test_container_can_tag_services()
    {
        // Daftarkan beberapa service dengan tag
        app()->bind('service1', function () {
            return 'Service 1';
        });

        app()->bind('service2', function () {
            return 'Service 2';
        });

        app()->tag(['service1', 'service2'], 'important');

        // Ambil semua service dengan tag 'important'
        $tagged = app()->tagged('important');

        $this->assertCount(2, $tagged);
        $this->assertContains('Service 1', $tagged);
        $this->assertContains('Service 2', $tagged);
    }

    /**
     * 🚏 TEST 11: Container bisa resolve interface ke implementasi
     */
    public function test_container_can_resolve_interface()
    {

        // Bind interface ke implementasi
        $this->app->bind(GreetingInterface::class, EnglishGreeting::class);

        // Resolve interface
        $greeting = app(GreetingInterface::class);

        $this->assertInstanceOf(GreetingInterface::class, $greeting);
        $this->assertEquals('Hello!', $greeting->say());
    }

    /**
     * 🚏 TEST 12: Test bahwa Bar benar-benar menerima Foo dari container
     */
    /**
     * 🚏 TEST 12: Test bahwa Bar benar-benar menerima Foo dari container (FIXED)
     */
    public function test_bar_receives_foo_from_container()
    {
        // 🔧 FIX: Daftarkan Foo sebagai singleton
        $this->app->singleton(Foo::class, function () {
            return new Foo();
        });

        // Ambil Bar dari container
        $bar = app(Bar::class);

        // Ambil Foo dari container (ini yang SAMA dengan yang di-inject ke Bar)
        $foo = app(Foo::class);

        // Buktikan bahwa di dalam Bar ada Foo
        $this->assertEquals($foo->hello(), $bar->greet());

        // Gunakan reflection untuk lihat property private $foo
        $reflection = new \ReflectionClass($bar);
        $property = $reflection->getProperty('foo');
        $property->setAccessible(true);
        $barFoo = $property->getValue($bar);

        // 🔧 Sekarang akan SAME karena Foo singleton
        $this->assertSame($foo, $barFoo);
    }

    /**
     * 🚏 TEST 13: Demonstrasi beda bind vs singleton (TAMBAHAN)
     */
    public function test_demonstrate_bind_vs_singleton_in_bar()
    {
        // TEST dengan bind (default) - Bar bikin Foo baru setiap kali
        $this->app->bind(Foo::class, function () {
            return new Foo();
        });

        $bar1 = app(Bar::class);
        $bar2 = app(Bar::class);

        // Ambil Foo dari masing-masing Bar
        $reflection = new \ReflectionClass($bar1);
        $property = $reflection->getProperty('foo');
        $property->setAccessible(true);

        $fooInBar1 = $property->getValue($bar1);
        $fooInBar2 = $property->getValue($bar2);

        // bind → Foo di setiap Bar BERBEDA
        $this->assertNotSame($fooInBar1, $fooInBar2);

        // TEST dengan singleton - Bar pake Foo yang SAMA
        $this->app->singleton(Foo::class, function () {
            return new Foo();
        });

        $bar3 = app(Bar::class);
        $bar4 = app(Bar::class);

        $fooInBar3 = $property->getValue($bar3);
        $fooInBar4 = $property->getValue($bar4);

        // singleton → Foo di setiap Bar SAMA
        $this->assertSame($fooInBar3, $fooInBar4);
    }
}
