<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopFooterTest extends TestCase
{
    use RefreshDatabase;

    public function test_footer_shows_the_contact_email_and_hides_a_blank_phone(): void
    {
        config(['shop.contact_phone' => null, 'shop.contact_email' => 'assej318@gmail.com']);

        $this->get(route('home'))->assertOk()
            ->assertSee('mailto:assej318@gmail.com', false)
            ->assertDontSee('0917 000 0000');
    }

    public function test_footer_shows_the_phone_when_one_is_set(): void
    {
        config(['shop.contact_phone' => '0917 123 4567']);

        $this->get(route('home'))->assertOk()->assertSee('0917 123 4567');
    }
}
