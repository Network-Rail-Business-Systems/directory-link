<?php

namespace NetworkRailBusinessSystems\DirectoryLink\Tests\Unit\Models\DirectoryUser;

use NetworkRailBusinessSystems\DirectoryLink\Models\DirectoryUser;
use NetworkRailBusinessSystems\DirectoryLink\Tests\TestCase;

class IndexTest extends TestCase
{
    public function test(): void
    {
        $this->assertEquals(
            array_column(
                config('directory-link.emulator.users'),
                'givenName',
                'id',
            ),
            DirectoryUser::index('givenName'),
        );
    }
}
