<?php

namespace Tests\Feature;

use App\Filament\Resources\SitePages\Pages\CreateSitePage;
use App\Models\SitePage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DynamicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeded_footer_pages_render_and_appear_in_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('page.show', 'about-us'), escape: false)
            ->assertSee(route('page.show', 'warranty-policy'), escape: false)
            ->assertSee(route('page.show', 'emi-deals'), escape: false)
            ->assertSee(route('page.show', 'order-procedure'), escape: false)
            ->assertSee(route('page.show', 'return-refund-policy'), escape: false)
            ->assertSee(route('page.show', 'payment-methods'), escape: false)
            ->assertSee(route('page.show', 'terms-and-conditions'), escape: false)
            ->assertSee(route('page.show', 'privacy-policy'), escape: false);

        foreach (['about-us', 'warranty-policy', 'emi-deals', 'order-procedure', 'return-refund-policy', 'payment-methods', 'terms-and-conditions', 'privacy-policy'] as $slug) {
            $this->get(route('page.show', $slug))->assertOk();
        }
    }

    public function test_admin_can_create_edit_and_hide_dynamic_pages(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(CreateSitePage::class)
            ->fillForm([
                'title' => 'Corporate Sales',
                'slug' => 'corporate-sales',
                'section' => 'company',
                'sort_order' => 10,
                'show_in_footer' => true,
                'is_active' => true,
                'content' => '<h2>Bulk Corporate Orders</h2><p>Contact us for enterprise pricing.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Corporate Sales')
            ->assertSee(route('page.show', 'corporate-sales'), escape: false);

        $this->get('/page/corporate-sales')
            ->assertOk()
            ->assertSee('Bulk Corporate Orders');

        $page = SitePage::query()->where('slug', 'corporate-sales')->firstOrFail();
        $page->update(['is_active' => false]);

        $this->get('/page/corporate-sales')->assertNotFound();
        $this->get('/')->assertDontSee('Corporate Sales');
    }
}
