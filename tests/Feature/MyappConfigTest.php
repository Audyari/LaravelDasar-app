<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MyappConfigTest extends TestCase
{
    /**
    /**
     * 🚏 TEST 1: Cek config myapp ada dan berupa array
     */
    public function test_myapp_config_exists()
    {
        // ✅ Cek config tidak null
        $this->assertNotNull(config('myapp'));
        
        // ✅ Cek config berupa array
        $this->assertIsArray(config('myapp'));
    }
    
    /**
     * 🚏 TEST 2: Cek basic info config
     */
    public function test_basic_info_config()
    {
        // ✅ Cek nilai basic info
        $this->assertEquals('Aplikasi Belajar Laravel', config('myapp.name'));

        $this->assertEquals('1.0.0', config('myapp.version'));
        $this->assertEquals('Programmer Zaman Now', config('myapp.author'));
        
        // ✅ Cek tipe data
        $this->assertIsString(config('myapp.name'));
        $this->assertIsString(config('myapp.version'));
        $this->assertIsString(config('myapp.author'));
    }
    
    /**
     * 🚏 TEST 3: Cek feature flags config
     */
    public function test_feature_flags_config()
    {
        // ✅ Cek nilai feature flags
        $this->assertTrue(config('myapp.features.dark_mode'));
        $this->assertTrue(config('myapp.features.notifications'));
        $this->assertFalse(config('myapp.features.analytics'));
        
        // ✅ Cek tipe data boolean
        $this->assertIsBool(config('myapp.features.dark_mode'));
        $this->assertIsBool(config('myapp.features.notifications'));
        $this->assertIsBool(config('myapp.features.analytics'));
    }
    
    /**
     * 🚏 TEST 4: Cek pagination settings
     */
    public function test_pagination_settings()
    {
        // ✅ Cek nilai pagination
        $this->assertEquals(15, config('myapp.pagination.per_page'));
        $this->assertEquals(100, config('myapp.pagination.max_per_page'));
        
        // ✅ Cek tipe data integer
        $this->assertIsInt(config('myapp.pagination.per_page'));
        $this->assertIsInt(config('myapp.pagination.max_per_page'));
    }
    
    /**
     * 🚏 TEST 5: Cek upload settings
     */
    public function test_upload_settings()
    {
        // ✅ Cek nilai upload
        $this->assertEquals(5 * 1024 * 1024, config('myapp.upload.max_size'));
        $this->assertIsArray(config('myapp.upload.allowed_types'));
        $this->assertEquals('public', config('myapp.upload.disk'));
        
        // ✅ Cek allowed types
        $allowedTypes = config('myapp.upload.allowed_types');
        $this->assertContains('jpg', $allowedTypes);
        $this->assertContains('png', $allowedTypes);
        $this->assertContains('pdf', $allowedTypes);
        $this->assertContains('doc', $allowedTypes);
        $this->assertCount(4, $allowedTypes);
    }
    
    /**
     * 🚏 TEST 6: Cek config dari .env (api_key & debug_mode)
     */
    public function test_config_from_env()
    {
        // ✅ Cek api_key (dari .env atau default)
        $apiKey = config('myapp.api_key');
        $this->assertIsString($apiKey);
        
        // ✅ Cek debug_mode (dari .env atau default)
        $debugMode = config('myapp.debug_mode');
        $this->assertIsBool($debugMode);
        
        // ✅ Catatan: Nilai spesifik tergantung .env
        // Di environment testing, default akan terpakai
    }
    
    /**
     * 🚏 TEST 7: Cek nested services config
     */
    public function test_nested_services_config()
    {
        // ✅ Cek service google
        $googleKey = config('myapp.services.google.key');
        $googleEnabled = config('myapp.services.google.enabled');
        
        $this->assertIsString($googleKey);
        $this->assertIsBool($googleEnabled);
        
        // ✅ Cek service stripe
        $stripeKey = config('myapp.services.stripe.key');
        $stripeSecret = config('myapp.services.stripe.secret');
        
        $this->assertIsString($stripeKey);
        $this->assertIsString($stripeSecret);
    }
    
    /**
     * 🚏 TEST 8: Cek default value jika key tidak ada
     */
    public function test_default_value_for_nonexistent_key()
    {
        // ✅ Cek default value
        $nonExistent = config('myapp.non_existent_key', 'default_value');
        $this->assertEquals('default_value', $nonExistent);
        
        // ✅ Cek tanpa default (harus null)
        $nullValue = config('myapp.non_existent_key');
        $this->assertNull($nullValue);
    }
    
    /**
     * 🚏 TEST 9: Cek bahwa config bisa diakses di controller (simulasi)
     */
    public function test_config_can_be_accessed_in_controller_simulation()
    {
        // ✅ Simulasi seperti di controller
        $appName = config('myapp.name');
        $darkMode = config('myapp.features.dark_mode');
        $perPage = config('myapp.pagination.per_page');
        
        $this->assertNotEmpty($appName);
        $this->assertIsBool($darkMode);
        $this->assertIsInt($perPage);
    }
    
    /**
     * 🚏 TEST 10: Cek bahwa env() TIDAK dipanggil di controller (proof)
     * Catatan: Test ini hanya demonstrasi
     */
    public function test_should_use_config_not_env_in_controller()
    {
        // ✅ BENAR: Pake config()
        $apiKey = config('myapp.api_key');
        
        // ❌ JANGAN: Pake env() di controller
        // $apiKeyWrong = env('MYAPP_API_KEY');
        
        $this->assertIsString($apiKey);
        
        // Catatan: Test ini menunjukkan kita pake config(), bukan env()
        $this->assertTrue(true, "Gunakan config() di controller, BUKAN env()!");
    }
    
    /**
     * 🚏 TEST 11: Cek tipe data semua config
     */
    public function test_all_config_data_types()
    {
        // ✅ Cek tipe data setiap config
        $this->assertIsString(config('myapp.name'));
        $this->assertIsString(config('myapp.version'));
        $this->assertIsString(config('myapp.author'));
        
        $this->assertIsBool(config('myapp.features.dark_mode'));
        $this->assertIsBool(config('myapp.features.notifications'));
        $this->assertIsBool(config('myapp.features.analytics'));
        
        $this->assertIsInt(config('myapp.pagination.per_page'));
        $this->assertIsInt(config('myapp.pagination.max_per_page'));
        
        $this->assertIsInt(config('myapp.upload.max_size'));
        $this->assertIsArray(config('myapp.upload.allowed_types'));
        $this->assertIsString(config('myapp.upload.disk'));
        
        $this->assertIsString(config('myapp.api_key'));
        $this->assertIsBool(config('myapp.debug_mode'));
    }
}