<?php

declare(strict_types=1);

namespace Webmonks\FilamentDocumentNumbers\Resources\SequenceResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webmonks\FilamentDocumentNumbers\Resources\SequenceResource;

class ManageSequences extends ManageRecords
{
    protected static string $resource = SequenceResource::class;
}
