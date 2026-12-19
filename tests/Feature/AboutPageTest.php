<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Route;

class AboutPageTest extends TestCase
{
    public function test_about_page_shows_the_developer_organizing_committee_and_jpcs_partnership(): void
    {
        $this->assertTrue(Route::has('about'));

        $html = view('about')->render();

        $this->assertStringContainsString('Jancee Kenn Escuro Abonita', $html);
        $this->assertStringContainsString('Lead Developer', $html);
        $this->assertStringContainsString('Camarines Sur Polytechnic Colleges', $html);
        $this->assertStringContainsString('CSPC - Student Affairs and Services', $html);
        $this->assertStringContainsString('CSPC - Supreme Student Council', $html);
        $this->assertStringContainsString('JPCS CSPC Chapter', $html);
        $this->assertStringContainsString('branding/jancee-developer.webp', $html);
        $this->assertStringContainsString('branding/jpcs-cspc.webp', $html);
        $this->assertStringContainsString('href="https://cspc.edu.ph/"', $html);

        $homeSource = file_get_contents(resource_path('views/home.blade.php'));

        $this->assertStringContainsString("route('about')", $homeSource);

        foreach ([
            'home.blade.php',
            'layouts/app.blade.php',
            'layouts/guest.blade.php',
        ] as $page) {
            $source = file_get_contents(resource_path('views/'.$page));

            $this->assertStringNotContainsString("@include('components.cspc-branding'", $source);
            $this->assertStringNotContainsString('branding/jancee-developer.webp', $source);
        }
        $this->assertStringNotContainsString("components.cspc-branding", $homeSource);
        $this->assertStringNotContainsString("components.cspc-branding", file_get_contents(resource_path('views/layouts/app.blade.php')));
        $this->assertStringNotContainsString("components.cspc-branding", file_get_contents(resource_path('views/layouts/guest.blade.php')));
    }
}
