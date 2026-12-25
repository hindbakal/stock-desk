<?php

namespace Tests\Unit;

use App\Support\Money;
use Illuminate\Support\Facades\App;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    public function test_english_format(): void
    {
        App::setLocale('en');
        $this->assertSame('$1,234.50', Money::cad(1234.5));
    }

    public function test_french_canadian_format(): void
    {
        App::setLocale('fr');
        $this->assertSame("1\u{202F}234,50 $", Money::cad('1234.5'));
    }
}
