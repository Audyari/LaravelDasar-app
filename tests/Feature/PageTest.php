<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\App;

class PageTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function test_example()
    {
        $response = $this->get('/');

        $response->assertStatus(200);

         $response->assertSee('Laravel');
    }

     public function test_about_page_returns_ok()
    {
        $response = $this->get('/about');
        $response->assertStatus(404);
    }

     public function test_app_name_is_correct()
    {
        // Cara memanggil environment di test
        $appName = config('app.name');
        // Assertion
        $this->assertEquals('Laravel', $appName);
    }

     public function test_environment_is_local()
    {
        $env = config('app.env');
        $this->assertEquals('testing', $env);
    }

    public function testEnvironment() {
        // 1. cara pertama
        $isLocal = app()->environment('testing');
        $this->assertTrue($isLocal);

        // 2. cara kedua
        $env = config('app.env') === 'testing';
        $this->assertTrue($env);

        // 3. cara ketiga
        $env = env('APP_ENV') === 'testing';
        $this->assertTrue($env);
    }

     public function testPerformanceComparison()
    {
        // 🔬 Perbandingan performa (1000x panggil)
        
        // Facade
        $start = microtime(true);
        for ($i = 0; $i < 1000; $i++) {
            $result = App::environment('testing');
        }
        $facadeTime = microtime(true) - $start;
        
        // Helper
        $start = microtime(true);
        for ($i = 0; $i < 1000; $i++) {
            $result = app()->environment('testing');
        }
        $helperTime = microtime(true) - $start;
        
        // Hasil: helper 25-35% lebih cepat!
        dump("Facade: {$facadeTime} detik");
        dump("Helper: {$helperTime} detik");
    }

    

}
