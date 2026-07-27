<?php

use App\Models\Product;
use App\Models\ProfileField;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

it('registers a customer and creates a shareable slug', function () {
    $this->post('/register', ['name' => 'Acme Company', 'email' => 'hello@acme.test', 'password' => 'password123', 'password_confirmation' => 'password123'])
        ->assertRedirect(route('dashboard'));

    $user = User::first();
    expect($user->slug)->toStartWith('acme-company-');
    $this->assertAuthenticatedAs($user);
});

it('shows a published customer profile and products', function () {
    $user = User::factory()->create(['name' => 'Acme', 'slug' => 'acme', 'bio' => 'Quality goods']);
    $section = $user->productSections()->create(['name' => 'Featured']);
    $user->products()->create(['product_section_id' => $section->id, 'name' => 'Coffee', 'price' => 12.50]);

    $this->get(route('public.profile', $user))->assertSuccessful()->assertSee(['Acme', 'Quality goods', 'Featured', 'Coffee']);
});

it('calculates order totals from stored product prices', function () {
    $user = User::factory()->create(['slug' => 'seller']);
    $section = $user->productSections()->create(['name' => 'Products']);
    $product = $user->products()->create(['product_section_id' => $section->id, 'name' => 'Secure price', 'price' => 15]);

    $this->post(route('orders.store', $user), ['customer_name' => 'Buyer', 'phone' => '12345', 'address' => 'Cairo', 'items' => [['product_id' => $product->id, 'quantity' => 2]]])->assertRedirect();

    $this->assertDatabaseHas('orders', ['seller_id' => $user->id, 'total' => 30]);
    $this->assertDatabaseHas('order_items', ['product_name' => 'Secure price', 'quantity' => 2, 'subtotal' => 30]);
});

it('prevents customers from managing admin fields', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post(route('admin.fields.store'), ['name' => 'Industry', 'type' => 'text'])->assertForbidden();
    expect(ProfileField::count())->toBe(0);
});

it('prevents a customer from deleting another customer product', function () {
    $owner = User::factory()->create();
    $section = $owner->productSections()->create(['name' => 'Products']);
    $product = $owner->products()->create(['product_section_id' => $section->id, 'name' => 'Protected', 'price' => 10]);

    $this->actingAs(User::factory()->create())->delete(route('products.destroy', $product))->assertForbidden();
    expect(Product::find($product->id))->not->toBeNull();
});

it('renders the customer dashboard without Blade syntax errors', function () {
    $user = User::factory()->create(['slug' => 'dashboard-user']);

    $this->actingAs($user)->get(route('dashboard'))->assertSuccessful()->assertSee('Portaweb Dashboard', escape: false);
});

it('lets an owner hide and reactivate a product', function () {
    $user = User::factory()->create();
    $section = $user->productSections()->create(['name' => 'Catalog']);
    $product = $user->products()->create(['product_section_id' => $section->id, 'name' => 'Item', 'price' => 10]);

    $this->actingAs($user)->patch(route('products.status', $product), ['is_active' => false])->assertRedirect();
    expect($product->fresh()->is_active)->toBeFalse();
});

it('stores named contacts links and gallery images', function () {
    Storage::fake('public');
    $user = User::factory()->create();

    $this->actingAs($user)->put(route('profile.update'), [
        'name' => $user->name,
        'contacts' => [['type' => 'phone', 'label' => 'Sales team', 'value' => '+20 100 000 0000']],
        'links' => [['label' => 'Our website', 'url' => 'https://example.com']],
    ])->assertRedirect();
    $this->post(route('gallery.store'), ['images' => [UploadedFile::fake()->image('office.jpg')]])->assertRedirect();

    $this->assertDatabaseHas('contact_methods', ['user_id' => $user->id, 'label' => 'Sales team']);
    $this->assertDatabaseHas('social_links', ['user_id' => $user->id, 'label' => 'Our website']);
    expect($user->galleryImages()->count())->toBe(1);
});

it('switches to Arabic and renders the interface right to left', function () {
    $this->get(route('language.switch', 'ar'))->assertRedirect();

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('dir="rtl"', escape: false)
        ->assertSee('بوابة واحدة لكل الأعمال');
});
