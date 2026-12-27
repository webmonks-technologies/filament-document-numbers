<?php

declare(strict_types=1);

namespace Webmonks\FilamentDocumentNumbers\Tests;

use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Foundation\Auth\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Orchestra\Testbench\TestCase;
use Webmonks\DocumentNumbers\DocumentNumber;
use Webmonks\FilamentDocumentNumbers\DocumentNumbersPlugin;
use Webmonks\FilamentDocumentNumbers\Resources\SequenceResource;
use Webmonks\FilamentDocumentNumbers\Resources\SequenceResource\Pages\ManageSequences;
use Webmonks\FilamentDocumentNumbers\Sequence;

class DocumentNumbersPluginTest extends TestCase
{
    use RefreshDatabase;

    protected function getPackageProviders($app): array
    {
        $installed = json_decode((string) file_get_contents(dirname(__DIR__).'/vendor/composer/installed.json'), true);

        return array_merge(...array_map(static fn (array $package): array => $package['extra']['laravel']['providers'] ?? [], $installed['packages']));
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('database.default', 'testing');

        Filament::registerPanel(static fn (): Panel => Panel::make()
            ->default()
            ->id('admin')
            ->path('admin')
            ->middleware(['web'])
            ->plugin(DocumentNumbersPlugin::make()->navigationGroup('Settings')));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $user = new User;
        $user->id = 1;
        $user->name = 'Asha';
        $this->actingAs($user);
    }

    public function test_it_is_closed_until_the_gate_is_defined(): void
    {
        $this->get('/admin/document-numbers')->assertForbidden();

        Gate::define('manageDocumentNumbers', static fn ($user) => false);
        $this->get('/admin/document-numbers')->assertForbidden();
    }

    public function test_it_lists_the_series(): void
    {
        Gate::define('manageDocumentNumbers', static fn ($user) => true);
        DocumentNumber::next('company:1', 'INV{YYYY}/{SEQ:5}');

        $this->get('/admin/document-numbers')->assertOk()
            ->assertSee('company:1')
            ->assertSee('INV'.now()->format('Y').'/{SEQ}')
            ->assertSee('Settings')
            ->assertSee('https://webmonks.in', false);
    }

    public function test_a_series_moves_forward_and_the_next_number_follows(): void
    {
        Gate::define('manageDocumentNumbers', static fn ($user) => true);
        DocumentNumber::next('company:1', 'INV{FY}/{SEQ:5}');
        DocumentNumber::next('company:2', 'INV{FY}/{SEQ:5}');
        $record = Sequence::query()->where('name', 'like', 'company:1|%')->firstOrFail();

        Livewire::test(ManageSequences::class)
            ->callTableAction('continueFrom', $record, ['last' => 412])
            ->assertHasNoTableActionErrors();

        $this->assertStringEndsWith('/00413', DocumentNumber::next('company:1', 'INV{FY}/{SEQ:5}'));
        $this->assertStringEndsWith('/00002', DocumentNumber::next('company:2', 'INV{FY}/{SEQ:5}'));
    }

    public function test_a_series_never_moves_back(): void
    {
        Gate::define('manageDocumentNumbers', static fn ($user) => true);
        DocumentNumber::continueFrom(50, 'quote', 'Q{SEQ}');
        $record = Sequence::query()->firstOrFail();

        foreach ([10, 50, 'abc', null] as $last) {
            Livewire::test(ManageSequences::class)
                ->callTableAction('continueFrom', $record, ['last' => $last])
                ->assertHasTableActionErrors(['last']);
        }

        $this->assertSame('Q51', DocumentNumber::next('quote', 'Q{SEQ}'));
    }

    public function test_series_cannot_be_added_edited_or_deleted(): void
    {
        $record = new Sequence;

        $this->assertFalse(SequenceResource::canCreate() || SequenceResource::canEdit($record) || SequenceResource::canDelete($record));
    }

    public function test_the_credit_can_be_hidden(): void
    {
        Gate::define('manageDocumentNumbers', static fn ($user) => true);
        DocumentNumbersPlugin::get()->hideCredit();

        $this->get('/admin/document-numbers')->assertOk()->assertDontSee('https://webmonks.in', false);
    }
}
