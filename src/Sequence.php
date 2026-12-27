<?php

declare(strict_types=1);

namespace Webmonks\FilamentDocumentNumbers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/** A counter of webmonks/laravel-document-numbers. Its name is the series, "|" and the pattern with the date filled in. */
class Sequence extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $table = 'document_sequences';

    protected $primaryKey = 'name';

    protected $keyType = 'string';

    protected $guarded = ['*'];

    protected $casts = ['value' => 'integer'];

    public function series(): string
    {
        return Str::beforeLast($this->name, '|');
    }

    public function pattern(): string
    {
        return Str::afterLast($this->name, '|');
    }
}
