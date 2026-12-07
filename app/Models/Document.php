<?php

namespace App\Models;

use App\Enums\DocumentCategory;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

#[Fillable([
    'title',
    'description',
    'category',
    'original_filename',
    'file_path',
    'mime_type',
    'file_size',
])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => DocumentCategory::class,
            'file_size' => 'integer',
        ];
    }

    /**
     * The employee who uploaded the document.
     *
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Human-readable file size, e.g. "1.2 MB".
     */
    protected function formattedFileSize(): Attribute
    {
        return Attribute::get(fn (): string => Number::fileSize($this->file_size, precision: 1));
    }

    /**
     * Upper-case file extension taken from the original filename.
     */
    protected function extension(): Attribute
    {
        return Attribute::get(fn (): string => strtoupper(pathinfo($this->original_filename, PATHINFO_EXTENSION)));
    }
}
