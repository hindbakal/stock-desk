<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_switch_to_french_and_back(): void
    {
        $this->post('/locale/fr')->assertRedirect();
        $this->get('/')->assertSee('Tableau de bord')->assertSee('lang="fr"', false);

        $this->post('/locale/en');
        $this->get('/')->assertSee('Dashboard');
    }

    public function test_browser_language_is_used_by_default(): void
    {
        $this->withHeader('Accept-Language', 'fr-CA,fr;q=0.9')->get('/')->assertSee('Tableau de bord');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->post('/locale/de')->assertNotFound();
    }

    public function test_validation_messages_are_translated(): void
    {
        $this->post('/locale/fr');
        $product = Product::factory()->withQuantity(1)->create();

        $this->from("/products/{$product->id}")
            ->post("/products/{$product->id}/movements", ['type' => 'out', 'quantity' => 0])
            ->assertSessionHasErrors(['quantity' => 'Le champ Quantité doit être d’au moins 1.']);
    }
}
