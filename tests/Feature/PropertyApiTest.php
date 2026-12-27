<?php

namespace Tests\Feature;

use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class PropertyApiTest extends TestCase
{
    /**
     * Testing the Property Find Method
     */
    public function test_find_returns_boardwalk(): void
    {
        $property = Property::find('boardwalk');
        $this->assertIsArray($property);
        $this->assertSame('boardwalk', $property['id']);
    }

    public function test_find_returns_null_with_number_argument(): void
    {
        $this->assertNull(Property::find(123));
    }

    public function test_find_returns_null_with_nonexistent_property(): void
    {
        $this->assertNull(Property::find('notarealproperty'));
    }

    /**
     * Testing a request for properties
     */
    public function test_properties_returns_json(): void
    {
        $response = $this->get('/api/properties');

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->has(5)
                ->first(
                    fn(AssertableJson $json) =>
                    $json->where('id', 'mediterraneanave')->etc()
                )
        );
    }

    public function test_properties_with_offset_returns_json(): void
    {
        $response = $this->get('/api/properties?offset=5');

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->has(5)
                ->first(
                    fn(AssertableJson $json) =>
                    $json->where('id', 'stcharlesplace')->etc()
                )
        );
    }

    public function test_properties_with_negative_offset_returns_json(): void
    {
        $response = $this->get('/api/properties?offset=-5');

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->has(5)
                ->first(
                    fn(AssertableJson $json) =>
                    $json->where('id', 'mediterraneanave')->etc()
                )
        );
    }

    public function test_properties_with_invalid_offset_returns_json(): void
    {
        $response = $this->get('/api/properties?offset=555');

        $response->assertJson(
            fn(AssertableJson $json) =>
            $json
                ->has(5)
                ->first(
                    fn(AssertableJson $json) =>
                    $json->where('id', 'mediterraneanave')->etc()
                )
        );
    }

    public function test_property_returns_boardwalk(): void
    {
        $response = $this->get('/api/properties/boardwalk');

        $response
            ->assertStatus(200)
            ->assertJsonPath('id', 'boardwalk')
            ->assertJsonPath('name', 'Boardwalk')
            ->assertJsonPath('price', 400)
            ->assertJsonPath('rent', 50);
    }

    public function test_property_returns_404_with_number(): void
    {
        $response = $this->get('/api/properties/123');

        $response->assertStatus(404);
    }

    public function test_property_returns_404_with_nonexistent_property(): void
    {
        $response = $this->get('/api/properties/not-a-property');

        $response->assertStatus(404);
    }
}
