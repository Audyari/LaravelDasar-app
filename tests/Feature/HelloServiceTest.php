<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Data\HelloService;
use App\Data\HelloServiceIndonesia;
use App\Providers\CustomServiceProvider;

class HelloServiceTest extends TestCase
{
    /**
     * Test Cara 1: bind()
     * Bind akan membuat instance BARU setiap kali dipanggil (resolve).
     */
    public function testBind()
    {
        // 1. Daftarkan ke container
        // Artinya: "Kalau ada yang minta HelloService, buatkan baru HelloServiceIndonesia"
        $this->app->bind(HelloService::class, HelloServiceIndonesia::class);

        // 2. Ambil objek dari container (Resolve)
        $obj1 = $this->app->make(HelloService::class);
        $obj2 = $this->app->make(HelloService::class);

        // 3. Tes fungsionalitas
        $this->assertEquals("Halo Budi", $obj1->sayHello("Budi"));

        // 4. Tes perilaku bind: Harusnya objeknya BERBEDA (beda memori/instance)
        $this->assertNotSame($obj1, $obj2, "Bind harus membuat instance baru setiap kali resolve.");
    }

    /**
     * Test Cara 2: singleton()
     * Singleton hanya akan membuat instance SATU KALI, lalu digunakan terus menerus.
     */
    public function testSingleton()
    {
        // 1. Daftarkan ke container sebagai singleton
        //$this->app->singleton(HelloService::class, HelloServiceIndonesia::class);

        // 2. Ambil objek dari container
        $obj1 = $this->app->make(HelloService::class);
        $obj2 = $this->app->make(HelloService::class);

        // 3. Tes fungsionalitas
        $this->assertEquals("Halo Joko", $obj1->sayHello("Joko"));

        // 4. Tes perilaku singleton: Harusnya objeknya SAMA (satu memori/instance)
        $this->assertSame($obj1, $obj2, "Singleton harus mengembalikan instance yang sama.");
    }

    /**
     * Test Cara 3: instance()
     * Instance digunakan jika kita sudah membuat objeknya manual, lalu kita masukkan ke container.
     */
    public function testInstance()
    {
        // 1. Buat objek secara manual dulu (di luar container)
        $objekManual = new HelloServiceIndonesia();

        // Mungkin kita bisa modif properties khusus sebelum dimasukkan ke container
        // (Contoh: $objekManual->setConfig('something')) 

        // 2. Masukkan objek yang sudah jadi ke container
        $this->app->instance(HelloService::class, $objekManual);

        // 3. Ambil objek dari container
        $objDariContainer = $this->app->make(HelloService::class);

        // 4. Tes fungsionalitas
        $this->assertEquals("Halo Siti", $objDariContainer->sayHello("Siti"));

        // 5. Tes perilaku instance: Harusnya SAMA PERSIS dengan objek yang kita buat manual tadi
        $this->assertSame($objekManual, $objDariContainer, "Instance harus mengembalikan objek yang sama persis dengan yang di-input.");
    }

    // Cara 1: Cek provider spesifik
    public function testProviderIsRegistered()
    {
        $providers = app()->getProviders(\App\Providers\CustomServiceProvider::class);

        $this->assertNotEmpty($providers, 'CustomServiceProvider harus terdaftar');
    }

    // Cara 2: Cek dengan bound (Lebih sederhana)
    public function testProviderBindingWorks()
    {
        // Cek apakah binding HelloService ada (berarti provider bekerja)
        $isBound = app()->bound(\App\Data\HelloService::class);

        $this->assertTrue($isBound, 'HelloService harus terdaftar di container');
    }
}
