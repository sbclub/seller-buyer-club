<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_content_pages_load(): void
    {
        $pages = [
            '/shipping-policy' => 'Shipping Policy',
            '/return-exchange' => 'Return',
            '/faq' => 'Frequently Asked Questions',
            '/contact' => 'Contact',
            '/about' => 'About Us',
            '/careers' => 'Careers',
            '/privacy' => 'Privacy Policy',
            '/terms' => 'Terms',
            '/buyer-terms' => 'Buyer Terms',
            '/checkout-terms' => 'Checkout',
            '/seller-panel-terms' => 'Seller Panel Terms',
        ];

        foreach ($pages as $url => $needle) {
            $response = $this->get($url);
            $response->assertOk();
            $response->assertSee($needle, false);
            $response->assertSee('Seller Buyer Club', false);
        }
    }

    public function test_footer_contains_drive_page_links(): void
    {
        $response = $this->get('/about');
        $response->assertOk();

        foreach ([
            'pages.shipping-policy',
            'pages.return-exchange',
            'pages.faq',
            'pages.about',
            'pages.careers',
            'pages.privacy',
            'pages.buyer-terms',
            'pages.checkout-terms',
            'pages.seller-panel-terms',
        ] as $route) {
            $response->assertSee(route($route), false);
        }
    }
}
