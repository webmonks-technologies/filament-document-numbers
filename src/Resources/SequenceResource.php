<?php

declare(strict_types=1);

namespace Webmonks\FilamentDocumentNumbers\Resources;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use UnitEnum;
use Webmonks\DocumentNumbers\DocumentNumber;
use Webmonks\FilamentDocumentNumbers\DocumentNumbersPlugin;
use Webmonks\FilamentDocumentNumbers\Resources\SequenceResource\Pages\ManageSequences;
use Webmonks\FilamentDocumentNumbers\Sequence;

/** Open to the users that the "manageDocumentNumbers" gate allows, and to nobody until it is defined. */
class SequenceResource extends Resource
{
    protected static ?string $model = Sequence::class;

    protected static ?string $slug = 'document-numbers';

    protected static ?string $modelLabel = 'number series';

    protected static ?string $pluralModelLabel = 'document numbers';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHashtag;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return DocumentNumbersPlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        return DocumentNumbersPlugin::get()->getNavigationSort();
    }

    public static function canViewAny(): bool
    {
        return Gate::forUser(Filament::auth()->user())->allows('manageDocumentNumbers');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->label('Series')->searchable()->sortable()
                    ->formatStateUsing(fn (Sequence $record) => $record->series()),
                TextColumn::make('pattern')->state(fn (Sequence $record) => $record->pattern()),
                TextColumn::make('value')->label('Last number')->sortable(),
            ])
            ->recordActions([
                Action::make('continueFrom')
                    ->label('Move forward')
                    ->icon(Heroicon::OutlinedForward)
                    ->authorize(fn () => static::canViewAny())
                    ->modalDescription('For numbers that were used outside this app. A counter cannot move back, because that would create duplicates.')
                    ->schema([
                        TextInput::make('last')->label('Last number used')->required()->integer()
                            ->minValue(fn (Sequence $record) => $record->value + 1)
                            ->maxValue(999_999_999_999),
                    ])
                    ->action(fn (Sequence $record, array $data) => DocumentNumber::continueFrom((int) $data['last'], $record->series(), $record->pattern()))
                    ->successNotificationTitle('The next number follows the one you entered.'),
            ])
            ->emptyStateHeading('No numbers yet')
            ->emptyStateDescription('A series appears here after its first number is used.');
    }

    public static function getPages(): array
    {
        return ['index' => ManageSequences::route('/')];
    }
}
