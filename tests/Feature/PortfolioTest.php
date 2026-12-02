<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_all_portfolio_projects_and_repository_links(): void
    {
        foreach (range(1, 9) as $number) {
            Portfolio::create([
                'title' => "Portfolio Project {$number}",
                'slug' => "portfolio-project-{$number}",
                'description' => "Description for project {$number}.",
                'url' => "https://github.com/GrapickArsip/project-{$number}",
            ]);
        }

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Portfolio Project 9')
            ->assertSee('Description for project 9.')
            ->assertSee('https://github.com/GrapickArsip/project-9');
    }
}
