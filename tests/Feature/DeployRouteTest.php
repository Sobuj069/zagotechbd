<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeployRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_deploy_route_returns_404_when_token_is_not_configured(): void
    {
        config(['app.deploy_token' => null]);

        $this->get('/deploy/migrate?token=some-random-token-123456')
            ->assertNotFound();

        config(['app.deploy_token' => 'short']);

        $this->get('/deploy/migrate?token=short')
            ->assertNotFound();
    }

    public function test_deploy_route_returns_403_when_token_does_not_match(): void
    {
        config(['app.deploy_token' => 'zagotechbd-secret-deploy-token-99']);

        $this->get('/deploy/migrate')->assertForbidden();
        $this->get('/deploy/migrate?token=wrong-token')->assertForbidden();
    }

    public function test_deploy_route_runs_migrate_and_seed_with_valid_token(): void
    {
        config(['app.deploy_token' => 'zagotechbd-secret-deploy-token-99']);

        $this->get('/deploy/migrate-seed?token=zagotechbd-secret-deploy-token-99')
            ->assertOk()
            ->assertSee('>>> php artisan migrate (exit: 0)', escape: false)
            ->assertSee('>>> php artisan db:seed (exit: 0)', escape: false);

        $this->assertTrue(User::query()->where('email', 'admin@newtech.test')->exists());
        $this->assertGreaterThanOrEqual(12, Product::query()->count());

        $this->get('/deploy/optimize-clear?token=zagotechbd-secret-deploy-token-99')
            ->assertOk()
            ->assertSee('>>> php artisan optimize:clear (exit: 0)', escape: false);
    }

    public function test_deploy_route_rejects_unknown_actions(): void
    {
        config(['app.deploy_token' => 'zagotechbd-secret-deploy-token-99']);

        $this->get('/deploy/migrate-fresh?token=zagotechbd-secret-deploy-token-99')
            ->assertNotFound();
    }
}
