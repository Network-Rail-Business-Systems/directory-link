<?php

namespace NetworkRailBusinessSystems\DirectoryLink\Tests\Unit\Models\DirectoryGroup;

use NetworkRailBusinessSystems\DirectoryLink\Models\DirectoryGroup;
use NetworkRailBusinessSystems\DirectoryLink\Tests\TestCase;

class IndexTest extends TestCase
{
    public function test(): void
    {
        $this->assertEquals(
            array_column(
                config('directory-link.emulator.groups'),
                'displayName',
                'id',
            ),
            DirectoryGroup::index('displayName'),
        );
    }
}
